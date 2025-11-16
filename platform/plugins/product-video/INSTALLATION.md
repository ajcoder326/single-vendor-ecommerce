# Product Video Plugin - Installation Guide

## 📋 Overview

This plugin adds video support to your Botble CMS eCommerce products. After installation, you can add YouTube, Vimeo, and direct video URLs to any product.

## ✅ What's Included

The plugin automatically handles:
- ✅ Database table creation
- ✅ Admin interface for managing videos
- ✅ Video thumbnail generation
- ✅ Modal popup player
- ✅ Responsive design
- ✅ All necessary routes and controllers
- ✅ **NEW: Automatic theme integration (no manual code changes needed!)**

## 🚀 Installation Steps

### Step 1: Activate the Plugin

1. Go to **Admin Panel → Plugins**
2. Find **Product Video** in the list
3. Click **Activate**

### Step 2: Run Database Migration (if not auto-migrated)

```bash
php artisan migrate
```

### Step 3: Clear Caches

```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Step 4: Automatic Theme Integration ⭐ NEW!

**Now you can integrate the plugin automatically with just ONE CLICK!**

1. Go to **Admin Panel → Product Videos → Theme Integration**
2. Review the status of your themes
3. Click **"Auto-Inject to All Themes"** button
4. Done! The plugin will automatically add the required code to all your themes

**Benefits:**
- ✅ Automatic code injection
- ✅ Creates backups before making changes
- ✅ Works with all themes at once
- ✅ Can be reversed with one click
- ✅ No manual file editing needed

#### Alternative: Manual Integration (Optional)

If you prefer to manually integrate, you can add this line to your theme:

**Location:** `platform/themes/YOUR_THEME/views/ecommerce/includes/product-gallery.blade.php`

**Add at the very top:**

```php
@include('plugins/product-video::frontend.product-videos')
```

### Step 5: Verify Installation

```bash
php artisan view:clear
```

Visit any product page to verify videos are working!

## ✨ That's It!

The plugin is now fully integrated. No other code changes needed!

## 📝 How to Use

### Adding Videos to Products

1. Go to **Admin → Products → Edit any Product**
2. Scroll down to **Product Videos** section
3. Click **Add New Video**
4. Enter the video URL (YouTube/Vimeo/Direct URL)
5. (Optional) Add custom thumbnail URL
6. Click **Save Video**
7. Save the product

### Frontend Display

Videos will automatically appear as thumbnails next to product images. When customers click a video thumbnail:
- ✅ Modal popup opens
- ✅ Video auto-plays
- ✅ Close with X button, Escape key, or click outside

### Supported Video URLs

**YouTube:**
- `https://www.youtube.com/watch?v=VIDEO_ID`
- `https://youtu.be/VIDEO_ID`

**Vimeo:**
- `https://vimeo.com/VIDEO_ID`

**Direct URLs:**
- Any direct MP4 video URL

## 🔧 Troubleshooting

### Videos Not Showing on Frontend?

**Solution 1:** Clear cache and refresh
```bash
php artisan view:clear
```
Then press `Ctrl+F5` in your browser (hard refresh)

**Solution 2:** Check if you added the include line
Open `platform/themes/YOUR_THEME/views/ecommerce/includes/product-gallery.blade.php` and verify the `@include` statement is at the top.

**Solution 3:** Check if videos are active
Edit the product in admin and make sure videos are saved and active.

### Admin Section Not Appearing?

**Solution 1:** Clear all caches
```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

**Solution 2:** Check plugin is activated
Go to **Admin → Plugins** and ensure Product Video shows as "Activated"

**Solution 3:** Make sure you're editing an existing product
Videos can only be added to products that have been saved (have an ID).

### Videos Not Playing?

**Check video URL:**
- YouTube: Make sure video is public (not private/unlisted)
- Vimeo: Check privacy settings
- Direct URLs: Ensure URL is accessible

**Check browser console:**
- Press F12
- Click Console tab
- Look for JavaScript errors

## 📞 Support

If you encounter issues:

1. Check this troubleshooting guide first
2. Clear all caches (view, config, route)
3. Hard refresh your browser (Ctrl+F5)
4. Check browser console for errors (F12)

## 🎯 Quick Test

To verify installation:

1. Edit any product
2. Add a YouTube video: `https://www.youtube.com/watch?v=ScMzIvxBSi4`
3. Save product
4. Visit product page on frontend
5. You should see video thumbnail in gallery
6. Click it - video should play in popup

## ✅ Installation Checklist

- [ ] Plugin activated in Admin Panel
- [ ] Database migrated
- [ ] Caches cleared
- [ ] One line added to product-gallery.blade.php
- [ ] View cache cleared
- [ ] Test video added to a product
- [ ] Frontend shows video thumbnail
- [ ] Video plays in modal popup

## 📄 What You DON'T Need to Do

❌ Don't create database tables manually (migration does it)
❌ Don't modify routes (plugin registers them)
❌ Don't add CSS/JS files (included automatically)
❌ Don't modify controllers (everything is in plugin)
❌ Don't copy files to theme (one include line is enough)

## 🎉 Enjoy!

Your Product Video plugin is now ready to use. Add amazing video content to your products!
