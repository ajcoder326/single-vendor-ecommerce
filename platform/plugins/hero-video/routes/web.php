<?php

use Botble\Base\Facades\AdminHelper;
use Illuminate\Support\Facades\Route;
use Botble\HeroVideo\Http\Controllers\HeroVideoController;

AdminHelper::registerRoutes(function () {
    Route::group(['prefix' => 'hero-videos', 'as' => 'hero-videos.'], function () {
        Route::resource('', HeroVideoController::class)->parameters(['' => 'hero-video']);
    });
});
