<?php

namespace App\Services;

use App\Models\OrderItem;
use CmsBuilder\Ecommerce\Models\Category;
use CmsBuilder\Ecommerce\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AiInsightService
{
    private const CACHE_KEY = 'dashboard_ai_insights';
    private const CACHE_TTL = 86400; 

    public function __construct(private GroqClient $groq) {}

    public function getCachedInsights(): ?array
    {
        return Cache::get(self::CACHE_KEY);
    }

    public function getLastGeneratedAt(): ?string
    {
        return Cache::get(self::CACHE_KEY . '_generated_at');
    }

    public function generate(bool $force = false): array
    {
        if (!$force && $cached = Cache::get(self::CACHE_KEY)) {
            return $cached;
        }

        if (! class_exists(Product::class)) {
            return $this->errorResult('cms-builder/ecommerce not installed');
        }

        $data    = $this->gatherData();
        $prompt  = $this->buildPrompt($data);
        $result  = $this->callGroq($prompt);

        
        
        if ($result['success'] ?? false) {
            Cache::put(self::CACHE_KEY, $result, self::CACHE_TTL);
            Cache::put(self::CACHE_KEY . '_generated_at', now()->toISOString(), self::CACHE_TTL);
        }

        return $result;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::CACHE_KEY . '_generated_at');
    }

    

    private function gatherData(): array
    {
        
        $orderMetrics = OrderItem::selectRaw(
                'product_id,
                 SUM(quantity) as units_sold,
                 COUNT(DISTINCT order_id) as total_orders,
                 SUM(price * quantity) as total_revenue'
            )
            ->whereHas('order', fn($q) => $q->whereIn('status', ['completed', 'paid']))
            ->groupBy('product_id')
            ->get()
            ->keyBy('product_id');

        $products = Product::with('categories:id,name')
            ->select('id', 'name', 'base_price', 'sale_price', 'stock_quantity',
                     'is_featured', 'is_active', 'created_at')
            ->where('is_active', true)
            ->orderByDesc('created_at')
            ->take(30)
            ->get()
            ->map(function ($p) use ($orderMetrics) {
                $metrics      = $orderMetrics[$p->id] ?? null;
                $totalOrders  = $metrics ? (int) $metrics->total_orders : 0;
                $unitsSold    = $metrics ? (int) $metrics->units_sold   : 0;
                $totalRevenue = $metrics ? round((float) $metrics->total_revenue, 2) : 0;

                return [
                    'name'          => $p->name,
                    'categories'    => $p->categories->pluck('name')->implode(', '),
                    'base_price'    => (float) $p->base_price,
                    'sale_price'    => (float) ($p->sale_price ?? 0),
                    'discount_pct'  => $p->base_price > 0 && $p->sale_price && $p->sale_price < $p->base_price
                                        ? round((($p->base_price - $p->sale_price) / $p->base_price) * 100)
                                        : 0,
                    'stock'         => (int) $p->stock_quantity,
                    'is_featured'   => (bool) $p->is_featured,
                    'days_old'      => (int) $p->created_at->diffInDays(now()),
                    'total_orders'  => $totalOrders,
                    'units_sold'    => $unitsSold,
                    'total_revenue' => $totalRevenue,
                ];
            })
            ->toArray();

        $categories = Category::withCount('products')
            ->having('products_count', '>', 0)
            ->orderByDesc('products_count')
            ->take(10)
            ->get()
            ->map(fn($c) => [
                'name'          => $c->name,
                'product_count' => $c->products_count,
            ])
            ->toArray();

        return compact('products', 'categories');
    }

    private function buildPrompt(array $data): string
    {
        $productsJson   = json_encode($data['products'],   JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $categoriesJson = json_encode($data['categories'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        return <<<PROMPT
You are an e-commerce business analyst. Analyze the following real store data and return ONLY valid JSON.

=== PRODUCTS (with real sales analytics) ===
{$productsJson}

Field meanings:
- total_orders: number of completed orders containing this product
- units_sold: total quantity sold in completed orders
- total_revenue: total revenue from completed orders
- days_old: how many days since the product was added
- discount_pct: current discount percentage (0 if no discount)

=== CATEGORIES ===
{$categoriesJson}

Analysis rules:
- high total_revenue + high units_sold: clear best-seller
- total_orders > 0 AND high discount_pct: discount is working — consider keeping it
- days_old > 90 AND total_orders = 0: dead stock — needs marketing push or price drop
- high discount_pct AND total_orders = 0: discount not helping — description or images may be the issue
- low stock AND high units_sold: reorder risk — popular product running low
- is_featured = false AND high units_sold: should be featured

Return this exact JSON structure:
{
  "best_performing": [
    {"name": "exact product name", "score": 85, "reason": "specific reason using real numbers (units sold, revenue)", "action": "12 words max what to do"}
  ],
  "underperforming": [
    {"name": "exact product name", "score": 25, "reason": "specific reason with real numbers", "action": "12 words max specific fix"}
  ],
  "category_insights": [
    {"name": "category name", "insight": "one sentence with specific observation"}
  ],
  "summary": "One sentence overall store health based on sales and revenue data"
}

Provide exactly 3 items in best_performing, 3 in underperforming, and up to 3 in category_insights.
Score is 0-100. Use the real numbers in your reasons — be specific, not generic.
PROMPT;
    }

    private function callGroq(string $prompt): array
    {
        $parsed = $this->groq->chat(
            'You are an e-commerce analytics expert. Always respond with valid JSON only.',
            $prompt,
            0
        );

        if ($parsed === null) {
            return $this->errorResult('Groq API call failed');
        }

        if (!isset($parsed['best_performing'])) {
            return $this->errorResult('Invalid response format from AI');
        }

        return array_merge($parsed, ['success' => true]);
    }

    private function errorResult(string $message): array
    {
        return [
            'success'           => false,
            'error'             => $message,
            'best_performing'   => [],
            'underperforming'   => [],
            'category_insights' => [],
            'summary'           => '',
        ];
    }
}
