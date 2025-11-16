# 🚀 Live Server Deployment Guide - Video Autoplay Feature

**Project**: EGOSS E-commerce  
**Feature**: Product Video Autoplay with Sticky Mini-Player  
**Date**: November 16, 2025  
**Status**: ✅ Ready for Live Deployment

---

## 📋 Overview

This guide will help you deploy the video autoplay feature to your live server. The feature includes:
- ✅ Sticky mini-player at bottom-right (320x180px, muted autoplay)
- ✅ Click to expand to full modal with sound
- ✅ Seamless playback position preservation
- ✅ Support for YouTube, Vimeo, and direct video URLs (.mp4, .webm, .ogg)

---

## 🎯 Pre-Deployment Checklist

### On Local Machine (Already Completed ✅)
- [x] Video autoplay feature implemented
- [x] Assets compiled (`npm run production`)
- [x] Tested on localhost successfully
- [x] Product video functionality verified

### Files Modified
```
platform/themes/ninico/views/ecommerce/includes/product-gallery.blade.php
```

---

## 📦 Step 1: Prepare Files for Upload

### Option A: Full Project Upload (Recommended for First Time)

If this is your first deployment, upload the entire project:

```powershell
# Create a zip archive (excluding unnecessary files)
$exclude = @('node_modules', 'vendor', '.git', 'storage/logs', 'storage/framework/cache')
Compress-Archive -Path "c:\xampp\htdocs\egoss\*" -DestinationPath "c:\xampp\htdocs\egoss_live_deploy.zip" -Force
```

### Option B: Upload Only Modified Files (For Updates)

If you already have the site live and just need to update the video feature:

**Files to Upload:**
1. `platform/themes/ninico/views/ecommerce/includes/product-gallery.blade.php`
2. `public/themes/ninico/js/app.js` (if recompiled)
3. `public/themes/ninico/css/app.css` (if recompiled)
4. `public/themes/ninico/mix-manifest.json` (if recompiled)

---

## 🌐 Step 2: Upload to Live Server

### Via FTP/SFTP (FileZilla, WinSCP, etc.)

1. **Connect to your live server**
   - Host: your-domain.com
   - Port: 21 (FTP) or 22 (SFTP)
   - Username: your-ftp-username
   - Password: your-ftp-password

2. **Navigate to your site root directory**
   - Usually: `/public_html/` or `/www/` or `/httpdocs/`

3. **Upload the modified file:**
   ```
   Local:  c:\xampp\htdocs\egoss\platform\themes\ninico\views\ecommerce\includes\product-gallery.blade.php
   Remote: /public_html/platform/themes/ninico/views/ecommerce/includes/product-gallery.blade.php
   ```

### Via cPanel File Manager

1. Login to cPanel
2. Open **File Manager**
3. Navigate to: `public_html/platform/themes/ninico/views/ecommerce/includes/`
4. Upload or replace `product-gallery.blade.php`
5. Set permissions to `644` (rw-r--r--)

### Via SSH/Terminal (Advanced)

```bash
# Connect to your server
ssh your-username@your-domain.com

# Navigate to site root
cd /path/to/your/site

# Upload file using SCP from local machine
# Run this from your local PowerShell:
scp "c:\xampp\htdocs\egoss\platform\themes\ninico\views\ecommerce\includes\product-gallery.blade.php" your-username@your-domain.com:/path/to/site/platform/themes/ninico/views/ecommerce/includes/
```

---

## ⚙️ Step 3: Configure Live Environment

### Update .env File on Live Server

**IMPORTANT**: Update these settings on your live server:

```bash
# Connect to your server and edit .env
cd /path/to/your/site
nano .env  # or use cPanel File Manager editor
```

**Required Changes:**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# If you have SSL (HTTPS)
FORCE_SCHEMA=https
FORCE_ROOT_URL=https://your-domain.com

# Session security (for HTTPS)
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
```

### Database Configuration

Make sure your live database is configured:
```env
DB_HOST=localhost  # or your database host
DB_DATABASE=your_live_database_name
DB_USERNAME=your_live_database_user
DB_PASSWORD=your_live_database_password
```

---

## 🔧 Step 4: Run Post-Deployment Commands

Connect to your server via SSH or use cPanel Terminal:

```bash
# Navigate to your site
cd /path/to/your/site

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set correct permissions
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/logs
```

### If Using Shared Hosting (cPanel)

If you don't have SSH access, create a PHP file in your site root:

**clear-cache.php:**
```php
<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

// Clear caches
Artisan::call('cache:clear');
Artisan::call('config:clear');
Artisan::call('route:clear');
Artisan::call('view:clear');

// Optimize
Artisan::call('config:cache');
Artisan::call('route:cache');

echo "✅ Cache cleared and optimized!\n";
echo "🗑️ DELETE THIS FILE AFTER RUNNING!\n";
```

1. Upload `clear-cache.php` to your site root
2. Visit: `https://your-domain.com/clear-cache.php`
3. **DELETE the file immediately after running**

---

## 🎬 Step 5: Add Product Videos on Live Site

### Via Admin Panel

1. **Login to Admin:**
   ```
   https://your-domain.com/admin
   ```

2. **Navigate to Products:**
   - Products → Products → Edit Product

3. **Add Video URL:**
   - Scroll to "Product Video" section
   - Enter video URL in one of these formats:

   **YouTube:**
   ```
   https://www.youtube.com/watch?v=VIDEO_ID
   https://youtu.be/VIDEO_ID
   ```

   **Vimeo:**
   ```
   https://vimeo.com/VIDEO_ID
   https://player.vimeo.com/video/VIDEO_ID
   ```

   **Direct Video URL:**
   ```
   https://your-domain.com/storage/videos/product-demo.mp4
   https://your-domain.com/storage/videos/showcase.webm
   ```

