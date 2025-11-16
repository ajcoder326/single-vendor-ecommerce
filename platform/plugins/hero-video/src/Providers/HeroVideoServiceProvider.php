<?php

namespace Botble\HeroVideo\Providers;

use Botble\Base\Facades\DashboardMenu;
use Botble\Base\Supports\ServiceProvider;
use Botble\Base\Traits\LoadAndPublishDataTrait;
use Botble\Shortcode\Compilers\Shortcode;
use Botble\HeroVideo\Models\HeroVideo;

class HeroVideoServiceProvider extends ServiceProvider
{
    use LoadAndPublishDataTrait;

    public function register(): void
    {
        $this->setNamespace('plugins/hero-video');
    }

    public function boot(): void
    {
        $this
            ->loadRoutes()
            ->loadMigrations()
            ->loadAndPublishViews();

        // Register menu
        DashboardMenu::default()->beforeRetrieving(function () {
            DashboardMenu::make()
                ->registerItem([
                    'id' => 'cms-plugins-hero-video',
                    'priority' => 5,
                    'parent_id' => null,
                    'name' => 'Hero Videos',
                    'icon' => 'fa fa-video',
                    'url' => route('hero-videos.index'),
                    'permissions' => [],
                    'children' => collect([]),
                ]);
        });

        // Register shortcode
        if (function_exists('add_shortcode')) {
            add_shortcode('hero-video', 'Hero Video Background', 'Display hero video background section', function (Shortcode $shortcode) {
                $videos = HeroVideo::active()->ordered()->get();
                
                if ($videos->isEmpty()) {
                    return '';
                }

                return view('plugins/hero-video::frontend.hero-video', [
                    'videos' => $videos,
                    'autoplay' => $shortcode->autoplay ?? 'true',
                    'height' => $shortcode->height ?? '100vh',
                ])->render();
            });
        }

        // Register shortcode for Botble CMS
        $this->app->booted(function () {
            if (class_exists('\Botble\Shortcode\Facades\Shortcode')) {
                \Botble\Shortcode\Facades\Shortcode::register(
                    'hero-video',
                    'Hero Video Background',
                    'Display hero video background section',
                    function ($shortcode) {
                        $videos = HeroVideo::active()->ordered()->get();
                        
                        if ($videos->isEmpty()) {
                            return '';
                        }

                        return view('plugins/hero-video::frontend.hero-video', [
                            'videos' => $videos,
                            'autoplay' => $shortcode->autoplay ?? 'true',
                            'height' => $shortcode->height ?? '100vh',
                        ])->render();
                    }
                );
            }
        });
    }
}
