<!-- Frontend: Product Video Display Component -->
<div class="product-videos-section mt-5">
    <h4 class="mb-4">
        <i class="fas fa-video"></i> {{ __('Video Gallery') }}
    </h4>

    <div class="row">
        <!-- Primary Video Player -->
        <div class="col-lg-8">
            <div id="primaryVideoContainer" class="video-player-container mb-4">
                @if($videos->isNotEmpty())
                    @php $primaryVideo = $videos->where('is_featured', true)->first() ?? $videos->first(); @endphp
                    <div class="primary-video">
                        @if($primaryVideo->isEmbeddable())
                            <div class="ratio ratio-16x9">
                                <iframe src="{{ $primaryVideo->getVideoSourceAttribute() }}" 
                                    title="{{ $primaryVideo->title }}" 
                                    allowfullscreen="" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    loading="lazy">
                                </iframe>
                            </div>
                        @elseif($primaryVideo->isDownloadable())
                            <video controls style="width: 100%; height: auto;" poster="{{ $primaryVideo->thumbnail_url ?? '' }}">
                                <source src="{{ $primaryVideo->getVideoSourceAttribute() }}" type="video/{{ $primaryVideo->video_format }}">
                                Your browser does not support HTML5 video.
                            </video>
                        @endif
                        <div class="video-info mt-3">
                            <h5>{{ $primaryVideo->title ?? 'Product Video' }}</h5>
                            @if($primaryVideo->description)
                                <p class="text-muted">{{ $primaryVideo->description }}</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> No videos available for this product.
                    </div>
                @endif
            </div>
        </div>

        <!-- Video Thumbnails Sidebar -->
        <div class="col-lg-4">
            @if($videos->count() > 1)
                <div class="video-thumbnails">
                    <h6 class="mb-3">{{ __('More Videos') }}</h6>
                    <div class="video-thumbnail-list">
                        @foreach($videos as $video)
                            <div class="video-thumbnail-item mb-3 cursor-pointer" onclick="loadVideo(this, '{{ $video->id }}')">
                                @if($video->thumbnail_url)
                                    <div class="thumbnail-image position-relative">
                                        <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="img-fluid rounded">
                                        <div class="play-overlay">
                                            <i class="fas fa-play-circle"></i>
                                        </div>
                                    </div>
                                @else
                                    <div class="thumbnail-placeholder rounded bg-secondary p-3 text-center text-white">
                                        <i class="fas fa-video fa-2x"></i>
                                    </div>
                                @endif
                                <small class="d-block mt-2">{{ Str::limit($video->title, 30) }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Video Statistics -->
            <div class="video-stats mt-4 p-3 bg-light rounded">
                <h6 class="mb-3">{{ __('Video Information') }}</h6>
                <ul class="list-unstyled text-sm">
                    @if($videos->count() > 0)
                        <li><strong>{{ __('Total Videos') }}:</strong> {{ $videos->count() }}</li>
                        @if($primaryVideo->duration)
                            <li><strong>{{ __('Duration') }}:</strong> {{ gmdate('H:i:s', $primaryVideo->duration) }}</li>
                        @endif
                        @if($primaryVideo->video_format)
                            <li><strong>{{ __('Format') }}:</strong> {{ strtoupper($primaryVideo->video_format) }}</li>
                        @endif
                        @if($primaryVideo->file_size)
                            <li><strong>{{ __('File Size') }}:</strong> {{ round($primaryVideo->file_size / 1024 / 1024, 2) }} MB</li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .video-player-container {
        background-color: #000;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .ratio {
        --bs-aspect-ratio: 66.66%;
    }

    .ratio-16x9 {
        --bs-aspect-ratio: 56.25%;
    }

    .ratio > * {
        width: 100%;
        height: 100%;
        border: none;
    }

    video {
        max-height: 500px;
        object-fit: contain;
    }

    .video-info {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 0 0 8px 8px;
    }

    .video-thumbnail-item {
        position: relative;
        overflow: hidden;
        border-radius: 6px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
    }

    .video-thumbnail-item:hover {
        border-color: #007bff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    .video-thumbnail-item.active {
        border-color: #28a745;
        box-shadow: 0 2px 8px rgba(40,167,69,0.25);
    }

    .thumbnail-image {
        overflow: hidden;
        height: 100px;
    }

    .thumbnail-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .play-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        color: white;
        font-size: 2rem;
    }

    .video-thumbnail-item:hover .play-overlay {
        opacity: 1;
    }

    .thumbnail-placeholder {
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .video-stats {
        border-left: 4px solid #007bff;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
    function loadVideo(element, videoId) {
        // Fetch video data and update player
        fetch(`/api/products/{{ $product->id }}/videos`)
            .then(response => response.json())
            .then(data => {
                const video = data.videos.find(v => v.id == videoId);
                if (video) {
                    updateVideoPlayer(video);
                    
                    // Update active thumbnail
                    document.querySelectorAll('.video-thumbnail-item').forEach(item => {
                        item.classList.remove('active');
                    });
                    element.classList.add('active');
                }
            });
    }

    function updateVideoPlayer(video) {
        const container = document.getElementById('primaryVideoContainer');
        let videoHtml = '';

        if (video.is_embeddable || video.video_type === 'youtube' || video.video_type === 'vimeo') {
            videoHtml = `
                <div class="ratio ratio-16x9">
                    <iframe src="${video.embed_url || getEmbedUrl(video)}" 
                        title="${video.title}" 
                        allowfullscreen="" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        loading="lazy">
                    </iframe>
                </div>
            `;
        } else if (video.video_type === 'upload') {
            videoHtml = `
                <video controls style="width: 100%; height: auto;" poster="${video.thumbnail_url || ''}">
                    <source src="${video.video_source}" type="video/${video.video_format}">
                    Your browser does not support HTML5 video.
                </video>
            `;
        }

        const videoInfo = `
            <div class="video-info mt-3">
                <h5>${video.title || 'Product Video'}</h5>
                ${video.description ? `<p class="text-muted">${video.description}</p>` : ''}
            </div>
        `;

        container.innerHTML = `<div class="primary-video">${videoHtml}${videoInfo}</div>`;
    }

    function getEmbedUrl(video) {
        if (video.video_type === 'youtube') {
            return `https://www.youtube.com/embed/${video.external_id}?rel=0`;
        } else if (video.video_type === 'vimeo') {
            return `https://player.vimeo.com/video/${video.external_id}`;
        }
        return video.video_url;
    }

    // Initialize first thumbnail as active on page load
    document.addEventListener('DOMContentLoaded', function() {
        const firstThumbnail = document.querySelector('.video-thumbnail-item');
        if (firstThumbnail) {
            firstThumbnail.classList.add('active');
        }
    });
</script>
