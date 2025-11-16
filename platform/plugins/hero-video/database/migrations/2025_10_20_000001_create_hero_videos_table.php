<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_videos', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('title', 255)->nullable();
            $table->string('subtitle', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('button_text', 100)->nullable();
            $table->string('button_url', 500)->nullable();
            $table->string('button_target', 20)->default('_self');
            $table->string('video_type', 20)->default('upload'); // upload, youtube, vimeo
            $table->text('video_url')->nullable();
            $table->string('video_file', 500)->nullable();
            $table->string('thumbnail_image', 500)->nullable();
            $table->integer('overlay_opacity')->default(50);
            $table->string('text_color', 20)->default('#ffffff');
            $table->string('status', 20)->default('published');
            $table->integer('order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_videos');
    }
};
