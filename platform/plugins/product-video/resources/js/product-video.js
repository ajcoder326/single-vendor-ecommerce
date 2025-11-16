/**
 * Product Video Plugin - Main JavaScript
 * Handles video interactions, player controls, and media management
 */

(function() {
    'use strict';

    // Video Manager Module
    const ProductVideoManager = {
        init() {
            this.cacheElements();
            this.bindEvents();
            this.initSortable();
        },

        cacheElements() {
            this.videoContainer = document.getElementById('primaryVideoContainer');
            this.thumbnailList = document.querySelector('.video-thumbnail-list');
            this.videoForm = document.getElementById('videoForm');
            this.videoModal = document.getElementById('videoModal');
            this.deleteButtons = document.querySelectorAll('.delete-video-btn');
            this.editButtons = document.querySelectorAll('.edit-video-btn');
            this.addVideoBtn = document.getElementById('add-video-btn');
        },

        bindEvents() {
            // Add video button
            if (this.addVideoBtn) {
                this.addVideoBtn.addEventListener('click', () => this.openVideoModal());
            }

            // Video form submission
            if (this.videoForm) {
                this.videoForm.addEventListener('submit', (e) => this.handleFormSubmit(e));
            }

            // Edit buttons
            this.editButtons.forEach(btn => {
                btn.addEventListener('click', (e) => this.editVideo(e));
            });

            // Delete buttons
            this.deleteButtons.forEach(btn => {
                btn.addEventListener('click', (e) => this.deleteVideo(e));
            });

            // Thumbnail clicks
            const thumbnailItems = document.querySelectorAll('.video-thumbnail-item');
            thumbnailItems.forEach(item => {
                item.addEventListener('click', () => this.selectThumbnail(item));
            });

            // Video type change
            const videoTypeSelect = document.getElementById('videoType');
            if (videoTypeSelect) {
                videoTypeSelect.addEventListener('change', () => this.toggleVideoFields());
            }
        },

        initSortable() {
            const videosList = document.getElementById('videos-list');
            if (videosList && typeof Sortable !== 'undefined') {
                new Sortable(videosList, {
                    group: 'videos',
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    onEnd: () => this.saveVideoOrder(),
                });
            }
        },

        openVideoModal(videoId = null) {
            this.resetForm();
            if (this.videoModal) {
                const modal = new (window.bootstrap?.Modal || window.$.fn.modal)(this.videoModal);
                if (modal.show) modal.show();
            }
        },

        toggleVideoFields() {
            const videoType = document.getElementById('videoType')?.value;
            const mediaFileField = document.getElementById('mediaFileField');
            const videoUrlField = document.getElementById('videoUrlField');

            if (mediaFileField) mediaFileField.style.display = 'none';
            if (videoUrlField) videoUrlField.style.display = 'none';

            if (videoType === 'upload' && mediaFileField) {
                mediaFileField.style.display = 'block';
            } else if (['url', 'youtube', 'vimeo'].includes(videoType) && videoUrlField) {
                videoUrlField.style.display = 'block';
            }
        },

        selectThumbnail(element) {
            document.querySelectorAll('.video-thumbnail-item').forEach(el => {
                el.classList.remove('active');
            });
            element.classList.add('active');
            this.loadVideoFromThumbnail(element);
        },

        loadVideoFromThumbnail(element) {
            const videoId = element.dataset.videoId;
            if (!videoId || !this.videoContainer) return;

            fetch(`/api/videos/${videoId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.video) {
                        this.updateVideoPlayer(data.video);
                    }
                })
                .catch(error => console.error('Error loading video:', error));
        },

        updateVideoPlayer(video) {
            if (!this.videoContainer) return;

            let videoHtml = '';

            if (video.is_embeddable || ['youtube', 'vimeo'].includes(video.video_type)) {
                videoHtml = `
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="${video.video_source || this.getEmbedUrl(video)}" 
                            title="${video.title || 'Video'}" 
                            allowfullscreen 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            loading="lazy">
                        </iframe>
                    </div>
                `;
            } else if (video.video_type === 'upload') {
                videoHtml = `
                    <video controls style="width: 100%; height: auto;" poster="${video.thumbnail_url || ''}">
                        <source src="${video.video_source}" type="video/mp4">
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

            this.videoContainer.innerHTML = `<div class="primary-video">${videoHtml}${videoInfo}</div>`;
        },

        getEmbedUrl(video) {
            if (video.video_type === 'youtube' && video.external_id) {
                return `https://www.youtube.com/embed/${video.external_id}?rel=0`;
            }
            if (video.video_type === 'vimeo' && video.external_id) {
                return `https://player.vimeo.com/video/${video.external_id}`;
            }
            return video.video_url;
        },

        editVideo(event) {
            const btn = event.target.closest('.edit-video-btn');
            const videoId = btn?.dataset.videoId;
            if (!videoId) return;

            fetch(`/api/videos/${videoId}`)
                .then(response => response.json())
                .then(data => {
                    this.populateForm(data.video);
                    this.openVideoModal(videoId);
                })
                .catch(error => console.error('Error loading video:', error));
        },

        populateForm(video) {
            if (!this.videoForm) return;

            document.getElementById('videoId').value = video.id;
            document.getElementById('videoTitle').value = video.title || '';
            document.getElementById('videoDescription').value = video.description || '';
            document.getElementById('videoType').value = video.video_type;
            document.getElementById('videoUrl').value = video.video_url || '';
            document.getElementById('mediaFileId').value = video.media_file_id || '';
            document.getElementById('isFeatured').checked = video.is_featured;
            document.getElementById('isActive').checked = video.is_active;
            document.getElementById('sortOrder').value = video.sort_order || 0;

            this.toggleVideoFields();
        },

        handleFormSubmit(e) {
            e.preventDefault();

            const videoId = document.getElementById('videoId').value;
            const productId = document.querySelector('input[name="product_id"]').value;
            const url = videoId 
                ? `/admin/product-videos/videos/${videoId}` 
                : `/admin/product-videos/products/${productId}/videos`;
            const method = videoId ? 'PUT' : 'POST';

            const formData = new FormData(this.videoForm);
            const data = Object.fromEntries(formData);

            fetch(url, {
                method,
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrfToken(),
                },
                body: JSON.stringify(data),
            })
            .then(response => response.json())
            .then(result => {
                if (result.message) {
                    this.showNotification(result.message, 'success');
                    setTimeout(() => location.reload(), 1000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.showNotification('An error occurred', 'error');
            });
        },

        deleteVideo(event) {
            const btn = event.target.closest('.delete-video-btn');
            const videoId = btn?.dataset.videoId;
            if (!videoId) return;

            if (!confirm('Are you sure you want to delete this video?')) return;

            fetch(`/admin/product-videos/videos/${videoId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': this.getCsrfToken(),
                },
            })
            .then(response => response.json())
            .then(() => {
                this.showNotification('Video deleted successfully', 'success');
                setTimeout(() => location.reload(), 1000);
            })
            .catch(error => {
                console.error('Error:', error);
                this.showNotification('Error deleting video', 'error');
            });
        },

        saveVideoOrder() {
            const videoItems = document.querySelectorAll('[data-video-id]');
            const videoIds = Array.from(videoItems).map(el => el.dataset.videoId);
            const productId = document.querySelector('input[name="product_id"]').value;

            if (!videoIds.length || !productId) return;

            fetch(`/admin/product-videos/products/${productId}/videos/reorder`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': this.getCsrfToken(),
                },
                body: JSON.stringify({ videos: videoIds }),
            })
            .catch(error => console.error('Error reordering videos:', error));
        },

        resetForm() {
            if (this.videoForm) {
                this.videoForm.reset();
                document.getElementById('videoId').value = '';
            }
        },

        getCsrfToken() {
            return document.querySelector('meta[name="csrf-token"]')?.content || '';
        },

        showNotification(message, type = 'info') {
            const alertClass = `alert-${type === 'success' ? 'success' : 'danger'}`;
            const alert = document.createElement('div');
            alert.className = `alert ${alertClass} alert-dismissible fade show`;
            alert.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            `;
            document.body.insertBefore(alert, document.body.firstChild);

            setTimeout(() => alert.remove(), 5000);
        },
    };

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', () => ProductVideoManager.init());
    } else {
        ProductVideoManager.init();
    }

    // Export for global use
    window.ProductVideoManager = ProductVideoManager;
})();
