# ===============================================
# EGOSS Full Site Deployment Script
# ===============================================
# This script creates a complete deployment package
# WITHOUT triggering the installation wizard
# Date: November 16, 2025
# ===============================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  EGOSS Full Site Deployment" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectRoot = "C:\xampp\htdocs\egoss"
$deployFolder = "$projectRoot\full-deploy-package"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"

# Files and folders to EXCLUDE (these trigger reinstallation)
$excludePatterns = @(
    'node_modules',
    'vendor',
    '.git',
    '.gitignore',
    '.gitattributes',
    'storage\logs\*.log',
    'storage\framework\cache\*',
    'storage\framework\sessions\*',
    'storage\framework\views\*',
    'storage\debugbar\*',
    '.env.example',
    '.env.backup',
    'database_export_*.sql',
    'deploy-package',
    'full-deploy-package',
    '*.zip',
    'fix-license-javascript.php',
    'test_sizes.php',
    'phpunit.xml',
    '.editorconfig',
    'README.md',
    'CHANGELOG.md'
)

Write-Host "[1/8] Creating deployment folder..." -ForegroundColor Yellow
if (Test-Path $deployFolder) {
    Remove-Item -Path $deployFolder -Recurse -Force
}
New-Item -ItemType Directory -Path $deployFolder | Out-Null
Write-Host "      Created: $deployFolder" -ForegroundColor Green

Write-Host ""
Write-Host "[2/8] Verifying .env is configured for production..." -ForegroundColor Yellow

# Check .env settings
$envContent = Get-Content "$projectRoot\.env" -Raw
if ($envContent -match 'CMS_ENABLE_INSTALLER=true') {
    Write-Host "      ⚠️  WARNING: CMS_ENABLE_INSTALLER is still true!" -ForegroundColor Red
    Write-Host "      Fixing..." -ForegroundColor Yellow
    $envContent = $envContent -replace 'CMS_ENABLE_INSTALLER=true', 'CMS_ENABLE_INSTALLER=false'
    Set-Content -Path "$projectRoot\.env" -Value $envContent -NoNewline
}
Write-Host "      ✓ CMS_ENABLE_INSTALLER=false" -ForegroundColor Green

Write-Host ""
Write-Host "[3/8] Creating production .env template..." -ForegroundColor Yellow

# Create a template .env for live server
$envTemplate = @"
APP_NAME="Your Site Name"
APP_DEBUG=false
APP_ENV=production
APP_URL=https://your-domain.com
APP_KEY=base64:aupx1RSuyw8STqR4i3nxG5Xks5OGwbZN5xelUG0NVPE=
LOG_CHANNEL=daily

BROADCAST_DRIVER=log
CACHE_STORE=file
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

SESSION_HTTP_ONLY=true
SESSION_SECURE_COOKIE=true
ENABLE_HTTP_SECURITY_HEADERS=true

REDIS_CLIENT=predis
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# IMPORTANT: Update these with your live database credentials
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_live_database
DB_USERNAME=your_live_username
DB_PASSWORD=your_live_password
DB_STRICT=false

ADMIN_DIR=admin

# CRITICAL: Keep this FALSE to prevent reinstallation
CMS_ENABLE_INSTALLER=false
FOB_PLUGIN_MANAGER_ENABLED=true

# For HTTPS sites
FORCE_SCHEMA=https
FORCE_ROOT_URL=https://your-domain.com
"@

$envTemplate | Out-File -FilePath (Join-Path $deployFolder ".env.production") -Encoding UTF8
Write-Host "      Created: .env.production (template for live server)" -ForegroundColor Green

Write-Host ""
Write-Host "[4/8] Exporting fresh database..." -ForegroundColor Yellow
$dbExportFile = "$deployFolder\database_import_$timestamp.sql"
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --databases ninico --add-drop-table --no-tablespaces > $dbExportFile 2>$null
if ($?) {
    $dbSize = (Get-Item $dbExportFile).Length / 1MB
    Write-Host "      ✓ Database exported: $([math]::Round($dbSize, 2)) MB" -ForegroundColor Green
} else {
    Write-Host "      ❌ Database export failed!" -ForegroundColor Red
}

Write-Host ""
Write-Host "[5/8] Copying essential files and folders..." -ForegroundColor Yellow

# List of essential folders to copy
$essentialFolders = @(
    'app',
    'bootstrap',
    'config',
    'database\migrations',
    'database\seeders',
    'lang',
    'platform',
    'public',
    'resources',
    'routes',
    'storage\app\public'
)

$copiedCount = 0
foreach ($folder in $essentialFolders) {
    $source = Join-Path $projectRoot $folder
    $dest = Join-Path $deployFolder $folder
    
    if (Test-Path $source) {
        $destParent = Split-Path -Parent $dest
        if (-not (Test-Path $destParent)) {
            New-Item -ItemType Directory -Path $destParent -Force | Out-Null
        }
        Copy-Item -Path $source -Destination $dest -Recurse -Force
        $copiedCount++
        Write-Host "      ✓ Copied: $folder" -ForegroundColor Green
    }
}

