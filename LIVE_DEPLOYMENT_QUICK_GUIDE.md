# 🚀 LIVE DEPLOYMENT - QUICK GUIDE

**Package Created**: `egoss-deploy-20251116_172138.zip` (85 MB)  
**Status**: ✅ Ready to upload

---

## ✅ What's Fixed

1. **✓ CMS_ENABLE_INSTALLER = FALSE**
   - Installation wizard will NOT run
   - Your changes are preserved

2. **✓ License System Removed**
   - No license activation required
   - System works without license

3. **✓ Database Exported**
   - All your current data included
   - Ready to import on live server

4. **✓ Video Feature Included**
   - All changes preserved
   - product-gallery.blade.php updated

---

## 📦 Package Contents

```
egoss-deploy-20251116_172138.zip
├── app/                    (Your application code)
├── bootstrap/              (Laravel bootstrap)
├── config/                 (Configuration files)
├── database/               (Migrations & seeders)
├── platform/               (CMS & plugins - with your changes!)
├── public/                 (Web root)
├── resources/              (Views & assets)
├── routes/                 (Route definitions)
├── storage/                (Empty - will be created)
├── .env.production         (Template - RENAME to .env)
├── database_*.sql          (YOUR DATABASE EXPORT)
└── README.txt              (Instructions)
```

---

## 🎯 LIVE SERVER DEPLOYMENT STEPS

### Step 1: Upload Files
```
Upload ZIP to your web root:
- cPanel: /public_html/
- Other: /www/ or /httpdocs/

Extract the ZIP file
```

### Step 2: Configure .env
```
1. Rename: .env.production → .env
2. Edit these values:

APP_URL=https://yourdomain.com
DB_DATABASE=your_live_database
DB_USERNAME=your_live_username  
DB_PASSWORD=your_live_password
FORCE_ROOT_URL=https://yourdomain.com

3. VERIFY these are set:
✓ CMS_ENABLE_INSTALLER=false   ← CRITICAL!
✓ APP_DEBUG=false
✓ APP_ENV=production
```

### Step 3: Import Database
```
Via phpMyAdmin:
1. Create database (if needed)
2. Import: database_20251116_172138.sql

Via Terminal:
mysql -u username -p database_name < database_20251116_172138.sql
```

### Step 4: Install Dependencies (SSH)
```bash
cd /path/to/your/site

# Install PHP dependencies
composer install --no-dev --optimize-autoloader

# Optional: Build assets
npm install
npm run production
```

### Step 5: Set Permissions
```bash
chmod -R 755 storage bootstrap/cache
chmod -R 775 storage/logs
chown -R www-data:www-data storage bootstrap/cache
```

### Step 6: Run Laravel Commands
```bash
php artisan storage:link
php artisan cache:clear
php artisan config:cache
php artisan view:cache
php artisan route:cache
php artisan optimize
```

### Step 7: Configure Web Server
```
Point domain to: /public directory

Apache:
DocumentRoot /path/to/site/public

Nginx:
root /path/to/site/public;
```

### Step 8: Test
```
✓ Visit: https://yourdomain.com
✓ Admin: https://yourdomain.com/admin
✓ Login: admin / 12345678
✓ Test video feature
```

---

## 🆘 SHARED HOSTING (No SSH)

If you can't run terminal commands:

1. **Upload files via cPanel File Manager**
2. **Edit .env via File Manager editor**
3. **Import database via phpMyAdmin**
4. **For composer**: Use cPanel Terminal if available, OR:
   - Upload `composer.phar` to site root
   - Create PHP file `install.php`:
   ```php
   <?php
   exec('php composer.phar install --no-dev');
   echo "Done! Delete this file.";
   ?>
   ```
   - Visit: yourdomain.com/install.php
   - DELETE install.php after

5. **Clear caches** - Create `clear.php`:
   ```php
   <?php
   require __DIR__.'/vendor/autoload.php';
   $app = require_once __DIR__.'/bootstrap/app.php';
   Artisan::call('cache:clear');
   Artisan::call('view:clear');
   Artisan::call('config:cache');
   echo "Caches cleared! DELETE THIS FILE!";
   ?>
   ```
   - Visit: yourdomain.com/clear.php
   - DELETE clear.php after

---

## ❌ Troubleshooting

### Installation Wizard Appears?
```
→ Check .env: CMS_ENABLE_INSTALLER=false
→ Clear cache: php artisan cache:clear
→ Delete: storage/framework/cache/data/*
```

### 500 Error?
```
→ Check storage permissions: chmod -R 755 storage
→ Check .env has correct APP_KEY
→ Check logs: storage/logs/laravel.log
```

### Database Error?
```
→ Verify credentials in .env
→ Check DB_HOST (localhost vs 127.0.0.1)
→ Ensure database exists
```

### Videos Not Showing?
```
→ Clear view cache: php artisan view:clear
→ Hard refresh browser: Ctrl+F5
→ Check browser console (F12)
```

---

## 🔐 Admin Credentials

```
URL: https://yourdomain.com/admin
Username: admin
Password: 12345678
```

**⚠️ CHANGE PASSWORD after first login!**

---

## ✅ Post-Deployment Checklist

- [ ] Site loads without errors
- [ ] NO installation wizard appears
- [ ] Admin panel accessible
- [ ] Can login successfully
- [ ] Products display correctly
- [ ] Video autoplay works
- [ ] Images loading properly
- [ ] Changed admin password
- [ ] SSL certificate active
- [ ] Set up backups

---

## 📞 Files Reference

**Main Package**: `C:\xampp\htdocs\egoss\egoss-deploy-20251116_172138.zip`  
**Database Export**: `C:\xampp\htdocs\egoss\database_export_20251116_171855.sql`  
**Deployment Scripts**: 
- `deploy-simple.ps1` (used to create package)
- `deploy-to-live.ps1` (video feature only)

---

## 🎉 Success Indicators

When everything works:
- ✅ Homepage loads
- ✅ No "Installation Wizard" screen
- ✅ Admin panel shows dashboard
- ✅ Product pages display
- ✅ Video thumbnails show play button
- ✅ Clicking video opens sticky player (bottom-right)
- ✅ Clicking sticky player opens modal with sound

---

**Created**: November 16, 2025  
**Laravel**: 12.28.1  
**PHP**: 8.2.12  
**Database**: MySQL

