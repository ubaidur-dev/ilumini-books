<?php

namespace App\Services;

use CmsBuilder\Ecommerce\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AiReorderService
{
    const CACHE_KEY = 'dashboard_ai_reorder';
    const CACHE_TTL = 7200; 

    public function __construct(private GroqClient $groq) {}

    public function getCached(): ?array
    {
        return Cache::get(self::CACHE_KEY);
    }

    


    public function generate($mathFallback, bool $force = false): array
    {
        if (!$force && $cached = Cache::get(self::CACHE_KEY)) {
            return $cached;
        }

        if (! class_exists(Product::class)) {
            return $this->fallback($mathFallback, 'cms-builder/ecommerce not installed');
        }

        $apiKey = config('services.groq.key');
        if (empty($apiKey)) {
            return $this->fallback($mathFallback, 'GROQ_API_KEY not set');
        }

        $data   = $this->gatherData();
        $prompt = $this->buildPrompt($data);
        $result = $this->callGroq($prompt, $data, $mathFallback);

        if ($result['success']) {
            Cache::put(self::CACHE_KEY, $result, self::CACHE_TTL);
        }

        return $result;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    

    private function gatherData(): array
    {
        $sold30 = DB::table('order_items')
            ->where('created_at', '>=', now()->subDays(30)->startOfDay())
            ->whereNotNull('product_id')
            ->select('product_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('product_id')
            ->pluck('qty', 'product_id')
            ->toArray();

        $sold90 = DB::table('order_items')
            ->where('created_at', '>=', now()->subDays(90)->startOfDay())
            ->whereNotNull('product_id')
            ->select('product_id', DB::raw('SUM(quantity) as qty'))
            ->groupBy('product_id')
            ->pluck('qty', 'product_id')
            ->toArray();

        $products = Product::where('manage_stock', true)
            ->with('categories:id,name')
            ->select('id', 'name', 'stock_quantity')
            ->get()
            ->map(function ($p) use ($sold30, $sold90) {
                $s30       = (float) ($sold30[$p->id] ?? 0);
                $s90       = (float) ($sold90[$p->id] ?? 0);
                $velocity  = round($s30 / 30, 3);
                $daysLeft  = $velocity > 0 ? round((int) $p->stock_quantity / $velocity, 1) : null;
                $trend     = $s90 > 0
                    ? ($s30 / 30 > ($s90 - $s30) / 60 ? 'accelerating' : 'decelerating')
                    : 'no_history';

                return [
                    'id'          => $p->id,
                    'name'        => $p->name,
                    'category'    => $p->categories->pluck('name')->implode(', ') ?: 'General',
                    'stock'       => (int) $p->stock_quantity,
                    'sold_30d'    => (int) $s30,
                    'sold_90d'    => (int) $s90,
                    'velocity_pd' => $velocity,
                    'days_left'   => $daysLeft,
                    'trend'       => $trend,
                ];
            })
            ->toArray();

        return compact('products');
    }

    private function buildPrompt(array $data): string
    {
        $productsJson = json_encode($data['products'], JSON_UNESCAPED_UNICODE);
        $ids          = implode(', ', array_column($data['products'], 'id'));

        return <<<PROMPT
You are an inventory management AI for an e-commerce store. Analyze the product stock and sales data below and identify which products need reordering.

=== PRODUCT STOCK & SALES DATA ===
{$productsJson}

Field meanings:
- stock: current units in stock
- sold_30d: units sold in last 30 days
- sold_90d: units sold in last 90 days
- velocity_pd: average units sold per day (last 30d)
- days_left: estimated days until stock runs out (null = no recent sales)
- trend: "accelerating" (selling faster recently), "decelerating" (slowing down), "no_history" (never sold)

Rules for urgency:
- "critical": days_left < 3, OR stock = 0, OR accelerating trend with days_left < 5
- "high": days_left < 7, OR high velocity with low stock
- "medium": days_left < 14, OR decelerating but stock < 10
- "low_stock": no sales history but stock <= 3 (dead stock risk)
- Skip products with days_left >= 14 AND trend != "accelerating", OR no_history AND stock >= 10

For recommended_qty: suggest enough to cover 30-45 days of projected demand. Account for trend (order more if accelerating, less if decelerating). Minimum 1.

reason must be under 10 words and specific (use real numbers).

Valid product IDs: [{$ids}]

Return ONLY this JSON — no explanation, no markdown:
{
  "suggestions": [
    {
      "product_id": 1,
      "urgency": "critical",
      "recommended_qty": 50,
      "reason": "Runs out in 2 days, sales accelerating"
    }
  ]
}

Include only products that genuinely need reordering. Empty array is valid if all stock is fine.
PROMPT;
    }

    private function callGroq(string $prompt, array $data, $mathFallback): array
    {
        $parsed = $this->groq->chat(
            'You are an inventory management AI. Always respond with valid JSON only.',
            $prompt,
            0.1
        );

        if ($parsed === null) {
            return $this->fallback($mathFallback, 'Groq API call failed');
        }

        if (!isset($parsed['suggestions'])) {
                Log::warning('AiReorderService: invalid structure', ['content' => $content]);
                return $this->fallback($mathFallback, 'Invalid AI response structure');
            }

            
            $productMap = array_column($data['products'], null, 'id');
            $validIds   = array_column($data['products'], 'id');

            $suggestions = collect($parsed['suggestions'])
                ->filter(fn($s) => isset($s['product_id']) && in_array((int) $s['product_id'], $validIds))
                ->map(function ($s) use ($productMap) {
                    $pid     = (int) $s['product_id'];
                    $product = $productMap[$pid];
                    $urgency = in_array($s['urgency'] ?? '', ['critical', 'high', 'medium', 'low_stock'])
                        ? $s['urgency']
                        : 'medium';

                    return (object) [
                        'product_id'      => $pid,
                        'name'            => $product['name'],
                        'stock'           => $product['stock'],
                        'velocity'        => $product['velocity_pd'],
                        'days_left'       => $product['days_left'],
                        'urgency'         => $urgency,
                        'recommended_qty' => max(1, (int) ($s['recommended_qty'] ?? 1)),
                        'reason'          => $s['reason'] ?? '',
                    ];
                })
                ->sortBy(fn($p) => match($p->urgency) {
                    'critical'  => 0,
                    'high'      => 1,
                    'medium'    => 2,
                    default     => 3,
                })
                ->values();

            return [
                'success'     => true,
                'method'      => 'ai',
                'suggestions' => $suggestions,
            ];

    }

    private function fallback($mathSuggestions, string $reason): array
    {
        Log::info('AiReorderService fallback', ['reason' => $reason]);

        return [
            'success'     => false,
            'method'      => 'math',
            'suggestions' => $mathSuggestions,
            'error'       => $reason,
        ];
    }
}
