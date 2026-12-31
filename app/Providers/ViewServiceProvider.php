<?php

namespace App\Providers;

use App\Helpers\CatalogHelper;
use App\Models\Page;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    


    public function register(): void
    {
        
    }

    


    public function boot(): void
    {
        View::composer('admin.layouts.partials.sidebar', function ($view) {
            $view->with('pages', Page::cms()->orderBy('order')->get());
            $view->with('modules', Page::module()->orderBy('order')->get());
        });

        
        
        
        
        View::composer('front.include.app', function ($view) {
            $jsBooks = collect(CatalogHelper::books())->map(fn ($item) => [
                's' => $item['Book Key'] ?? '',
                't' => $item['Title'] ?? '',
                'c' => $item['Collection Slug'] ?? '',
                'd' => $item['Subtitle'] ?? '',
                'hc' => $item['Hardcover Price'] ?? '',
                'sc' => $item['Softcover Price'] ?? '',
            ]);

            $jsCols = collect(CatalogHelper::collections())
                ->filter(fn ($item) => !empty($item['Slug']))
                ->mapWithKeys(fn ($item) => [$item['Slug'] => $item['Title'] ?? '']);

            $view->with('cmsBooksJson', $jsBooks->isNotEmpty() ? $jsBooks->toJson() : null);
            $view->with('cmsColsJson', $jsCols->isNotEmpty() ? $jsCols->toJson() : null);

            
            
            
            
            $pricing = CatalogHelper::subscriptionPricing();
            $view->with('cmsPricingJson', json_encode([
                'bookCount' => $pricing['bookCount'],
                'hc' => $pricing['hardcover'],
                'sc' => $pricing['softcover'],
                'save' => $pricing['save'],
            ]));
        });
    }
}
