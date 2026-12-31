<?php

namespace Database\Seeders;

use CmsBuilder\Ecommerce\Models\Category;
use CmsBuilder\Ecommerce\Models\Product;
use CmsBuilder\Ecommerce\Models\Variation;
use CmsBuilder\Ecommerce\Models\VariationOption;
use Illuminate\Database\Seeder;

class ProductsAndCategoriesSeeder extends Seeder
{
    









    public function run(): void
    {
        if (Product::exists() || Category::exists()) {
            $this->command?->info('Products/Categories already exist, skipping.');
            return;
        }

        $coverVariation = Variation::firstOrCreate(
            ['slug' => 'cover-type'],
            ['name' => 'Cover Type', 'description' => 'Hardcover or softcover edition', 'is_active' => true, 'sort_order' => 1]
        );

        $hardcoverOption = VariationOption::firstOrCreate(
            ['variation_id' => $coverVariation->id, 'slug' => 'hardcover'],
            ['value' => 'Hardcover', 'sort_order' => 1, 'is_active' => true]
        );
        $softcoverOption = VariationOption::firstOrCreate(
            ['variation_id' => $coverVariation->id, 'slug' => 'softcover'],
            ['value' => 'Softcover', 'sort_order' => 2, 'is_active' => true]
        );

        $collections = [
            ['Title' => 'Magical Adventures', 'Slug' => 'magical'],
            ['Title' => 'Heroes of Faith', 'Slug' => 'faith'],
            ['Title' => 'The Feelings Club', 'Slug' => 'feelings'],
            ['Title' => "Nature's Wonders", 'Slug' => 'nature'],
            ['Title' => 'The Love We Share', 'Slug' => 'love'],
        ];

        $categoryBySlug = [];
        foreach ($collections as $c) {
            $categoryBySlug[$c['Slug']] = Category::updateOrCreate(
                ['slug' => $c['Slug']],
                ['name' => $c['Title'], 'description' => '', 'is_active' => true]
            );
        }

        $books = [
            ['mag-max', 'Max and The Secret of The Stars', 'A universe of endless possibilities', 'magical'],
            ['mag-michelle', "Michelle and the Dragon's Secret", 'How a little spark of kindness changed a kingdom', 'magical'],
            ['mag-leo', 'Leo and The Lost Treasure', 'A map, a mystery and a brave little explorer', 'magical'],
            ['mag-sophie', 'Sophie & The Enchanted Forest', 'A magical night among fireflies and friends', 'magical'],
            ['faith-adam', 'Adam Meets Abraham', 'Discovering the one who made it all', 'faith'],
            ['faith-michael', 'Michael Meets Moses', 'The beginning of an extraordinary journey', 'faith'],
            ['faith-nathan', 'Nathan Meets David', 'A story of courage and believing in God', 'faith'],
            ['faith-salo', 'Salo Meets Joseph', 'A story of faith, forgiveness, and resilience', 'faith'],
            ['feel-alex', "Alex's Big Feelings", 'Learning to understand every feeling', 'feelings'],
            ['feel-anna', 'Anna and the Tantrum Queen', 'When big feelings try to take the crown', 'feelings'],
            ['feel-max', "Max's Emotion Doors", 'Every feeling opens a new door', 'feelings'],
            ['feel-sophie', 'Sophie and the Not So Perfect Day', 'Finding joy in little imperfections', 'feelings'],
            ['nat-wind2', 'Hello Wind', 'Daniel and the magic of letting go', 'nature'],
            ['nat-bee', "Hello Bee... I'm Carol", 'Little wings, big purpose', 'nature'],
            ['nat-steve', 'Steve and The Magic of Becoming', 'Every change holds something beautiful', 'nature'],
            ['nat-anna', "Anna's Little Seed Adventure", 'Little seed, big dreams', 'nature'],
            ['love-elliot', 'Elliot and His Baby Brother', 'The joy of becoming a big brother', 'love'],
            ['love-lily', "Lily and Emma's Secret Garden", 'Sisters, secrets and a garden of wonder', 'love'],
            ['love-oliver', "Oliver and Ethan's Big Adventure", 'Brothers on the adventure of a lifetime', 'love'],
            ['love-val2', 'Val and Naomi: A Love That Grows', 'Welcoming a new little sister with love', 'love'],
        ];

        $hardcoverPrice = '36.99';
        $softcoverPrice = '31.99';
        $imgDir = public_path('front/ilumini/img/books');

        foreach ($books as [$key, $title, $subtitle, $collectionSlug]) {
            $product = Product::updateOrCreate(
                ['slug' => $key],
                [
                    'name' => $title,
                    'description' => $subtitle,
                    'short_description' => $subtitle,
                    'base_price' => $hardcoverPrice,
                    'sale_price' => null,
                    'sku' => 'BOOK-' . strtoupper($key),
                    'stock_quantity' => 0,
                    'manage_stock' => false,
                    'is_active' => true,
                    'is_featured' => false,
                    'is_virtual' => false,
                ]
            );

            $product->categories()->sync([$categoryBySlug[$collectionSlug]->id]);

            
            
            
            
            if (empty($product->features)) {
                $product->features = json_encode([
                    ['Icon' => 'Book', 'Text' => 'Hardcover or softcover, printed in the USA'],
                    ['Icon' => 'Clock', 'Text' => 'Printed in 8–10 business days'],
                    ['Icon' => 'Shield', 'Text' => 'Damaged or misprinted? We replace it'],
                    ['Icon' => 'Globe', 'Text' => 'Available in English or Spanish'],
                ]);
                $product->save();
            }

            $imgPath = $imgDir . '/' . $key . '.webp';
            if (!$product->getFirstMedia('products') && file_exists($imgPath)) {
                $product->addMedia($imgPath)->preservingOriginal()->toMediaCollection('products');
            }

            $hcVariation = $product->variations()->updateOrCreate(
                ['sku' => 'BOOK-' . strtoupper($key) . '-HC'],
                ['name' => 'Hardcover', 'price' => $hardcoverPrice, 'stock_quantity' => 0, 'manage_stock' => false, 'is_active' => true]
            );
            $hcVariation->variationOptions()->sync([$hardcoverOption->id]);

            $scVariation = $product->variations()->updateOrCreate(
                ['sku' => 'BOOK-' . strtoupper($key) . '-SC'],
                ['name' => 'Softcover', 'price' => $softcoverPrice, 'stock_quantity' => 0, 'manage_stock' => false, 'is_active' => true]
            );
            $scVariation->variationOptions()->sync([$softcoverOption->id]);
        }

        $this->command?->info('Products/Categories/Variations seeded successfully: ' . Product::count() . ' products, ' . Category::count() . ' categories.');
    }
}
