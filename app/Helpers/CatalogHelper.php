<?php

namespace App\Helpers;

use CmsBuilder\Ecommerce\Models\Category;
use CmsBuilder\Ecommerce\Models\Product;

class CatalogHelper
{
    





    public static function collections(): array
    {
        return Category::orderBy('id')->get()->map(fn ($category) => [
            'Title' => $category->name,
            'Slug' => $category->slug,
        ])->all();
    }

    

















    public static function books(): array
    {
        $products = Product::where('is_active', true)
            ->orderBy('id')
            ->with(['categories', 'variations.variationOptions', 'media'])
            ->get();

        return $products->map(function (Product $product) {
            $hardcover = null;
            $softcover = null;

            foreach ($product->variations as $variation) {
                $optionValue = optional($variation->variationOptions->first())->value;
                if ($optionValue === 'Hardcover') {
                    $hardcover = $variation->price;
                } elseif ($optionValue === 'Softcover') {
                    $softcover = $variation->price;
                }
            }

            $features = json_decode($product->getAttribute('features') ?? '', true);

            return [
                'Image' => $product->getFirstMediaUrl('products'),
                'Title' => $product->name,
                'Subtitle' => $product->short_description,
                'Collection Slug' => optional($product->categories->first())->slug ?? '',
                'Book Key' => $product->slug,
                'Hardcover Price' => $hardcover ?? $product->base_price,
                'Softcover Price' => $softcover ?? $product->base_price,
                'Perks' => is_array($features) && !empty($features) ? $features : null,
                'RibbonText' => $product->getAttribute('ribbon_text') ?: null,
            ];
        })->all();
    }

    




    public static function bookByKey(?string $key): ?array
    {
        if (!$key) {
            return null;
        }

        return collect(self::books())->firstWhere('Book Key', $key);
    }

    










    public static function subscriptionPricing(): array
    {
        $bookCount = (int) \App\Models\Setting::getValue('subscription_book_count', 4);
        $hardcover = (float) \App\Models\Setting::getValue('subscription_hardcover_price', 26.99);
        $softcover = (float) \App\Models\Setting::getValue('subscription_softcover_price', 21.99);
        $retailHardcover = 36.99;

        return [
            'bookCount' => $bookCount > 0 ? $bookCount : 4,
            'hardcover' => $hardcover,
            'softcover' => $softcover,
            'save' => round(($bookCount > 0 ? $bookCount : 4) * ($retailHardcover - $hardcover)),
        ];
    }
}
