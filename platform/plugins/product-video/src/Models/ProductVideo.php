<?php

namespace YourCompany\ProductVideo\Models;

use Botble\Base\Models\BaseModel;
use Botble\Base\Traits\EnumCastable;
use Botble\Media\Models\MediaFile;
use Botble\Ecommerce\Models\Product;

class ProductVideo extends BaseModel
{
    use EnumCastable;

    protected $table = 'product_videos';

    protected $fillable = [
        'product_id',
        'title',
        'description',
        'video_type',
        'media_file_id',
        'video_url',
        'embed_code',
        'thumbnail_id',
        'thumbnail_url',
        'sort_order',
        'is_featured',
        'is_active',
        'duration',
        'video_format',
        'file_size',
        'video_host',
        'external_id',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'duration' => 'integer',
        'file_size' => 'integer',
    ];

    /**
     * Relationship: Belongs to Product
     */
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    /**
     * Relationship: Belongs to Media File (video file)
     */
    public function mediaFile()
    {
        return $this->belongsTo(MediaFile::class, 'media_file_id', 'id');
    }

    /**
     * Relationship: Belongs to Media File (thumbnail)
     */
    public function thumbnail()
    {
        return $this->belongsTo(MediaFile::class, 'thumbnail_id', 'id');
    }

    /**
     * Scope: Get active videos only
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get featured videos
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope: Order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }

    /**
     * Get video display URL or embed code
     */
    public function getVideoSourceAttribute()
    {
        return match ($this->video_type) {
            'upload' => $this->mediaFile?->url,
            'url' => $this->video_url,
            'youtube' => $this->getYouTubeEmbedUrl(),
            'vimeo' => $this->getVimeoEmbedUrl(),
            default => null,
        };
    }

    /**
     * Get YouTube embed URL from URL or ID
     */
    protected function getYouTubeEmbedUrl()
    {
        if ($this->external_id) {
            return "https://www.youtube.com/embed/{$this->external_id}?rel=0";
        }

        if ($this->video_url) {
            // Extract video ID from YouTube URL
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/|embed\.)?([^"&?\s]{11})%i', $this->video_url, $match);
            if ($match && isset($match[1])) {
                return "https://www.youtube.com/embed/{$match[1]}?rel=0";
            }
        }

        return null;
    }

    /**
     * Get Vimeo embed URL
     */
    protected function getVimeoEmbedUrl()
    {
        if ($this->external_id) {
            return "https://player.vimeo.com/video/{$this->external_id}";
        }

        if ($this->video_url) {
            preg_match('~(?:http|https)?(?:www\.)?vimeo\.com/(?:channels/(?:\w+/)?|groups/(?:[^/]*)/videos/|)(\d+)~i', $this->video_url, $match);
            if ($match && isset($match[1])) {
                return "https://player.vimeo.com/video/{$match[1]}";
            }
        }

        return null;
    }

    /**
     * Get thumbnail image URL (this accessor handles auto-generation)
     */
    public function getThumbnailImageAttribute()
    {
        // If thumbnail_url column is set in database, use it
        if (!empty($this->attributes['thumbnail_url'])) {
            return $this->attributes['thumbnail_url'];
        }
        
        // Otherwise try to get from thumbnail relationship
        if ($this->thumbnail) {
            return $this->thumbnail->url;
        }

        // Auto-generate for YouTube videos
        if ($this->video_type === 'youtube' && !empty($this->external_id)) {
            return "https://img.youtube.com/vi/{$this->external_id}/maxresdefault.jpg";
        }

        return null;
    }

    /**
     * Determine if video is embeddable (YouTube, Vimeo, etc.)
     */
    public function isEmbeddable(): bool
    {
        return in_array($this->video_type, ['youtube', 'vimeo', 'embed']);
    }

    /**
     * Determine if video is downloadable
     */
    public function isDownloadable(): bool
    {
        return $this->video_type === 'upload' && $this->mediaFile !== null;
    }
}
