<?php

use Botble\Base\Facades\AdminHelper;
use Illuminate\Support\Facades\Route;
use YourCompany\ProductVideo\Http\Controllers\ProductVideoController;

Route::group(['namespace' => 'YourCompany\ProductVideo\Http\Controllers'], function (): void {
    AdminHelper::registerRoutes(function (): void {
        Route::group(['prefix' => 'product-videos', 'as' => 'product-videos.'], function (): void {
            // Store a new video for a product
            Route::post('products/{product}/videos', [
                'as' => 'store-by-product',
                'uses' => 'ProductVideoController@store',
                'permission' => 'ecommerce.products.edit',
            ]);

            // Update a video
            Route::put('videos/{video}', [
                'as' => 'update',
                'uses' => 'ProductVideoController@update',
                'permission' => 'ecommerce.products.edit',
            ]);

            // Delete a video
            Route::delete('videos/{video}', [
                'as' => 'destroy',
                'uses' => 'ProductVideoController@destroy',
                'permission' => 'ecommerce.products.edit',
            ]);

            // Reorder videos
            Route::post('products/{product}/videos/reorder', [
                'as' => 'reorder',
                'uses' => 'ProductVideoController@reorder',
                'permission' => 'ecommerce.products.edit',
            ]);

            // Get videos for product (admin API endpoint)
            Route::get('products/{product}/videos', [
                'as' => 'by-product',
                'uses' => 'ProductVideoController@indexByProduct',
                'permission' => 'ecommerce.products.edit',
            ]);

            // Theme injection management
            Route::get('theme-integration', [
                'as' => 'theme.index',
                'uses' => 'ThemeInjectionController@index',
                'permission' => 'core.system',
            ]);

            Route::post('theme-integration/inject', [
                'as' => 'theme.inject',
                'uses' => 'ThemeInjectionController@inject',
                'permission' => 'core.system',
            ]);

            Route::post('theme-integration/remove', [
                'as' => 'theme.remove',
                'uses' => 'ThemeInjectionController@remove',
                'permission' => 'core.system',
            ]);

            Route::get('theme-integration/status', [
                'as' => 'theme.status',
                'uses' => 'ThemeInjectionController@status',
                'permission' => 'core.system',
            ]);
        });
    });
});

// Frontend/API routes (public access)
Route::group(['prefix' => 'api/products', 'middleware' => ['api', 'throttle:60,1']], function (): void {
    Route::get('{product}/videos', [
        'as' => 'api.product-videos',
        'uses' => 'YourCompany\ProductVideo\Http\Controllers\ProductVideoController@getProductVideos',
    ]);

    Route::get('{product}/featured-video', [
        'as' => 'api.product-featured-video',
        'uses' => 'YourCompany\ProductVideo\Http\Controllers\ProductVideoController@getFeaturedVideoApi',
    ]);
});
