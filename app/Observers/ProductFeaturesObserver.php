<?php

namespace App\Observers;

use CmsBuilder\Ecommerce\Models\Product;

class ProductFeaturesObserver
{
    






    public function saving(Product $product): void
    {
        if (!request()->has('features')) {
            return;
        }

        $rows = collect(request()->input('features', []))
            ->filter(fn ($row) => !empty($row['text']))
            ->map(fn ($row) => [
                'Icon' => $row['icon'] ?? 'Check',
                'Text' => $row['text'],
            ])
            ->values();

        
        
        
        $product->features = $rows->isNotEmpty() ? json_encode($rows->all()) : null;
    }
}
