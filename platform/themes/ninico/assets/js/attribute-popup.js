/**
 * Product Attribute Popup Image Handler
 * Displays popup modal with image when clicking attributes with popup images
 */

(function($) {
    'use strict';

    // Create popup modal HTML if it doesn't exist
    function createPopupModal() {
        if ($('#attribute-popup-modal').length) {
            return;
        }

        const modalHtml = `
            <div id="attribute-popup-modal" class="attribute-popup-modal" style="display: none;">
                <div class="attribute-popup-overlay"></div>
                <div class="attribute-popup-content">
                    <button class="attribute-popup-close" aria-label="Close">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="attribute-popup-image-wrapper">
                        <img src="" alt="Attribute Image" class="attribute-popup-image">
                    </div>
                </div>
            </div>
        `;

        $('body').append(modalHtml);
    }

    // Show popup with image
    function showPopup(imageUrl) {
        const $modal = $('#attribute-popup-modal');
        const $image = $modal.find('.attribute-popup-image');

        // Set image source
        $image.attr('src', imageUrl);

        // Show modal with fade in
        $modal.fadeIn(300);

        // Prevent body scroll
        $('body').css('overflow', 'hidden');
    }

    // Hide popup
    function hidePopup() {
        const $modal = $('#attribute-popup-modal');

        // Fade out modal
        $modal.fadeOut(300);

        // Restore body scroll
        $('body').css('overflow', '');
    }

    // Initialize popup functionality
    function initAttributePopup() {
        createPopupModal();

        // Click on attribute with popup image
        $(document).on('click', '.has-popup-image .attribute-popup-icon', function(e) {
            e.preventDefault();
            e.stopPropagation();

            const $parent = $(this).closest('.has-popup-image');
            const imageUrl = $parent.attr('data-popup-image');

            if (imageUrl) {
                showPopup(imageUrl);
            }
        });

        // Close popup on close button click
        $(document).on('click', '.attribute-popup-close', function(e) {
            e.preventDefault();
            hidePopup();
        });

        // Close popup on overlay click
        $(document).on('click', '.attribute-popup-overlay', function() {
            hidePopup();
        });

        // Close popup on ESC key
        $(document).keyup(function(e) {
            if (e.key === 'Escape' || e.keyCode === 27) {
                hidePopup();
            }
        });
    }

    // Initialize on document ready
    $(document).ready(function() {
        initAttributePopup();
    });

})(jQuery);
