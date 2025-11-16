<?php

namespace YourCompany\ProductVideo\Providers;

use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use YourCompany\ProductVideo\Models\ProductVideo;
use Botble\Ecommerce\Models\Product;

class ProductVideoServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        // Register bindings if needed
    }

    public function boot(): void
    {
        $this
            ->setNamespace('plugins/product-video')
            ->loadHelpers()
            ->loadAndPublishConfigurations(['permissions'])
            ->loadAndPublishViews()
            ->loadAndPublishTranslations()
            ->loadRoutes(['web'])
            ->loadMigrations()
            ->publishAssets();
        
        // Register model relationships using booted callback
        $this->app->booted(function () {
            $this->registerProductRelationship();
        });
        
        // Register route model binding
        $this->registerRouteModelBinding();

        // Register hook service provider immediately after views are loaded
        $this->app->register(HookServiceProvider::class);
        
        // Register view injection service provider for automatic theme integration
        $this->app->register(ViewInjectionServiceProvider::class);
    }

    protected function registerRouteModelBinding(): void
    {
        // Bind 'video' route parameter to ProductVideo model
        $this->app['router']->bind('video', function ($value) {
            return ProductVideo::findOrFail($value);
        });
    }

    protected function registerProductRelationship(): void
    {
        // Add video relationship to Product model via macro - using multiple approaches
        if (class_exists(Product::class)) {
            // Approach 1: resolveRelationUsing
            Product::resolveRelationUsing('videos', function ($productModel) {
                return $productModel->hasMany(ProductVideo::class, 'product_id', 'id');
            });
            
            // Approach 2: Add macro method directly
            if (!method_exists(Product::class, 'videos')) {
                Product::macro('videos', function () {
                    return $this->hasMany(ProductVideo::class, 'product_id', 'id');
                });
            }
        }
    }
}
