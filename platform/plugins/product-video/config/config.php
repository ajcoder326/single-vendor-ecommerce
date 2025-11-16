<?php

return [
    // Video upload settings
    'upload' => [
        'max_file_size' => 500, // MB
        'allowed_formats' => ['mp4', 'webm', 'ogg', 'mov', 'avi', 'mkv'],
    ],

    // Thumbnail settings
    'thumbnail' => [
        'max_file_size' => 5, // MB
        'allowed_formats' => ['jpg', 'jpeg', 'png', 'webp'],
    ],

    // Video player settings
    'player' => [
        'autoplay' => false,
        'controls' => true,
        'loop' => false,
        'muted' => false,
        'width' => '100%',
        'height' => 'auto',
    ],

    // External video settings
    'external' => [
        'youtube' => [
            'allow_embedding' => true,
            'autoplay' => false,
            'related_videos' => false,
        ],
        'vimeo' => [
            'allow_embedding' => true,
            'autoplay' => false,
            'byline' => true,
            'portrait' => false,
        ],
    ],

    // Gallery settings
    'gallery' => [
        'show_thumbnails' => true,
        'thumbnail_size' => 'small', // small, medium, large
        'items_per_row' => 4,
    ],
];
