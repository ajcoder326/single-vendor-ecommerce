<!-- Admin: Product Video Management Section -->
<div class="card mt-4" id="product-videos-section">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-video"></i> {{ trans('plugins/product-video::messages.title') }}
        </h3>
        <div class="card-tools">
            <button type="button" class="btn btn-sm btn-primary" id="add-video-btn">
                <i class="fas fa-plus"></i> {{ trans('plugins/product-video::messages.add_video') }}
            </button>
        </div>
    </div>
    <div class="card-body">
        <div id="videos-list" class="sortable-videos">
            @forelse($videos ?? [] as $video)
                <div class="video-item sortable-item mb-3 p-3 border rounded" data-video-id="{{ $video->id }}">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            @if($video->thumbnail_url)
                                <img src="{{ $video->thumbnail_url }}" alt="Video thumbnail" class="img-fluid rounded" style="max-height: 100px;">
                            @else
                                <div class="bg-secondary text-white p-3 rounded text-center">
                                    <i class="fas fa-video fa-2x"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <h5>{{ $video->title ?? 'Product Video' }}</h5>
                            <small class="text-muted">
                                <strong>Type:</strong> 
                                @if($video->video_type === 'upload')
                                    <span class="badge badge-info">Uploaded File</span>
                                @elseif($video->video_type === 'youtube')
                                    <span class="badge badge-danger">YouTube</span>
                                @elseif($video->video_type === 'vimeo')
                                    <span class="badge badge-primary">Vimeo</span>
                                @else
                                    <span class="badge badge-secondary">URL</span>
                                @endif
                            </small><br>
                            <small class="text-muted">
                                <strong>URL:</strong> {{ Str::limit($video->video_url, 50) }}
                            </small>
                        </div>
                        <div class="col-md-3 text-right">
                            <button type="button" class="btn btn-sm btn-info edit-video-btn" data-video-id="{{ $video->id }}">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button type="button" class="btn btn-sm btn-danger delete-video-btn" data-video-id="{{ $video->id }}">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> {{ trans('plugins/product-video::messages.no_videos') }}
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Video Modal -->
<div class="modal fade" id="videoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add/Edit Video</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form id="videoForm" enctype="multipart/form-data">
                <input type="hidden" id="videoId" name="video_id">
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="is_active" value="1">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="videoType">Video Type *</label>
                        <select class="form-control" id="videoType" name="video_type" required>
                            <option value="">-- Select Type --</option>
                            <option value="upload">Upload Video File</option>
                            <option value="url">Video URL (YouTube, Vimeo, etc.)</option>
                        </select>
                    </div>

                    <!-- Video Upload Field -->
                    <div class="form-group" id="mediaFileField" style="display: none;">
                        <label for="videoUrl">Video File *</label>
                        <input type="text" class="form-control" id="videoUrl" name="video_url" placeholder="Enter video file path" required>
                        <small class="form-text text-muted">Enter the path to your uploaded video file</small>
                    </div>

                    <!-- Video URL Field -->
                    <div class="form-group" id="videoUrlField" style="display: none;">
                        <label for="videoUrlExternal">Video URL *</label>
                        <input type="text" class="form-control" id="videoUrlExternal" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
                        <small class="form-text text-muted">Enter YouTube, Vimeo, or any video URL</small>
                    </div>

                    <!-- Thumbnail Field -->
                    <div class="form-group">
                        <label for="thumbnailUrl">Thumbnail Image URL</label>
                        <input type="text" class="form-control" id="thumbnailUrl" name="thumbnail_url" placeholder="https://example.com/thumbnail.jpg (optional)">
                        <small class="form-text text-muted">Optional: Enter a thumbnail image URL</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="saveVideoBtn">Save Video</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    .sortable-videos {
        min-height: 100px;
    }

    .video-item {
        background-color: #f8f9fa;
        transition: all 0.2s ease;
    }

    .video-item:hover {
        background-color: #e9ecef;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .sortable-item.ui-sortable-helper {
        opacity: 0.6;
        background-color: #fff3cd;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    window.toggleVideoFields = function() {
        const videoType = document.getElementById('videoType').value;
        const mediaFileField = document.getElementById('mediaFileField');
        const videoUrlField = document.getElementById('videoUrlField');
        const videoUrlInput = document.getElementById('videoUrl');
        const videoUrlExternalInput = document.getElementById('videoUrlExternal');

        console.log('Toggle video fields called, type:', videoType);

        // Hide all fields first
        if (mediaFileField) mediaFileField.style.display = 'none';
        if (videoUrlField) videoUrlField.style.display = 'none';
        
        // Remove required from both
        if (videoUrlInput) videoUrlInput.removeAttribute('required');
        if (videoUrlExternalInput) videoUrlExternalInput.removeAttribute('required');

        // Show relevant field based on type
        if (videoType === 'upload' && mediaFileField) {
            mediaFileField.style.display = 'block';
            if (videoUrlInput) videoUrlInput.setAttribute('required', 'required');
        } else if (videoType === 'url' && videoUrlField) {
            videoUrlField.style.display = 'block';
            if (videoUrlExternalInput) videoUrlExternalInput.setAttribute('required', 'required');
        }
    };
    
    // Add change event listener to video type dropdown
    const videoTypeSelect = document.getElementById('videoType');
    if (videoTypeSelect) {
        videoTypeSelect.addEventListener('change', window.toggleVideoFields);
    }

    // Add Video button click handler
    const addVideoBtn = document.getElementById('add-video-btn');
    const videoModal = document.getElementById('videoModal');
    
    if (addVideoBtn && videoModal) {
        addVideoBtn.addEventListener('click', function(e) {
            e.preventDefault();
            console.log('Add Video button clicked');
            
            const form = document.getElementById('videoForm');
            if (form) {
                form.reset();
                const videoIdInput = document.getElementById('videoId');
                if (videoIdInput) videoIdInput.value = '';
            }
            
            // Try Bootstrap 5 Modal
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                console.log('Using Bootstrap 5 Modal');
                const modal = new bootstrap.Modal(videoModal);
                modal.show();
            }
            // Fallback to jQuery Bootstrap
            else if (typeof $ !== 'undefined' && $.fn.modal) {
                console.log('Using jQuery Bootstrap Modal');
                $(videoModal).modal('show');
            }
            // Manual fallback
            else {
                console.log('Manual modal display');
                videoModal.style.display = 'block';
                videoModal.classList.add('show');
                document.body.classList.add('modal-open');
                
                // Add backdrop
                const backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show';
                backdrop.id = 'videoModalBackdrop';
                document.body.appendChild(backdrop);
            }
        });
    } else {
        console.error('Add Video button or modal not found!', {
            button: !!addVideoBtn,
            modal: !!videoModal
        });
    }
    
    // Close modal handlers
    const closeButtons = document.querySelectorAll('#videoModal [data-dismiss="modal"], #videoModal .close');
    closeButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            if (videoModal) {
                videoModal.style.display = 'none';
                videoModal.classList.remove('show');
                document.body.classList.remove('modal-open');
                
                const backdrop = document.getElementById('videoModalBackdrop');
                if (backdrop) backdrop.remove();
            }
        });
    });

    // Save Video button click handler - using event delegation
    document.addEventListener('click', function(e) {
        if (e.target && e.target.id === 'saveVideoBtn') {
            e.preventDefault();
            console.log('Save Video button clicked');
            
            // Find the modal and form
            const modal = document.getElementById('videoModal');
            const form = modal ? modal.querySelector('#videoForm') : document.getElementById('videoForm');
            
            console.log('Modal:', modal);
            console.log('Form:', form);
            
            if (!form) {
                console.error('Form not found! Trying alternative method...');
                
                // Alternative: collect data directly without form element
                const videoType = document.getElementById('videoType');
                const videoUrlUpload = document.getElementById('videoUrl');
                const videoUrlExternal = document.getElementById('videoUrlExternal');
                const thumbnailUrl = document.getElementById('thumbnailUrl');
                const videoId = document.getElementById('videoId');
                
                console.log('Elements found:', {
                    videoType: !!videoType,
                    videoUrlUpload: !!videoUrlUpload,
                    videoUrlExternal: !!videoUrlExternal,
                    thumbnailUrl: !!thumbnailUrl,
                    videoId: !!videoId
                });
                
                if (!videoType) {
                    alert('Error: Form elements not found. Please refresh the page and try again.');
                    return;
                }
                
                const videoTypeValue = videoType.value;
                const videoUrlValue = videoTypeValue === 'upload' 
                    ? (videoUrlUpload ? videoUrlUpload.value : '') 
                    : (videoUrlExternal ? videoUrlExternal.value : '');
                const thumbnailUrlValue = thumbnailUrl ? thumbnailUrl.value : '';
                const videoIdValue = videoId ? videoId.value : '';
                const productId = {{ $product->id }};
                
                console.log('Collected data (alternative method):', {
                    video_type: videoTypeValue,
                    video_url: videoUrlValue,
                    thumbnail_url: thumbnailUrlValue,
                    video_id: videoIdValue,
                    product_id: productId
                });
                
                // Validation
                if (!videoTypeValue) {
                    alert('Please select a video type');
                    return;
                }
                
                if (!videoUrlValue) {
                    alert('Please enter a video URL');
                    return;
                }
                
                const url = videoIdValue 
                    ? `/admin/product-videos/videos/${videoIdValue}` 
                    : `/admin/product-videos/products/${productId}/videos`;
                const method = videoIdValue ? 'PUT' : 'POST';
                
                const data = {
                    video_type: videoTypeValue,
                    video_url: videoUrlValue,
                    thumbnail_url: thumbnailUrlValue || '',
                    product_id: productId,
                    is_active: 1
                };
                
                console.log('Sending data:', data);
                console.log('URL:', url);
                console.log('Method:', method);

                fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(data)
                })
                .then(response => {
                    console.log('Response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Response data:', data);
                    if (data.error) {
                        alert('Error: ' + data.message);
                    } else {
                        alert(data.message || 'Video saved successfully!');
                        location.reload();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Failed to save video. Check console for details.');
                });
                
                return;
            }
            
            console.log('Form found:', form);
            
            // Manually collect form data
            const videoType = document.getElementById('videoType').value;
            const videoUrl = videoType === 'upload' 
                ? document.getElementById('videoUrl')?.value 
                : document.getElementById('videoUrlExternal')?.value;
            const thumbnailUrl = document.getElementById('thumbnailUrl')?.value;
            const videoId = document.getElementById('videoId')?.value;
            const productId = {{ $product->id }};
            
            console.log('Collected data:', {
                video_type: videoType,
                video_url: videoUrl,
                thumbnail_url: thumbnailUrl,
                video_id: videoId,
                product_id: productId
            });
            
            // Validation
            if (!videoType) {
                alert('Please select a video type');
                return;
            }
            
            if (!videoUrl) {
                alert('Please enter a video URL');
                return;
            }
            
            const url = videoId 
                ? `/admin/product-videos/videos/${videoId}` 
                : `/admin/product-videos/products/${productId}/videos`;
            const method = videoId ? 'PUT' : 'POST';
            
            const data = {
                video_type: videoType,
                video_url: videoUrl,
                thumbnail_url: thumbnailUrl || '',
                product_id: productId,
                is_active: 1
            };
            
            console.log('Sending data:', data);
            console.log('URL:', url);
            console.log('Method:', method);

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => {
                console.log('Response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.error) {
                    alert('Error: ' + data.message);
                } else {
                    alert(data.message || 'Video saved successfully!');
                    location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to save video. Check console for details.');
            });
        }
    });

    // Edit video button click handler - using event delegation
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-video-btn')) {
            const btn = e.target.closest('.edit-video-btn');
            const videoId = btn.dataset.videoId;
            console.log('Edit video clicked:', videoId);
            
            // Fetch video data
            fetch(`/admin/product-videos/products/{{ $product->id }}/videos`)
                .then(response => {
                    console.log('Edit response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Edit response data:', data);
                    const videos = data.videos || data.data?.videos || [];
                    const video = videos.find(v => v.id == videoId);
                    
                    if (video) {
                        console.log('Found video:', video);
                        // Populate form with video data
                        document.getElementById('videoId').value = video.id;
                        document.getElementById('videoType').value = video.video_type;
                        
                        // Trigger the toggle to show correct field
                        if (window.toggleVideoFields) {
                            window.toggleVideoFields();
                        }
                        
                        // Populate the appropriate URL field
                        if (video.video_type === 'upload') {
                            document.getElementById('videoUrl').value = video.video_url || '';
                        } else {
                            document.getElementById('videoUrlExternal').value = video.video_url || '';
                        }
                        
                        document.getElementById('thumbnailUrl').value = video.thumbnail_url || '';
                        
                        // Open modal
                        const videoModal = document.getElementById('videoModal');
                        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                            const modal = new bootstrap.Modal(videoModal);
                            modal.show();
                        } else if (typeof $ !== 'undefined' && $.fn.modal) {
                            $(videoModal).modal('show');
                        } else {
                            videoModal.style.display = 'block';
                            videoModal.classList.add('show');
                        }
                    } else {
                        console.error('Video not found with id:', videoId);
                        alert('Video not found!');
                    }
                })
                .catch(error => {
                    console.error('Error fetching video:', error);
                    alert('Failed to load video. Check console.');
                });
        }
        
        // Delete video button click handler - using event delegation
        if (e.target.closest('.delete-video-btn')) {
            const btn = e.target.closest('.delete-video-btn');
            const videoId = btn.dataset.videoId;
            console.log('Delete video clicked:', videoId);
            
            if (confirm('Are you sure you want to delete this video?')) {
                fetch(`/admin/product-videos/videos/${videoId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    }
                })
                .then(response => {
                    console.log('Delete response status:', response.status);
                    return response.json();
                })
                .then(data => {
                    console.log('Delete response:', data);
                    alert('Video deleted successfully!');
                    location.reload();
                })
                .catch(error => {
                    console.error('Error deleting video:', error);
                    alert('Failed to delete video. Check console.');
                });
            }
        }
    });

    // Make videos sortable
    if (typeof $ !== 'undefined' && $.fn.sortable) {
        $('#videos-list').sortable({
            items: '.video-item',
            update: function() {
                const videoIds = $(this).sortable('toArray', {attribute: 'data-video-id'});
                fetch(`/admin/product-videos/products/{{ $product->id }}/videos/reorder`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({videos: videoIds})
                });
            }
        });
    }
}); // End DOMContentLoaded
</script>
