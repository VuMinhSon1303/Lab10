<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\CategoryProduct;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('elements.sidebar', function ($view): void {
            if (! array_key_exists('category', $view->getData())) {
                $view->with('category', CategoryProduct::query()
                    ->where('category_product_status', true)
                    ->orderByDesc('category_id')
                    ->get());
            }

            if (! array_key_exists('brands', $view->getData())) {
                $view->with('brands', Brand::query()
                    ->where('brand_status', true)
                    ->orderByDesc('brand_id')
                    ->get());
            }
        });
    }
}
