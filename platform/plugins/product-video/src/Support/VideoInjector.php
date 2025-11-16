<?php

namespace YourCompany\ProductVideo\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class VideoInjector
{
    /**
     * Automatically inject video thumbnails and modal into product gallery
     */
    public function render(): string
    {
        // Check if we have product videos in the current context
        $productVideos = View::shared('productVideos', collect());
        
        if ($productVideos->isEmpty()) {
            return '';
        }

        return view('plugins/product-video::frontend.product-videos-inject', [
            'productVideos' => $productVideos
        ])->render();
    }

    /**
     * Inject video code directly into theme files (one-time operation)
     */
    public function injectIntoThemeFiles(): array
    {
        $results = [];
        
        // Find all product-gallery.blade.php files in themes
        $themeBasePath = base_path('platform/themes');
        
        if (!File::exists($themeBasePath)) {
            return ['error' => 'Themes directory not found'];
        }

        $themeDirs = File::directories($themeBasePath);
        
        foreach ($themeDirs as $themeDir) {
            $galleryFile = $themeDir . '/views/ecommerce/includes/product-gallery.blade.php';
            
            if (File::exists($galleryFile)) {
                $content = File::get($galleryFile);
                
                // Check if already injected
                if (strpos($content, "plugins/product-video::frontend.product-videos") !== false) {
                    $results[basename($themeDir)] = 'Already injected';
                    continue;
                }

                // Inject at the beginning of the file
                $injectionCode = "@include('plugins/product-video::frontend.product-videos')\n\n";
                $newContent = $injectionCode . $content;
                
                // Create backup
                $backupFile = $galleryFile . '.backup.' . date('Y-m-d_H-i-s');
                File::copy($galleryFile, $backupFile);
                
                // Write new content
                File::put($galleryFile, $newContent);
                
                $results[basename($themeDir)] = 'Injected successfully (backup: ' . basename($backupFile) . ')';
            }
        }

        return $results;
    }

    /**
     * Remove video code from theme files
     */
    public function removeFromThemeFiles(): array
    {
        $results = [];
        
        $themeBasePath = base_path('platform/themes');
        
        if (!File::exists($themeBasePath)) {
            return ['error' => 'Themes directory not found'];
        }

        $themeDirs = File::directories($themeBasePath);
        
        foreach ($themeDirs as $themeDir) {
            $galleryFile = $themeDir . '/views/ecommerce/includes/product-gallery.blade.php';
            
            if (File::exists($galleryFile)) {
                $content = File::get($galleryFile);
                
                // Remove injection line if present
                $pattern = "/@include\('plugins\/product-video::frontend\.product-videos'\)\s*/";
                $newContent = preg_replace($pattern, '', $content);
                
                if ($content !== $newContent) {
                    // Create backup before removal
                    $backupFile = $galleryFile . '.backup.' . date('Y-m-d_H-i-s');
                    File::copy($galleryFile, $backupFile);
                    
                    File::put($galleryFile, $newContent);
                    $results[basename($themeDir)] = 'Removed (backup: ' . basename($backupFile) . ')';
                } else {
                    $results[basename($themeDir)] = 'Not found';
                }
            }
        }

        return $results;
    }

    /**
     * Get injection status for all themes
     */
    public function getInjectionStatus(): array
    {
        $results = [];
        
        $themeBasePath = base_path('platform/themes');
        
        if (!File::exists($themeBasePath)) {
            return ['error' => 'Themes directory not found'];
        }

        $themeDirs = File::directories($themeBasePath);
        
        foreach ($themeDirs as $themeDir) {
            $themeName = basename($themeDir);
            $galleryFile = $themeDir . '/views/ecommerce/includes/product-gallery.blade.php';
            
            if (File::exists($galleryFile)) {
                $content = File::get($galleryFile);
                $isInjected = strpos($content, "plugins/product-video::frontend.product-videos") !== false;
                
                $results[$themeName] = [
                    'file_exists' => true,
                    'is_injected' => $isInjected,
                    'status' => $isInjected ? 'Active' : 'Not injected',
                    'path' => $galleryFile
                ];
            } else {
                $results[$themeName] = [
                    'file_exists' => false,
                    'is_injected' => false,
                    'status' => 'Gallery file not found',
                    'path' => $galleryFile
                ];
            }
        }

        return $results;
    }
}
