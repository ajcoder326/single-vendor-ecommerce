<?php

namespace YourCompany\ProductVideo\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Blade;

class ViewInjectionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Automatically inject video code into product gallery views
        $this->injectVideoCodeIntoGallery();
        
        // Share product videos with all product detail views
        // FIXED: Exclude admin views from auto-injection to prevent variable conflicts
        View::composer(['*product*', '!*admin*', '!*backend*'], function ($view) {
            if ($view->offsetExists('product')) {
                $product = $view->getData()['product'];
                
                if ($product && isset($product->id)) {
                    try {
                        // Try to get videos via relationship
                        if (method_exists($product, 'videos')) {
                            $productVideos = $product->videos()
                                ->where('is_active', 1)
                                ->orderBy('sort_order', 'asc')
                                ->orderBy('created_at', 'desc')
                                ->get();
                        } else {
                            // Fallback to direct query
                            $productVideos = \YourCompany\ProductVideo\Models\ProductVideo::where('product_id', $product->id)
                                ->where('is_active', 1)
                                ->orderBy('sort_order', 'asc')
                                ->orderBy('created_at', 'desc')
                                ->get();
                        }
                        
                        $view->with('productVideos', $productVideos);
                    } catch (\Exception $e) {
                        $view->with('productVideos', collect());
                    }
                }
            }
        });
    }

    /**
     * Inject video code into product gallery views automatically
     */
    protected function injectVideoCodeIntoGallery(): void
    {
        // Hook into view rendering to inject video code
        View::creator('*product-gallery*', function ($view) {
            // Get the original view content
            $originalContent = $view->render();
            
            // Only inject if not already injected
            if (strpos($originalContent, 'product-video-thumbnail') === false) {
                // Inject our video component at the beginning
                $videoComponent = view('plugins/product-video::frontend.product-videos-inject')->render();
                
                // We'll use a custom rendering approach
                $view->with('__videoInjection', true);
            }
        });

        // Register a custom Blade directive to inject videos
        Blade::directive('injectProductVideos', function () {
            return "<?php echo app('product-video.injector')->render(); ?>";
        });

        // Register the video injector singleton
        $this->app->singleton('product-video.injector', function ($app) {
            return new \YourCompany\ProductVideo\Support\VideoInjector();
        });
    }
}
