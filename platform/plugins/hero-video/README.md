# Hero Video Background Plugin

A powerful Botble CMS plugin to create stunning hero video backgrounds with text overlays and call-to-action buttons.

## Features

✅ **Multiple Video Sources**
- Upload your own video files (MP4, WebM, etc.)
- Embed YouTube videos
- Embed Vimeo videos

✅ **Customizable Overlay**
- Add title, subtitle, and description
- Customizable text colors
- Adjustable overlay opacity
- Call-to-action button with custom text and URL

✅ **Multiple Video Slides**
- Create multiple hero videos
- Automatic slideshow with navigation dots
- Custom ordering

✅ **Shortcode Support**
- Place hero videos anywhere using shortcodes
- Fully responsive design
- Mobile-friendly

## Installation

1. The plugin is already installed and activated! ✅
2. The database table `hero_videos` has been created
3. Go to **Admin Panel → Hero Videos** to start creating

## How to Use

### Step 1: Create a Hero Video

1. Navigate to **Hero Videos** in the admin menu
2. Click **Create New**
3. Fill in the form:
   - **Name**: Internal name for your reference
   - **Video Type**: Choose Upload, YouTube, or Vimeo
   - **Video Source**: Upload a video or paste YouTube/Vimeo URL
   - **Thumbnail Image**: Optional poster image (shown while loading)
   - **Overlay Opacity**: 0-100% (0 = transparent, 100 = black)
   - **Text Color**: Choose text color for overlay content
   - **Title**: Main heading text
   - **Subtitle**: Small text above title
   - **Description**: Paragraph below title
   - **Button Text & URL**: Call-to-action button
   - **Status**: Published or Draft
   - **Order**: Display order (for multiple videos)

### Step 2: Display Hero Video

Use this shortcode in any page, post, or widget:

```
[hero-video height="100vh" autoplay="true"][/hero-video]
```

**Shortcode Parameters:**
- `height`: Video section height (default: 100vh)
  - Examples: `500px`, `80vh`, `100%`, `600px`
- `autoplay`: Auto-play video (default: true)
  - Options: `true`, `false`

### Step 3: Examples

**Full Screen Hero:**
```
[hero-video height="100vh" autoplay="true"][/hero-video]
```

**Half Screen Hero:**
```
[hero-video height="50vh" autoplay="true"][/hero-video]
```

**Fixed Height:**
```
[hero-video height="600px" autoplay="false"][/hero-video]
```

## Video Types

### 1. Upload Video
- Upload MP4, WebM, or OGG video files
- Best for custom videos
- Use compressed videos for faster loading

### 2. YouTube
- Paste full YouTube URL: `https://www.youtube.com/watch?v=VIDEO_ID`
- Or short URL: `https://youtu.be/VIDEO_ID`
- Videos will auto-play muted and loop

### 3. Vimeo
- Paste full Vimeo URL: `https://vimeo.com/VIDEO_ID`
- Videos will auto-play muted and loop
- Background mode enabled automatically

## Best Practices

### Video Optimization
1. **Keep videos short** (30-60 seconds for loops)
2. **Compress videos** before uploading
   - Recommended: 1920x1080 (Full HD)
   - Format: MP4 (H.264 codec)
   - Bitrate: 2-5 Mbps
3. **Use thumbnail images** for faster perceived loading

### Content Overlay
1. **Keep text short** and impactful
2. **Use high contrast colors** for readability
3. **Test on mobile devices** - text should remain readable
4. **Adjust overlay opacity** to make text stand out

### Multiple Videos
1. **Order videos** using the Order field
2. **Videos auto-rotate** every 7 seconds
3. **Users can manually navigate** using dots

## Responsive Design

The plugin is fully responsive and includes:
- **Desktop**: Full-size text and buttons
- **Mobile**: Smaller fonts and adjusted spacing
- **Tablet**: Optimized for medium screens

## Browser Compatibility

✅ Chrome, Firefox, Safari, Edge (latest versions)
✅ Mobile browsers (iOS Safari, Chrome Mobile)
✅ Autoplay works (videos are muted by default)

## Troubleshooting

### Video not playing?
- Check that video URL is correct
- For uploaded videos, ensure file path is accessible
- Some browsers block autoplay with sound (solution: videos auto-mute)

### Text not visible?
- Increase overlay opacity
- Change text color to high contrast
- Check video brightness

### YouTube/Vimeo not working?
- Ensure URL format is correct
- Check that video is public (not private)
- Some videos have embed restrictions

## Support

For issues or questions:
1. Check the examples in Hero Videos admin page
2. Test with different video types
3. Clear browser cache if changes don't appear

## Examples

### Example 1: E-commerce Hero
```
Title: "Summer Collection 2025"
Subtitle: "Exclusive Launch"
Description: "New Modern Stylist Fashionable Women's Wear"
Button: "Shop Now" → /shop
```

### Example 2: Product Showcase
```
Title: "Introducing Our Latest Innovation"
Subtitle: "Product Launch"
Description: "Experience the future of technology"
Button: "Learn More" → /products/new
```

### Example 3: Service Promotion
```
Title: "Transform Your Business"
Subtitle: "Professional Services"
Description: "Expert solutions for modern challenges"
Button: "Get Started" → /contact
```

## Technical Details

- **Database Table**: `hero_videos`
- **Model**: `Botble\HeroVideo\Models\HeroVideo`
- **Namespace**: `Botble\HeroVideo`
- **Routes**: `/admin/hero-videos/*`
- **Shortcode**: `[hero-video]`

## Version

**Version**: 1.0.0  
**Compatible with**: Botble CMS 7.x+  
**Created**: October 2025

---

**Enjoy creating stunning hero video backgrounds!** 🎥✨