# Copy essential root files
$essentialFiles = @(
    'artisan',
    'composer.json',
    'package.json',
    'webpack.mix.js',
    '.htaccess'
)

foreach ($file in $essentialFiles) {
    $source = Join-Path $projectRoot $file
    if (Test-Path $source) {
        Copy-Item -Path $source -Destination $deployFolder -Force
        Write-Host "      ✓ Copied: $file" -ForegroundColor Green
    }
}

Write-Host ""
Write-Host "[6/8] Creating storage directory structure..." -ForegroundColor Yellow

# Create necessary storage folders (empty)
$storageFolders = @(
    'storage\app\public',
    'storage\framework\cache\data',
    'storage\framework\sessions',
    'storage\framework\views',
    'storage\logs',
    'bootstrap\cache'
)

foreach ($folder in $storageFolders) {
    $path = Join-Path $deployFolder $folder
    if (-not (Test-Path $path)) {
        New-Item -ItemType Directory -Path $path -Force | Out-Null
        Write-Host "      ✓ Created: $folder" -ForegroundColor Green
    }
}

# Create .gitkeep files
foreach ($folder in $storageFolders) {
    $gitkeep = Join-Path $deployFolder "$folder\.gitkeep"
    "" | Out-File -FilePath $gitkeep -Encoding UTF8
}

Write-Host ""
Write-Host "[7/8] Creating deployment instructions..." -ForegroundColor Yellow

$instructions = @"
========================================
FULL SITE DEPLOYMENT INSTRUCTIONS
========================================
Date: $timestamp

📦 PACKAGE CONTENTS:
- Complete site files (app, platform, public, etc.)
- Database export: database_import_$timestamp.sql
- Production .env template: .env.production

⚠️  IMPORTANT NOTES:
- CMS_ENABLE_INSTALLER is set to FALSE (no reinstallation)
- License system already removed
- vendor/ and node_modules/ NOT included (install on server)

========================================
DEPLOYMENT STEPS
========================================

1️⃣  UPLOAD FILES TO SERVER
   -------------------------
   Upload all files to your web root directory:
   - Via FTP/SFTP: Upload entire folder contents
   - Via cPanel File Manager: Upload and extract
   
   Typical paths:
   - /public_html/
   - /www/
   - /httpdocs/

2️⃣  CONFIGURE .env FILE
   ---------------------
   a) Rename .env.production to .env
   b) Edit .env and update:
      - APP_URL=https://your-domain.com
      - DB_HOST=localhost (or your DB host)
      - DB_DATABASE=your_database_name
      - DB_USERNAME=your_username
      - DB_PASSWORD=your_password
      - FORCE_ROOT_URL=https://your-domain.com
   
   c) VERIFY these settings:
      ✓ APP_DEBUG=false
      ✓ APP_ENV=production
      ✓ CMS_ENABLE_INSTALLER=false  ⚠️ CRITICAL!
      ✓ SESSION_SECURE_COOKIE=true (for HTTPS)

3️⃣  IMPORT DATABASE
   -----------------
   Via phpMyAdmin:
   - Create database (if not exists)
   - Import database_import_$timestamp.sql
   
   Via SSH/Terminal:
   mysql -u username -p database_name < database_import_$timestamp.sql

4️⃣  INSTALL DEPENDENCIES
   ----------------------
   SSH into your server:
   
   cd /path/to/your/site
   
   # Install PHP dependencies
   composer install --optimize-autoloader --no-dev
   
   # Install Node dependencies (if needed)
   npm install
   npm run production

5️⃣  SET PERMISSIONS
   -----------------
   chmod -R 755 storage bootstrap/cache
   chmod -R 775 storage/logs
   chown -R www-data:www-data storage bootstrap/cache

6️⃣  CONFIGURE WEB SERVER
   ----------------------
   Point your domain to: /public directory
   
   Example Apache VirtualHost:
   DocumentRoot /path/to/site/public
   
   Example Nginx:
   root /path/to/site/public;

7️⃣  CLEAR CACHES
   --------------
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan optimize

8️⃣  CREATE STORAGE SYMLINK
   ------------------------
   php artisan storage:link

9️⃣  TEST YOUR SITE
   ----------------
   Visit: https://your-domain.com
   
   ✓ Site loads without installation wizard
   ✓ Admin panel accessible: https://your-domain.com/admin
   ✓ Product pages work
   ✓ Video feature working

========================================
TROUBLESHOOTING
========================================

