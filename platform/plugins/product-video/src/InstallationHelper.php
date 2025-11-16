<?php

namespace YourCompany\ProductVideo;

use Botble\Base\Traits\PluginOperationsTrait;

class Plugin extends \Botble\PluginManagement\Traits\HasPluginOptions
{
    use PluginOperationsTrait;

    public static function activate(): void
    {
        // Run migrations
        \Artisan::call('migrate', [
            '--path' => base_path('platform/plugins/product-video/database/migrations'),
            '--force' => true,
        ]);

        // Publish assets if needed
        \Artisan::call('vendor:publish', [
            '--provider' => 'YourCompany\ProductVideo\Providers\ProductVideoServiceProvider',
            '--force' => true,
        ]);

        self::createTables();
    }

    public static function deactivate(): void
    {
        // Plugin deactivation
    }

    public static function remove(): void
    {
        // Clean up when plugin is removed
        \Artisan::call('migrate:rollback', [
            '--path' => base_path('platform/plugins/product-video/database/migrations'),
        ]);
    }

    private static function createTables(): void
    {
        // Tables are created via migrations
    }
}
