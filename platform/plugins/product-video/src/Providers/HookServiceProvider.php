<?php

namespace YourCompany\ProductVideo\Providers;

use Botble\Base\Facades\Assets;
use Botble\Base\Supports\ServiceProvider;
use Botble\Ecommerce\Forms\ProductForm;
use Botble\Ecommerce\Models\Product;
use Botble\Base\Forms\FormAbstract;
use Illuminate\Support\Facades\View;

class HookServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Add menu item for Theme Integration
        add_filter('dashboard_menu', function ($menu) {
            $menu['plugins/product-video'] = [
                'id' => 'plugins-product-video',
                'name' => 'Product Videos',
                'icon' => 'fa fa-video',
                'url' => route('product-videos.theme.index'),
                'active' => false,
                'priority' => 999,
                'permissions' => ['core.system'],
                'parent_id' => null,
                'children' => collect([]), // FIXED: Added empty children collection to prevent menu error
            ];
            return $menu;
        }, 50);
        
        // Hook into product form creation to add video metabox
        add_filter(BASE_FILTER_BEFORE_RENDER_FORM, function (FormAbstract $form, $data) {
            // Only add to ProductForm
            if (!$form instanceof ProductForm) {
                return $form;
            }

            $product = $form->getModel();
            
            // Only add metabox if product exists (editing mode)
            if ($product && $product->id) {
                $form->addMetaBoxes([
                    'product_videos' => [
                        'title' => 'Product Videos',
                        'content' => view('plugins/product-video::admin.product-videos-section', [
                            'product' => $product,
                            'videos' => $product->videos()->ordered()->get(),
                        ])->render(),
                        'priority' => 5,
                    ],
                ]);
            }

            return $form;
        }, 999, 2);

        // Hook for variation form start
        add_filter('ecommerce_product_variation_form_start', function ($html = null, $product = null) {
            return $html; // Just return the HTML unchanged - we don't need to add anything at the start
        }, 999, 2);

        // Also hook into the variation form hooks for simple products
        add_filter('ecommerce_product_variation_form_end', function ($html, $product = null) {
            try {
                if (!$product || !$product->id) {
                    return $html;
                }

                $videoView = view('plugins/product-video::admin.product-videos-section', [
                    'product' => $product,
                    'videos' => $product->videos()->ordered()->get(),
                ])->render();

                return $html . $videoView;
            } catch (\Throwable $e) {
                return $html;
            }
        }, 999, 2);

        // Hook into product detail frontend view
        add_filter('theme_ecommerce_product_detail_variables', function ($variables) {
            if (isset($variables['product'])) {
                $product = $variables['product'];
                $variables['productVideos'] = $product->videos()->active()->ordered()->get();
            }

            return $variables;
        }, 10, 1);
    }
}