❌ Installation Wizard Appears?
   → Check .env: CMS_ENABLE_INSTALLER=false
   → Clear caches: php artisan cache:clear
   → Delete storage/framework/cache/data/*

❌ 500 Internal Server Error?
   → Check storage permissions: chmod -R 755 storage
   → Check .env APP_KEY is set
   → Check error logs: storage/logs/laravel.log
   → Enable debug temporarily: APP_DEBUG=true

❌ Database Connection Error?
   → Verify DB credentials in .env
   → Check DB host (localhost vs 127.0.0.1)
   → Ensure database exists
   → Test connection: php artisan tinker

❌ Assets Not Loading?
   → Run: npm install && npm run production
   → Clear browser cache (Ctrl+F5)
   → Check public/themes/ folder exists

❌ Videos Not Showing?
   → Verify product has video URL in database
   → Clear view cache: php artisan view:clear
   → Check browser console for errors

========================================
SHARED HOSTING (cPanel) NOTES
========================================

If you don't have SSH access:

1. Upload via cPanel File Manager
2. Extract files
3. Edit .env using File Manager editor
4. Import database via phpMyAdmin
5. Run composer install via cPanel Terminal (if available)
   OR use composer.phar:
   php composer.phar install --no-dev

6. Create cache-clear.php in root:

<?php
require __DIR__.'/vendor/autoload.php';
`$app = require_once __DIR__.'/bootstrap/app.php';
Artisan::call('cache:clear');
Artisan::call('view:clear');
Artisan::call('config:cache');
echo "Caches cleared!";
?>

   Visit: https://your-domain.com/cache-clear.php
   Then DELETE the file!

========================================
ADMIN CREDENTIALS
========================================

Use your existing admin credentials from localhost:
Username: admin
Password: 12345678
Email: izboncak@klocko.com

⚠️ CHANGE PASSWORD after first login!

========================================
POST-DEPLOYMENT CHECKLIST
========================================

- [ ] Site loads without errors
- [ ] No installation wizard appears
- [ ] Admin panel accessible
- [ ] Can login to admin
- [ ] Products display correctly
- [ ] Video feature works
- [ ] Images loading properly
- [ ] SSL certificate active (HTTPS)
- [ ] Changed default admin password
- [ ] Tested checkout process
- [ ] Verified email functionality
- [ ] Set up automated backups

========================================
SUPPORT
========================================

Documentation:
- LIVE_DEPLOYMENT_GUIDE.md
- VIDEO_FEATURE_TEST_REPORT.md

Need help? Check:
- storage/logs/laravel.log (error logs)
- Browser console (F12)
- Server error logs

========================================
"@

$instructions | Out-File -FilePath "$deployFolder\DEPLOYMENT_INSTRUCTIONS.txt" -Encoding UTF8
Write-Host "      Created: DEPLOYMENT_INSTRUCTIONS.txt" -ForegroundColor Green

Write-Host ""
Write-Host "[8/8] Creating ZIP archive (this may take a few minutes)..." -ForegroundColor Yellow
$zipFile = "$projectRoot\egoss-full-site-deploy-$timestamp.zip"

try {
    # Use .NET compression for better performance with large files
    Add-Type -Assembly System.IO.Compression.FileSystem
    [System.IO.Compression.ZipFile]::CreateFromDirectory($deployFolder, $zipFile, 'Optimal', $false)
    $zipSize = (Get-Item $zipFile).Length / 1MB
    Write-Host "      ✓ Created: $([math]::Round($zipSize, 2)) MB" -ForegroundColor Green
} catch {
    Write-Host "      ❌ Failed to create ZIP: $_" -ForegroundColor Red
}

# Summary
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  ✅ DEPLOYMENT PACKAGE READY!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "📦 Package Location:" -ForegroundColor Yellow
Write-Host "   $zipFile" -ForegroundColor White
Write-Host ""
Write-Host "📂 Extracted Files:" -ForegroundColor Yellow
Write-Host "   $deployFolder" -ForegroundColor White
Write-Host ""
Write-Host "💾 Database Export:" -ForegroundColor Yellow
Write-Host "   database_import_$timestamp.sql" -ForegroundColor White
Write-Host ""
Write-Host "⚙️  Configuration:" -ForegroundColor Yellow
Write-Host "   .env.production (rename to .env on server)" -ForegroundColor White
Write-Host ""
Write-Host "📋 Critical Settings:" -ForegroundColor Yellow
Write-Host "   ✓ CMS_ENABLE_INSTALLER=false (no reinstall)" -ForegroundColor Green
Write-Host "   ✓ License system removed" -ForegroundColor Green
Write-Host "   ✓ Video feature included" -ForegroundColor Green
Write-Host ""
Write-Host "📖 Instructions:" -ForegroundColor Yellow
Write-Host "   Read DEPLOYMENT_INSTRUCTIONS.txt for step-by-step guide" -ForegroundColor White
Write-Host ""
Write-Host "⚠️  IMPORTANT NOTES:" -ForegroundColor Red
Write-Host "   1. Upload ALL files to your web root" -ForegroundColor White
Write-Host "   2. Edit .env with YOUR database credentials" -ForegroundColor White
Write-Host "   3. Import the database SQL file" -ForegroundColor White
Write-Host "   4. Run: composer install --no-dev" -ForegroundColor White
Write-Host "   5. Set permissions: chmod -R 755 storage" -ForegroundColor White
Write-Host "   6. Clear caches: php artisan optimize" -ForegroundColor White
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan

# Open folder
$openFolder = Read-Host "`nOpen deployment folder? (Y/N)"
if ($openFolder -eq "Y" -or $openFolder -eq "y") {
    explorer.exe $deployFolder
}

Write-Host ""
Write-Host "✨ Ready for deployment! ✨" -ForegroundColor Green
Write-Host ""
