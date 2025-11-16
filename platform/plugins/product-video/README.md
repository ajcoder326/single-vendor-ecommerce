# Product Video Plugin

A Botble CMS plugin that adds video support to e-commerce products. Supports direct file uploads, external URLs, YouTube, and Vimeo videos.

## Features

- Upload videos directly via Botble Media Manager
- Link external videos (YouTube, Vimeo, custom URLs)
- Manage multiple videos per product
- Set featured video for product
- Reorder videos via drag-and-drop
- Responsive video player on frontend
- Video thumbnails gallery
- Complete API endpoints for frontend

## Installation

1. The plugin is already located at `platform/plugins/product-video/`

2. Run migrations:

```bash
php artisan migrate --path=platform/plugins/product-video/database/migrations
```

3. Clear caches:

```bash
php artisan cache:clear
php artisan config:clear
```

## Usage

### Admin

1. Go to **Admin > Ecommerce > Products**
2. Create or edit a product
3. Scroll down to the **Product Videos** section
4. Click **Add Video** to open the modal
5. Select video type (Upload, URL, YouTube, Vimeo)
6. For uploads, click **Browse** to select from media library
7. Set title, description, and other options
8. Save the product

### Frontend

Include the video component in your product detail template:

```blade
@include('product-video::frontend.product-videos', [
    'videos' => $product->videos()->active()->ordered()->get()
])
```

Or fetch via API:

```javascript
// Get all active videos for a product
GET /api/products/{productId}/videos

// Get featured video only
GET /api/products/{productId}/featured-video
```

## Configuration

Video types and their behavior:

- **Upload**: Direct file upload to Botble Media Manager (MP4, WebM, Ogg)
- **URL**: Direct video file URL
- **YouTube**: YouTube video URL or ID
- **Vimeo**: Vimeo video URL or ID

## API Responses

### Get Product Videos

```json
{
  "videos": [
    {
      "id": 1,
      "product_id": 123,
      "title": "Product Demo",
      "description": "A quick demo of the product",
      "video_type": "youtube",
      "video_url": "https://www.youtube.com/watch?v=...",
      "is_featured": true,
      "is_active": true,
      "sort_order": 0,
      "thumbnail_url": "https://img.youtube.com/vi/.../hqdefault.jpg",
      "created_at": "2025-10-19T10:00:00Z"
    }
  ]
}
```

## Database Schema

The `product_videos` table includes:

- `id` - Video ID
- `product_id` - Foreign key to products
- `title` - Video title
- `description` - Video description
- `video_type` - Type: upload, url, youtube, vimeo
- `media_file_id` - Foreign key to media files (for uploads)
- `video_url` - Video URL (for external videos)
- `thumbnail_id` - Custom thumbnail image
- `is_featured` - Mark as featured
- `is_active` - Visibility toggle
- `sort_order` - Display order
- `duration` - Video duration in seconds (optional)
- `video_format` - Video format (mp4, webm, etc.)
- `file_size` - File size in bytes
- `timestamps` - Created/updated timestamps

## Extending

### Custom Video Types

Add custom video type handling by extending the controller or model.

### Hooks

The plugin registers hooks for product detail pages:

- `theme_ecommerce_product_detail_variables` - Adds videos to product template variables
- `botble_ecommerce_product_form_after_detail_information` - Injects admin video form section

## Support

For issues and feature requests, please contact support or create an issue in the repository.

## License

Licensed under the Botble License.

