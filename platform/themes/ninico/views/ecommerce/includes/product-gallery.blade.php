@php
    // Get product videos directly from database
    $productVideos = \YourCompany\ProductVideo\Models\ProductVideo::where('product_id', $product->id)
        ->where('is_active', 1)
        ->orderBy('sort_order', 'asc')
        ->orderBy('created_at', 'desc')
        ->get();
@endphp

<style>
    .product-video-thumbnail {
        cursor: pointer;
        position: relative;
        border: 2px solid transparent;
        transition: all 0.3s;
    }
    .product-video-thumbnail:hover {
        border-color: #0989ff;
        opacity: 0.8;
    }
    .video-thumb-icon {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .product-video-thumbnail .fa-play-circle {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 40px !important;
        color: rgba(255, 255, 255, 0.9);
        text-shadow: 0 2px 8px rgba(0,0,0,0.5);
        pointer-events: none;
    }
    
    /* Video Modal Popup */
    .video-modal {
        display: none;
        position: fixed;
        z-index: 99999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.9);
        animation: fadeIn 0.3s;
    }
    .video-modal.active {
        display: flex !important;
        align-items: center;
        justify-content: center;
    }
    .video-modal-content {
        position: relative;
        width: 90%;
        max-width: 1200px;
        background: #000;
        padding: 20px;
        border-radius: 8px;
        animation: slideIn 0.3s;
    }
    .video-modal-close {
        position: absolute;
        top: -40px;
        right: 0;
        color: #fff;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        z-index: 100000;
        background: rgba(0,0,0,0.5);
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .video-modal-close:hover {
        background: rgba(255,0,0,0.8);
    }
    .video-modal iframe,
    .video-modal video {
        width: 100%;
        height: 600px;
        border: none;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideIn {
        from { transform: scale(0.8); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }
    
    @media (max-width: 768px) {
        .video-modal-content {
            width: 95%;
            padding: 10px;
        }
        .video-modal iframe,
        .video-modal video {
            height: 300px;
        }
    }
    
    /* Sticky Floating Video Player - Bottom Right */
    .sticky-video-player {
        position: fixed;
        bottom: 20px;
        right: 20px;
        width: 320px;
        height: 180px;
        background: #000;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4);
        z-index: 9999;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 3px solid #0989ff;
    }
    
    .sticky-video-player:hover {
        transform: scale(1.05);
        box-shadow: 0 12px 48px rgba(0, 0, 0, 0.6);
    }
    
    .sticky-video-player video,
    .sticky-video-player iframe {
        width: 100%;
        height: 100%;
        object-fit: cover;
        pointer-events: none;
    }
    
    .sticky-video-player .play-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(9, 137, 255, 0.9);
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        pointer-events: none;
    }
    
    .sticky-video-player .play-overlay i {
        font-size: 28px;
        color: #fff;
        margin-left: 4px;
    }
    
    .sticky-video-player .close-sticky-video {
        position: absolute;
        top: 8px;
        right: 8px;
        width: 28px;
        height: 28px;
        background: rgba(255, 0, 0, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        opacity: 0;
        transition: opacity 0.3s;
    }
    
    .sticky-video-player:hover .close-sticky-video {
        opacity: 1;
    }
    
    .sticky-video-player .close-sticky-video:hover {
        background: rgba(255, 0, 0, 1);
        transform: scale(1.1);
    }
    
    .sticky-video-player .close-sticky-video i {
        font-size: 14px;
        color: #fff;
    }
    
    .sticky-video-player .video-title {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
        padding: 8px 12px;
        color: #fff;
        font-size: 12px;
        font-weight: 500;
        pointer-events: none;
    }
    
    @media (max-width: 768px) {
        .sticky-video-player {
            width: 240px;
            height: 135px;
            bottom: 15px;
            right: 15px;
        }
        
        .sticky-video-player .play-overlay {
            width: 45px;
            height: 45px;
        }
        
        .sticky-video-player .play-overlay i {
            font-size: 20px;
        }
    }
</style>

<div class="tpproduct-details__nab pr-30 mb-40 product-gallery product-gallery-{{ theme_option('ecommerce_product_gallery_image_style', 'vertical') }}">
    <div class="product-gallery__wrapper" id="productGalleryWrapper">
        @foreach ($productImages as $image)
            <a href="{{ RvMedia::getImageUrl($image) }}" class="product-image-item">
                {{ RvMedia::image($image, $product->name, 'medium') }}
            </a>
        @endforeach
    </div>
    <div class="product-thumbnails" data-vertical="{{ theme_option('ecommerce_product_gallery_image_style', 'vertical') == 'vertical' ? 1 : 0 }}">
        @foreach ($productImages as $image)
            <div class="product-image-thumb">
                {{ RvMedia::image($image, $product->name, 'thumb') }}
            </div>
        @endforeach
        
        @foreach ($productVideos as $index => $video)
            <div class="product-video-thumbnail" data-video-index="{{ $index }}" style="position: relative;">
                @php
                    $thumbnailUrl = $video->thumbnail_url ?? $video->thumbnail_image;
                @endphp
                @if ($thumbnailUrl)
                    <img src="{{ $thumbnailUrl }}" alt="Video thumbnail" class="video-thumb-icon">
                    <i class="fas fa-play-circle"></i>
                @else
                    <div class="video-placeholder-thumb" style="width: 100%; height: 100%; background: #f0f0f0; display: flex; align-items: center; justify-content: center; min-height: 80px;">
                        <i class="fas fa-play-circle" style="font-size: 30px; color: #666;"></i>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</div>

<!-- Video Modal Popup -->
<div id="productVideoModal" class="video-modal">
    <div class="video-modal-content">
        <span class="video-modal-close" onclick="closeVideoModal()">&times;</span>
        <div id="videoModalBody"></div>
    </div>
</div>

<!-- Sticky Floating Video Player (Bottom Right) -->
@if($productVideos->isNotEmpty())
    <div id="stickyVideoPlayer" class="sticky-video-player" onclick="openVideoModalFromSticky()">
        <div class="close-sticky-video" onclick="event.stopPropagation(); closeStickyVideo();">
            <i class="fas fa-times"></i>
        </div>
        <div id="stickyVideoContent">
            @php
                $firstVideo = $productVideos->first();
                $thumbnailUrl = $firstVideo->thumbnail_url ?? $firstVideo->thumbnail_image;
            @endphp
            @if($thumbnailUrl)
                <img src="{{ $thumbnailUrl }}" alt="Video preview" style="width: 100%; height: 100%; object-fit: cover;">
            @else
                <div style="width: 100%; height: 100%; background: #1a1a1a; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-video" style="font-size: 40px; color: #666;"></i>
                </div>
            @endif
            <div class="play-overlay">
                <i class="fas fa-play"></i>
            </div>
        </div>
        <div class="video-title">
            {{ $firstVideo->title ?? 'Product Video' }}
        </div>
    </div>
@endif

<script>
    // Store video data for modal
    const productVideos = @json($productVideos);
    let currentStickyVideoIndex = 0;
    
    // Store player instances for API control
    let stickyYouTubePlayer = null;
    let stickyVimeoPlayer = null;
    let stickyVideoElement = null;
    let currentPlaybackTime = 0;
    
    // Load YouTube IFrame API
    if (!window.YT) {
        const ytScript = document.createElement('script');
        ytScript.src = 'https://www.youtube.com/iframe_api';
        document.head.appendChild(ytScript);
    }
    
    // Load Vimeo Player API
    if (!window.Vimeo) {
        const vimeoScript = document.createElement('script');
        vimeoScript.src = 'https://player.vimeo.com/api/player.js';
        document.head.appendChild(vimeoScript);
    }
    
    // Get current playback time from active player
    async function getCurrentPlaybackTime() {
        try {
            if (stickyYouTubePlayer && typeof stickyYouTubePlayer.getCurrentTime === 'function') {
                return stickyYouTubePlayer.getCurrentTime();
            } else if (stickyVimeoPlayer) {
                return await stickyVimeoPlayer.getCurrentTime();
            } else if (stickyVideoElement) {
                return stickyVideoElement.currentTime || 0;
            }
        } catch (e) {
            console.warn('Could not get playback time:', e);
        }
        return 0;
    }
    
    // Open video modal
    async function openVideoModal(videoIndex, resumeTime = null) {
        const video = productVideos[videoIndex];
        if (!video) {
            return;
        }
        
        // Get current playback time from sticky player if resuming
        if (resumeTime === null) {
            resumeTime = await getCurrentPlaybackTime();
        }
        
        const modal = document.getElementById('productVideoModal');
        const modalBody = document.getElementById('videoModalBody');
        
        let videoHTML = '';
        const startTime = Math.floor(resumeTime || 0);
        
        // Check if it's a YouTube URL
        if (video.external_id && (video.video_url && video.video_url.includes('youtube.com'))) {
            videoHTML = `
                <iframe 
                    width="100%" 
                    height="600" 
                    src="https://www.youtube.com/embed/${video.external_id}?autoplay=1&rel=0&start=${startTime}&modestbranding=1" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            `;
        } 
        // Check if it's a Vimeo URL
        else if (video.external_id && (video.video_url && video.video_url.includes('vimeo.com'))) {
            videoHTML = `
                <iframe 
                    src="https://player.vimeo.com/video/${video.external_id}?autoplay=1&title=0&byline=0&portrait=0" 
                    width="100%" 
                    height="600" 
                    frameborder="0" 
                    allow="autoplay; fullscreen; picture-in-picture" 
                    allowfullscreen>
                </iframe>
            `;
        } 
        // Otherwise, treat as direct video URL
        else if (video.video_url) {
            videoHTML = `
                <video id="modalVideoElement" width="100%" height="600" controls autoplay style="background: #000;">
                    <source src="${video.video_url}" type="video/mp4">
                    <source src="${video.video_url}" type="video/webm">
                    <source src="${video.video_url}" type="video/ogg">
                    Your browser does not support the video tag.
                </video>
            `;
            
            modalBody.innerHTML = videoHTML;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Resume from saved time for direct video
            setTimeout(() => {
                const videoEl = document.getElementById('modalVideoElement');
                if (videoEl && startTime > 0) {
                    videoEl.currentTime = startTime;
                }
                if (videoEl) {
                    videoEl.play().catch(e => console.warn('Autoplay prevented:', e));
                }
            }, 100);
            return;
        }
        
        modalBody.innerHTML = videoHTML;
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    
    // Close video modal
    function closeVideoModal() {
        const modal = document.getElementById('productVideoModal');
        const modalBody = document.getElementById('videoModalBody');
        
        modal.classList.remove('active');
        modalBody.innerHTML = ''; // Clear video to stop playback
        document.body.style.overflow = ''; // Restore body scroll
    }
    
    // Open video modal from sticky player
    async function openVideoModalFromSticky() {
        // Get current playback time before clearing
        const resumeTime = await getCurrentPlaybackTime();
        
        // Stop the sticky mini-player
        destroyStickyPlayers();
        
        // Open modal with resume time
        openVideoModal(currentStickyVideoIndex, resumeTime);
    }
    
    // Destroy all sticky player instances
    function destroyStickyPlayers() {
        if (stickyYouTubePlayer && typeof stickyYouTubePlayer.destroy === 'function') {
            try {
                stickyYouTubePlayer.destroy();
            } catch (e) {
                console.warn('Error destroying YouTube player:', e);
            }
            stickyYouTubePlayer = null;
        }
        
        if (stickyVimeoPlayer && typeof stickyVimeoPlayer.destroy === 'function') {
            try {
                stickyVimeoPlayer.destroy();
            } catch (e) {
                console.warn('Error destroying Vimeo player:', e);
            }
            stickyVimeoPlayer = null;
        }
        
        if (stickyVideoElement) {
            try {
                stickyVideoElement.pause();
                stickyVideoElement.src = '';
            } catch (e) {
                console.warn('Error clearing video element:', e);
            }
            stickyVideoElement = null;
        }
        
        const stickyContent = document.getElementById('stickyVideoContent');
        if (stickyContent) {
            stickyContent.innerHTML = '';
        }
    }
    
    // Load a video into the sticky mini-player and autoplay (muted to satisfy autoplay policies)
    function setStickyVideo(videoIndex) {
        const video = productVideos[videoIndex];
        if (!video) return;

        const stickyPlayer = document.getElementById('stickyVideoPlayer');
        const stickyContent = document.getElementById('stickyVideoContent');
        const titleEl = stickyPlayer ? stickyPlayer.querySelector('.video-title') : null;

        if (!stickyPlayer || !stickyContent) return;

        // Clear existing players
        destroyStickyPlayers();

        // YouTube video - use iframe with autoplay params
        if (video.external_id && (video.video_url && video.video_url.includes('youtube.com'))) {
            stickyContent.innerHTML = `
                <iframe
                    id="ytStickyPlayer_${Date.now()}"
                    width="100%"
                    height="100%"
                    src="https://www.youtube.com/embed/${video.external_id}?autoplay=1&rel=0&mute=1&controls=1&modestbranding=1&playsinline=1"
                    frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    style="border-radius: 12px;">
                </iframe>
            `;
            
            if (titleEl) titleEl.textContent = video.title || 'Product Video';
            stickyPlayer.style.display = 'block';
        }
        // Vimeo video - use iframe with autoplay params
        else if (video.external_id && (video.video_url && video.video_url.includes('vimeo.com'))) {
            stickyContent.innerHTML = `
                <iframe
                    id="vimeoStickyPlayer_${Date.now()}"
                    width="100%"
                    height="100%"
                    src="https://player.vimeo.com/video/${video.external_id}?autoplay=1&muted=1&controls=1&title=0&byline=0&portrait=0"
                    frameborder="0"
                    allow="autoplay; fullscreen; picture-in-picture"
                    allowfullscreen
                    style="border-radius: 12px;">
                </iframe>
            `;
            
            if (titleEl) titleEl.textContent = video.title || 'Product Video';
            stickyPlayer.style.display = 'block';
        }
        // Direct video file URL
        else if (video.video_url) {
            const uniqueId = 'stickyVideoEl_' + Date.now();
            stickyContent.innerHTML = `
                <video id="${uniqueId}" width="100%" height="100%" muted autoplay playsinline controls style="object-fit:cover; border-radius: 12px;">
                    <source src="${video.video_url}" type="video/mp4">
                    <source src="${video.video_url}" type="video/webm">
                    <source src="${video.video_url}" type="video/ogg">
                    Your browser does not support the video tag.
                </video>
            `;
            
            if (titleEl) titleEl.textContent = video.title || 'Product Video';
            stickyPlayer.style.display = 'block';
            
            // Store reference and play
            setTimeout(() => {
                stickyVideoElement = document.getElementById(uniqueId);
                if (stickyVideoElement) {
                    stickyVideoElement.currentTime = 0;
                    const playPromise = stickyVideoElement.play();
                    if (playPromise !== undefined) {
                        playPromise.catch(e => console.warn('Autoplay prevented:', e));
                    }
                }
            }, 50);
        }
    }
    
    // Close sticky video player
    function closeStickyVideo() {
        const stickyPlayer = document.getElementById('stickyVideoPlayer');
        if (stickyPlayer) {
            // Destroy all player instances and clear content
            destroyStickyPlayers();
            stickyPlayer.style.display = 'none';
        }
    }
    
    // Initialize video thumbnails
    document.addEventListener('DOMContentLoaded', function() {
        const videoThumbs = document.querySelectorAll('.product-video-thumbnail');
        
        videoThumbs.forEach((thumb) => {
            thumb.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const videoIndex = parseInt(this.getAttribute('data-video-index'));
                currentStickyVideoIndex = videoIndex; // Update sticky player index
                // show and autoplay in sticky mini-player (muted)
                setStickyVideo(videoIndex);
            });
        });
        
        // Close modal when clicking outside
        const modal = document.getElementById('productVideoModal');
        if (modal) {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeVideoModal();
                }
            });
        }
        
        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeVideoModal();
            }
        });
    });
</script>