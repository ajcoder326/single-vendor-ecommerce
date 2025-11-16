<?php

namespace Botble\HeroVideo\Models;

use Botble\Base\Models\BaseModel;

class HeroVideo extends BaseModel
{
    protected $table = 'hero_videos';

    protected $fillable = [
        'name',
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_url',
        'button_target',
        'video_type',
        'video_url',
        'video_file',
        'thumbnail_image',
        'overlay_opacity',
        'text_color',
        'status',
        'order',
    ];

    protected $casts = [
        'status' => 'string',
        'order' => 'integer',
        'overlay_opacity' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    public function getVideoSourceAttribute()
    {
        if ($this->video_type === 'youtube') {
            // Extract YouTube video ID
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->video_url, $matches);
            $videoId = $matches[1] ?? null;
            return $videoId ? "https://www.youtube.com/embed/{$videoId}?autoplay=1&mute=1&loop=1&controls=0&showinfo=0&playlist={$videoId}" : $this->video_url;
        } elseif ($this->video_type === 'vimeo') {
            // Extract Vimeo video ID
            preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches);
            $videoId = $matches[1] ?? null;
            return $videoId ? "https://player.vimeo.com/video/{$videoId}?autoplay=1&muted=1&loop=1&background=1" : $this->video_url;
        } else {
            // Handle uploaded video file
            if (!$this->video_file) {
                return null;
            }
            
            // If it's already a full URL, return as is
            if (filter_var($this->video_file, FILTER_VALIDATE_URL)) {
                return $this->video_file;
            }
            
            // If it starts with http/https, return as is
            if (str_starts_with($this->video_file, 'http://') || str_starts_with($this->video_file, 'https://')) {
                return $this->video_file;
            }
            
            // Use RvMedia to get the proper URL
            return \Botble\Media\Facades\RvMedia::url($this->video_file);
        }
    }
}
