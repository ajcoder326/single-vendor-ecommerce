<!-- Hero Video Background Section -->
<div class="hero-video-section" style="position: relative; width: 100%; height: {{ $height }}; overflow: hidden; background-color: #000;">
    @foreach($videos as $index => $video)
        <div class="hero-video-slide {{ $index === 0 ? 'active' : '' }}" data-slide="{{ $index }}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: {{ $index === 0 ? '1' : '0' }}; transition: opacity 1s ease-in-out;">
            <!-- Video Background -->
            <div class="video-background" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1;">
                @if($video->video_type === 'youtube' || $video->video_type === 'vimeo')
                    <!-- Embedded Video (YouTube/Vimeo) -->
                    <iframe 
                        src="{{ $video->video_source }}" 
                        frameborder="0" 
                        allow="autoplay; fullscreen; picture-in-picture" 
                        style="position: absolute; top: 50%; left: 50%; width: 100vw; height: 100vh; transform: translate(-50%, -50%); pointer-events: none;"
                    ></iframe>
                @else
                    <!-- Uploaded Video -->
                    @if($video->video_source)
                        <video 
                            class="hero-background-video"
                            playsinline 
                            autoplay 
                            muted 
                            loop 
                            @if($video->thumbnail_image) poster="{{ $video->thumbnail_image }}" @endif
                            style="position: absolute; top: 50%; left: 50%; min-width: 100%; min-height: 100%; width: auto; height: auto; transform: translate(-50%, -50%); object-fit: cover;"
                        >
                            <source src="{{ $video->video_source }}" type="video/mp4">
                            <source src="{{ $video->video_source }}" type="video/webm">
                            Your browser does not support the video tag.
                        </video>
                    @else
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); color: white; text-align: center;">
                            <p>No video source available</p>
                            <small>Video Type: {{ $video->video_type }}</small><br>
                            <small>Video File: {{ $video->video_file ?? 'Not set' }}</small>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Dark Overlay -->
            <div class="video-overlay" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, {{ $video->overlay_opacity / 100 }}); z-index: 2;"></div>

            <!-- Content Overlay -->
            <div class="hero-content" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); z-index: 3; text-align: center; color: {{ $video->text_color }}; max-width: 800px; width: 90%; padding: 20px;">
                @if($video->subtitle)
                    <p class="hero-subtitle" style="font-size: 18px; margin-bottom: 15px; text-transform: uppercase; letter-spacing: 2px; font-weight: 500; animation: fadeInUp 1s ease-out 0.3s both;">
                        {{ $video->subtitle }}
                    </p>
                @endif

                @if($video->title)
                    <h1 class="hero-title" style="font-size: 56px; font-weight: 700; margin-bottom: 20px; line-height: 1.2; animation: fadeInUp 1s ease-out 0.5s both;">
                        {{ $video->title }}
                    </h1>
                @endif

                @if($video->description)
                    <p class="hero-description" style="font-size: 20px; margin-bottom: 30px; line-height: 1.6; animation: fadeInUp 1s ease-out 0.7s both;">
                        {{ $video->description }}
                    </p>
                @endif

                @if($video->button_text && $video->button_url)
                    <a href="{{ $video->button_url }}" 
                       target="{{ $video->button_target }}" 
                       class="hero-button" 
                       style="display: inline-block; padding: 15px 40px; background-color: #fff; color: #000; font-size: 16px; font-weight: 600; text-decoration: none; border-radius: 4px; transition: all 0.3s ease; animation: fadeInUp 1s ease-out 0.9s both; text-transform: uppercase; letter-spacing: 1px;">
                        {{ $video->button_text }} <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                    </a>
                @endif
            </div>
        </div>
    @endforeach

    <!-- Navigation Dots (if multiple videos) -->
    @if($videos->count() > 1)
        <div class="hero-dots" style="position: absolute; bottom: 30px; left: 50%; transform: translateX(-50%); z-index: 4; display: flex; gap: 10px;">
            @foreach($videos as $index => $video)
                <button 
                    class="hero-dot {{ $index === 0 ? 'active' : '' }}" 
                    data-slide="{{ $index }}"
                    onclick="goToSlide({{ $index }})"
                    style="width: 12px; height: 12px; border-radius: 50%; background-color: {{ $index === 0 ? '#fff' : 'rgba(255,255,255,0.5)' }}; border: none; cursor: pointer; transition: background-color 0.3s ease;"
                ></button>
            @endforeach
        </div>
    @endif
</div>

<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .hero-button:hover {
        background-color: #f0f0f0 !important;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }

    .hero-dot:hover {
        background-color: rgba(255,255,255,0.8) !important;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .hero-title {
            font-size: 36px !important;
        }
        .hero-subtitle {
            font-size: 14px !important;
        }
        .hero-description {
            font-size: 16px !important;
        }
        .hero-button {
            padding: 12px 30px !important;
            font-size: 14px !important;
        }
    }
</style>

@if($videos->count() > 1)
<script>
    let currentSlide = 0;
    const totalSlides = {{ $videos->count() }};
    const autoplayEnabled = {{ $autoplay === 'true' ? 'true' : 'false' }};
    let autoplayInterval;

    function goToSlide(slideIndex) {
        // Hide current slide
        const slides = document.querySelectorAll('.hero-video-slide');
        const dots = document.querySelectorAll('.hero-dot');
        
        slides[currentSlide].style.opacity = '0';
        dots[currentSlide].classList.remove('active');
        dots[currentSlide].style.backgroundColor = 'rgba(255,255,255,0.5)';
        
        // Show new slide
        currentSlide = slideIndex;
        slides[currentSlide].style.opacity = '1';
        dots[currentSlide].classList.add('active');
        dots[currentSlide].style.backgroundColor = '#fff';
        
        // Restart autoplay timer
        if (autoplayEnabled) {
            clearInterval(autoplayInterval);
            startAutoplay();
        }
    }

    function nextSlide() {
        const nextIndex = (currentSlide + 1) % totalSlides;
        goToSlide(nextIndex);
    }

    function startAutoplay() {
        autoplayInterval = setInterval(nextSlide, 7000); // Change slide every 7 seconds
    }

    // Start autoplay if enabled
    if (autoplayEnabled && totalSlides > 1) {
        startAutoplay();
    }
</script>
@endif

<script>
// Ensure all videos play on page load
document.addEventListener('DOMContentLoaded', function() {
    const videos = document.querySelectorAll('.hero-background-video');
    
    videos.forEach(function(video) {
        // Force play the video
        video.muted = true; // Ensure it's muted for autoplay to work
        video.play().catch(function(error) {
            console.log('Video autoplay failed:', error);
            // Retry on user interaction
            document.addEventListener('click', function() {
                video.play().catch(function(err) {
                    console.log('Video play failed even after interaction:', err);
                });
            }, { once: true });
        });

        // Handle video loading errors
        video.addEventListener('error', function(e) {
            console.error('Video loading error:', e);
            console.error('Video source:', video.querySelector('source')?.src);
        });

        // Log when video starts playing
        video.addEventListener('playing', function() {
            console.log('Video is now playing');
        });

        // Ensure video keeps looping
        video.addEventListener('ended', function() {
            video.currentTime = 0;
            video.play();
        });
    });

    // Try to play after a short delay (sometimes helps with browser restrictions)
    setTimeout(function() {
        videos.forEach(function(video) {
            if (video.paused) {
                video.play().catch(function(error) {
                    console.log('Delayed video play attempt failed:', error);
                });
            }
        });
    }, 500);
});
</script>
