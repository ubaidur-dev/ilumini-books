<?php

namespace App\Services;

use CmsBuilder\Ecommerce\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AiFbtService
{
    public function __construct(private GroqClient $groq) {}

    public function generate(array $coOccurrenceMatrix): array
    {
        if (! class_exists(Product::class)) {
            return $this->errorResult('cms-builder/ecommerce not installed');
        }

        $data   = $this->gatherData();
        $prompt = $this->buildPrompt($data, $coOccurrenceMatrix);

        return $this->callGroq($prompt, $data['productIds']);
    }

    

    private function gatherData(): array
    {
        $products = Product::with('categories:id,name')
            ->where('is_active', true)
            ->select('id', 'name', 'base_price', 'sale_price')
            ->get()
            ->map(fn($p) => [
                'id'         => $p->id,
                'name'       => $p->name,
                'categories' => $p->categories->pluck('name')->implode(', ') ?: 'General',
                'price'      => (float) ($p->sale_price ?? $p->base_price),
            ])
            ->toArray();

        $productIds = array_column($products, 'id');

        return compact('products', 'productIds');
    }

    private function buildPrompt(array $data, array $coMatrix): string
    {
        $productsJson = json_encode($data['products'], JSON_UNESCAPED_UNICODE);

        
        $coSummary = [];
        foreach ($coMatrix as $productId => $related) {
            arsort($related);
            $top = array_slice($related, 0, 5, true);
            if (!empty($top)) {
                $coSummary[$productId] = $top;
            }
        }
        $coJson = json_encode($coSummary);

        $allIds = implode(', ', $data['productIds']);

        return <<<PROMPT
You are an e-commerce recommendation engine. Your job is to suggest the best related products for each product in a store.

=== PRODUCT CATALOG ===
{$productsJson}

=== CO-PURCHASE HISTORY (product_id: {related_product_id: times_bought_together}) ===
{$coJson}

Rules:
1. Use co-purchase history as the PRIMARY signal — higher count means stronger relationship
2. For products with NO co-purchase history, use category and price similarity to suggest related products
3. NEVER suggest a product as related to itself
4. Return up to 5 related product IDs per product, ordered by relevance (most relevant first)
5. Only use IDs that exist in the product catalog: [{$allIds}]

Return ONLY this JSON — no explanation, no markdown:
{
  "product_id_as_string": [related_id1, related_id2, related_id3],
  ...
}

Include ALL product IDs as keys. If no good match exists, return an empty array for that product.
PROMPT;
    }

    private function callGroq(string $prompt, array $productIds): array
    {
        $parsed = $this->groq->chat(
            'You are an e-commerce recommendation engine. Always respond with valid JSON only.',
            $prompt,
            0.2
        );

        if ($parsed === null) {
            return $this->errorResult('Groq API call failed');
        }

            
            $clean = [];
            foreach ($parsed as $key => $relatedIds) {
                $pid = (int) $key;
                if (!in_array($pid, $productIds)) {
                    continue;
                }
                $validRelated = array_values(
                    array_filter(
                        array_map('intval', (array) $relatedIds),
                        fn($id) => in_array($id, $productIds) && $id !== $pid
                    )
                );
                
                $clean[$pid] = array_slice($validRelated, 0, 5);
            }

            return [
                'success'         => true,
                'recommendations' => $clean,
            ];

    }

    private function errorResult(string $message): array
    {
        return [
            'success' => false,
            'error'   => $message,
        ];
    }
}
