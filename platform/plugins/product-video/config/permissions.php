<?php

return [
    [
        'name' => 'Product Videos',
        'flag' => 'product-video.index',
    ],
    [
        'name' => 'Create',
        'flag' => 'product-video.create',
        'parent_flag' => 'product-video.index',
    ],
    [
        'name' => 'Edit',
        'flag' => 'product-video.edit',
        'parent_flag' => 'product-video.index',
    ],
    [
        'name' => 'Delete',
        'flag' => 'product-video.destroy',
        'parent_flag' => 'product-video.index',
    ],
];
