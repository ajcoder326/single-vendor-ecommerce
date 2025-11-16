<?php

namespace YourCompany\ProductVideo\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Ecommerce\Models\Product;
use Illuminate\Http\Request;
use YourCompany\ProductVideo\Models\ProductVideo;
use YourCompany\ProductVideo\Forms\ProductVideoForm;

class ProductVideoController extends BaseController
{
    /**
     * Store a newly created video for a product
     */
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'video_type' => 'required|in:upload,url',
            'video_url' => 'required|string',
            'thumbnail_url' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['product_id'] = $product->id;
        $validated['is_active'] = $validated['is_active'] ?? true;
        $validated['title'] = 'Product Video';
        $validated['sort_order'] = 0;

        // Extract external ID from URLs if needed (YouTube/Vimeo detection)
        if (strpos($validated['video_url'], 'youtube.com') !== false || strpos($validated['video_url'], 'youtu.be') !== false) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?\s]{11})%i', $validated['video_url'], $match);
            if ($match && isset($match[1])) {
                $validated['external_id'] = $match[1];
                $validated['video_type'] = 'youtube';
            }
        } elseif (strpos($validated['video_url'], 'vimeo.com') !== false) {
            preg_match('~(?:http|https)?(?:www\.)?vimeo\.com/(?:channels/(?:\w+/)?|groups/(?:[^/]*)/videos/|)(\d+)~i', $validated['video_url'], $match);
            if ($match && isset($match[1])) {
                $validated['external_id'] = $match[1];
                $validated['video_type'] = 'vimeo';
            }
        }

        $video = ProductVideo::create($validated);

        return response()->json([
            'error' => false,
            'message' => 'Video added successfully!',
            'data' => ['video' => $video]
        ]);
    }

    /**
     * Update an existing product video
     */
    public function update(Request $request, ProductVideo $video)
    {
        $validated = $request->validate([
            'video_type' => 'required|in:upload,url',
            'video_url' => 'required|string',
            'thumbnail_url' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $validated['is_active'] ?? true;

        // Auto-detect YouTube/Vimeo
        if (strpos($validated['video_url'], 'youtube.com') !== false || strpos($validated['video_url'], 'youtu.be') !== false) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?\s]{11})%i', $validated['video_url'], $match);
            if ($match && isset($match[1])) {
                $validated['external_id'] = $match[1];
                $validated['video_type'] = 'youtube';
            }
        } elseif (strpos($validated['video_url'], 'vimeo.com') !== false) {
            preg_match('~(?:http|https)?(?:www\.)?vimeo\.com/(?:channels/(?:\w+/)?|groups/(?:[^/]*)/videos/|)(\d+)~i', $validated['video_url'], $match);
            if ($match && isset($match[1])) {
                $validated['external_id'] = $match[1];
                $validated['video_type'] = 'vimeo';
            }
        }

        $video->update($validated);

        return response()->json([
            'error' => false,
            'message' => 'Video updated successfully!',
            'data' => ['video' => $video]
        ]);
    }

    /**
     * Delete a product video
     */
    public function destroy(ProductVideo $video)
    {
        $video->delete();

        return response()->json([
            'error' => false,
            'message' => 'Video deleted successfully!'
        ]);
    }

    /**
     * Reorder videos for a product
     */
    public function reorder(Request $request, Product $product): BaseHttpResponse
    {
        $order = $request->validate([
            'videos' => 'required|array',
            'videos.*' => 'integer|exists:product_videos,id',
        ]);

        foreach ($order['videos'] as $index => $videoId) {
            ProductVideo::where('id', $videoId)
                ->where('product_id', $product->id)
                ->update(['sort_order' => $index]);
        }

        return $this->httpResponse()
            ->setMessage(__('product-video::messages.videos_reordered_successfully'));
    }

    /**
     * Get videos for a product (API endpoint for modal)
     */
    public function indexByProduct(Product $product)
    {
        $videos = $product->videos()->ordered()->get();

        return response()->json([
            'error' => false,
            'data' => ['videos' => $videos],
            'videos' => $videos
        ]);
    }

    // API method used by frontend
    public function getProductVideos(Product $product)
    {
        $videos = $product->videos()->active()->ordered()->get();

        return response()->json(['videos' => $videos]);
    }

    public function getFeaturedVideoApi(Product $product)
    {
        $video = $product->videos()->active()->featured()->first();
        return response()->json(['video' => $video]);
    }
}
