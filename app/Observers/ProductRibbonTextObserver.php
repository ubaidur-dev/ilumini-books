<?php

namespace App\Observers;

use CmsBuilder\Ecommerce\Models\Product;

class ProductRibbonTextObserver
{
    






    public function saving(Product $product): void
    {
        if (!request()->has('ribbon_text')) {
            return;
        }

        $value = trim((string) request()->input('ribbon_text', ''));

        $product->ribbon_text = $value !== '' ? $value : null;
    }
}
