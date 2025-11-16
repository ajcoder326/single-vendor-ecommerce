<?php

use YourCompany\ProductVideo\Models\ProductVideo;

if (!function_exists('get_product_videos')) {
    /**
     * Get active videos for a product
     */
    function get_product_videos($productId, $featured = false)
    {
        $query = ProductVideo::where('product_id', $productId)
            ->where('is_active', true)
            ->ordered();

        if ($featured) {
            $query->where('is_featured', true);
        }

        return $query->get();
    }
}

if (!function_exists('get_featured_product_video')) {
    /**
     * Get featured video for a product
     */
    function get_featured_product_video($productId)
    {
        return ProductVideo::where('product_id', $productId)
            ->where('is_active', true)
            ->where('is_featured', true)
            ->first();
    }
}
