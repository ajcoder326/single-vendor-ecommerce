<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_videos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id')->index();
            $table->string('title')->nullable();
            $table->longText('description')->nullable();
            
            // Video source options
            $table->enum('video_type', ['upload', 'url', 'youtube', 'vimeo'])->default('upload');
            
            // For uploaded videos (media file ID)
            $table->unsignedBigInteger('media_file_id')->nullable()->index();
            
            // For external URLs (YouTube, Vimeo, custom)
            $table->string('video_url')->nullable();
            
            // For YouTube/Vimeo
            $table->string('embed_code')->nullable();
            
            // Video thumbnail (media file ID or URL)
            $table->unsignedBigInteger('thumbnail_id')->nullable()->index();
            $table->string('thumbnail_url')->nullable();
            
            // Display settings
            $table->integer('sort_order')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            
            // Video metadata
            $table->integer('duration')->nullable(); // Duration in seconds
            $table->string('video_format')->nullable(); // mp4, webm, etc.
            $table->unsignedBigInteger('file_size')->nullable(); // File size in bytes
            
            // Additional metadata
            $table->string('video_host')->nullable(); // youtube, vimeo, etc.
            $table->string('external_id')->nullable(); // External video ID
            
            $table->timestamps();
            
            // Foreign keys
            $table->foreign('product_id')
                ->references('id')
                ->on('ec_products')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_videos');
    }
};
