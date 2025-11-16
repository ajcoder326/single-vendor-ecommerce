<?php
require 'bootstrap/app.php';
$app = require_once 'bootstrap/app.php';

// Boot the application
$kernel = $app->make(\Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Get sizes
$sizes = config('media.sizes');
echo "Config media.sizes:\n";
var_dump($sizes);

// Get RvMedia sizes
$rvMedia = app(\Botble\Media\RvMedia::class);
echo "\n\nRvMedia::getSizes():\n";
var_dump($rvMedia->getSizes());