4. **Save Product**

---

## ✅ Step 6: Test on Live Site

### Manual Testing Steps

1. **Visit a product with video:**
   ```
   https://your-domain.com/products/egoss-ethnic-peshawari-sandals-for-men
   ```

2. **Verify Sticky Player:**
   - Click on video thumbnail in product gallery
   - Sticky mini-player should appear at bottom-right (320x180px)
   - Video should autoplay (muted)
   - Close button (X) should be visible

3. **Test Modal Expansion:**
   - Click on the sticky mini-player
   - Modal should open full-screen
   - Video should continue playing with sound enabled
   - Playback position should be preserved

4. **Test Close Functionality:**
   - Click the X button on modal
   - Modal should close cleanly
   - No errors in browser console

### Browser Console Check

Open browser DevTools (F12) and check:
- No JavaScript errors
- Video element loads correctly
- Autoplay works (may require user interaction on some browsers)

---

## 🐛 Troubleshooting

### Issue: Video Not Autoplaying

**Cause:** Browser autoplay policies require muted videos or user interaction.

**Solution:** The code already handles this correctly:
- Sticky player uses `muted autoplay` attributes
- Modal removes mute on user click (explicit user interaction)

### Issue: Sticky Player Not Showing

**Checks:**
1. Clear browser cache (Ctrl+F5)
2. Verify file upload was successful
3. Check Laravel view cache was cleared
4. Inspect element in DevTools to see if `.sticky-video-player` exists

**Fix:**
```bash
php artisan view:clear
php artisan cache:clear
```

### Issue: Video URL Not Detected

**Checks:**
1. Verify product has video URL in database
2. Check video URL format is correct
3. Look for console errors

**Fix:** Re-save product with correct video URL format

### Issue: CSS Styling Issues

**Checks:**
1. Compiled assets uploaded correctly?
2. Asset URLs correct in production?
3. CDN/cache issues?

**Fix:**
```bash
# Clear CDN cache if using one
# Or add version query string
https://your-domain.com/themes/ninico/css/app.css?v=2
```

### Issue: Permission Denied Errors

**Fix:**
```bash
# Set correct permissions
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache  # Linux
```

---

## 🔒 Security Considerations

### For Production Environment

1. **Disable Debug Mode:**
   ```env
   APP_DEBUG=false
   ```

2. **Enable HTTPS:**
   - Use SSL certificate (Let's Encrypt is free)
   - Force HTTPS in .env:
   ```env
   FORCE_SCHEMA=https
   ```

3. **Secure Sessions:**
   ```env
   SESSION_SECURE_COOKIE=true
   SESSION_HTTP_ONLY=true
   ```

4. **Content Security Policy:**
   - If using CSP headers, allow iframe sources:
   ```
   frame-src 'self' https://www.youtube.com https://player.vimeo.com;
   ```

---

## 📊 Performance Optimization

### For Production

1. **Enable OPcache:**
   - Check in cPanel PHP Settings
   - Or in `php.ini`:
   ```ini
   opcache.enable=1
   opcache.memory_consumption=256
   ```

2. **Optimize Autoloader:**
   ```bash
   composer install --optimize-autoloader --no-dev
   ```

3. **Use Queue Workers:**
   ```bash
   php artisan queue:work --daemon
   ```

4. **CDN for Videos:**
   - Consider hosting videos on CDN (CloudFlare, AWS S3)
   - Reduces server load
   - Faster delivery

---

## 📝 Quick Command Reference

### SSH Commands Cheat Sheet

```bash
# Navigate to site
cd /path/to/your/site

# Clear all caches
php artisan cache:clear && php artisan config:clear && php artisan route:clear && php artisan view:clear

# Optimize for production
php artisan optimize

# Check Laravel version
php artisan --version

# List all routes
php artisan route:list

# Run migrations (if needed)
php artisan migrate

# Check storage permissions
ls -la storage/
```

---

## 🆘 Need Help?

### Common Hosting Providers

**cPanel/Shared Hosting:**
- Use File Manager for file uploads
- Use cPanel Terminal for commands
- Use PHP Selector to set PHP version (8.2+)

**VPS/Dedicated Server:**
- Full SSH access
- Install required extensions
- Configure web server (Apache/Nginx)

**Cloud Hosting (AWS, DigitalOcean, etc.):**
- SSH access available
- May need to configure firewall rules
- Install PHP-FPM and required extensions

---

## ✅ Post-Deployment Verification

### Final Checklist

- [ ] File uploaded successfully
- [ ] Permissions set correctly (644 for files, 755 for directories)
- [ ] Caches cleared
- [ ] Live site loads without errors
- [ ] Product page with video displays correctly
- [ ] Sticky video player appears and autoplays (muted)
- [ ] Click on sticky player opens modal with sound
- [ ] Modal close button works
- [ ] No console errors in browser
- [ ] Tested on multiple browsers (Chrome, Firefox, Safari)
- [ ] Tested on mobile devices

---

## 🎉 Success!

Once all tests pass, your video autoplay feature is live!

**Test URL:** `https://your-domain.com/products/egoss-ethnic-peshawari-sandals-for-men`

---

## 📞 Support Resources

- **Laravel Docs:** https://laravel.com/docs
- **Botble CMS Docs:** https://docs.botble.com
- **Browser DevTools:** F12 to inspect elements and check console

---

**Deployment Date:** ________________  
**Deployed By:** ________________  
**Status:** ⬜ Pending | ⬜ In Progress | ⬜ Completed

