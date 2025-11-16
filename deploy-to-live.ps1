# ===============================================
# EGOSS Live Deployment Script
# ===============================================
# This script prepares files for live deployment
# Date: November 16, 2025
# ===============================================

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  EGOSS Live Deployment Preparation" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectRoot = "c:\xampp\htdocs\egoss"
$deployFolder = "$projectRoot\deploy-package"

# Create deployment folder
Write-Host "[1/5] Creating deployment package folder..." -ForegroundColor Yellow
if (Test-Path $deployFolder) {
    Remove-Item -Path $deployFolder -Recurse -Force
}
New-Item -ItemType Directory -Path $deployFolder | Out-Null
Write-Host "      Created: $deployFolder" -ForegroundColor Green

# Copy modified file
Write-Host ""
Write-Host "[2/5] Copying modified video feature file..." -ForegroundColor Yellow
$sourceFile = "$projectRoot\platform\themes\ninico\views\ecommerce\includes\product-gallery.blade.php"
$destFolder = "$deployFolder\platform\themes\ninico\views\ecommerce\includes"
New-Item -ItemType Directory -Path $destFolder -Force | Out-Null
Copy-Item -Path $sourceFile -Destination $destFolder -Force
Write-Host "      Copied: product-gallery.blade.php" -ForegroundColor Green

# Copy compiled assets (if they exist)
Write-Host ""
Write-Host "[3/5] Checking for compiled assets..." -ForegroundColor Yellow
$publicAssets = @(
    "public\themes\ninico\js\app.js",
    "public\themes\ninico\css\app.css",
    "public\themes\ninico\mix-manifest.json"
)

foreach ($asset in $publicAssets) {
    $assetPath = "$projectRoot\$asset"
    if (Test-Path $assetPath) {
        $assetDest = "$deployFolder\$asset"
        $assetDestDir = Split-Path -Parent $assetDest
        New-Item -ItemType Directory -Path $assetDestDir -Force | Out-Null
        Copy-Item -Path $assetPath -Destination $assetDest -Force
        Write-Host "      Copied: $asset" -ForegroundColor Green
    }
}

# Create deployment instructions file
Write-Host ""
Write-Host "[4/5] Creating deployment instructions..." -ForegroundColor Yellow
$instructions = @"
========================================
DEPLOYMENT INSTRUCTIONS
========================================

📦 Package Contents:
- platform/themes/ninico/views/ecommerce/includes/product-gallery.blade.php (REQUIRED)
- public/themes/ninico/js/app.js (if exists)
- public/themes/ninico/css/app.css (if exists)
- public/themes/ninico/mix-manifest.json (if exists)

📋 Deployment Steps:

1. UPLOAD FILES
   - Connect to your live server via FTP/SFTP
   - Navigate to your site root directory
   - Upload all files maintaining the same directory structure
   
2. SET PERMISSIONS (via SSH or cPanel)
   chmod 644 platform/themes/ninico/views/ecommerce/includes/product-gallery.blade.php
   chmod 644 public/themes/ninico/js/app.js
   chmod 644 public/themes/ninico/css/app.css

3. CLEAR CACHES (IMPORTANT!)
   ssh your-username@your-domain.com
   cd /path/to/your/site
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan optimize

4. TEST
   - Visit: https://your-domain.com/products/your-product-slug
   - Click video thumbnail
   - Verify sticky player appears at bottom-right
   - Click sticky player to open modal
   - Verify sound is enabled in modal

========================================
QUICK CACHE CLEAR (Shared Hosting)
========================================

If you don't have SSH access, create this PHP file:

File: clear-cache.php (upload to site root)
--------------------------------------
<?php
require __DIR__.'/vendor/autoload.php';
`$app = require_once __DIR__.'/bootstrap/app.php';
Artisan::call('cache:clear');
Artisan::call('config:clear');
Artisan::call('view:clear');
echo "Cache cleared! DELETE THIS FILE NOW!";
?>
--------------------------------------

Visit: https://your-domain.com/clear-cache.php
Then DELETE the file immediately!

========================================
FTP/SFTP DETAILS
========================================

Host: _______________________
Port: 21 (FTP) or 22 (SFTP)
Username: ___________________
Password: ___________________
Remote Path: ________________

========================================
SSH ACCESS
========================================

ssh username@your-domain.com
Site Path: __________________

========================================
TROUBLESHOOTING
========================================

❌ Video not showing?
   → Clear Laravel caches (step 3 above)
   → Hard refresh browser (Ctrl+F5)
   → Check browser console for errors (F12)

❌ Permission errors?
   → chmod -R 755 storage bootstrap/cache
   → chown -R www-data:www-data storage

❌ 500 Error after upload?
   → Check .env file is correct
   → Clear all caches
   → Check PHP version (8.2+ required)
   → Check error logs: storage/logs/laravel.log

========================================
SUPPORT
========================================

Full Guide: LIVE_DEPLOYMENT_GUIDE.md
Date: $(Get-Date -Format "yyyy-MM-dd HH:mm:ss")

========================================
"@

$instructions | Out-File -FilePath "$deployFolder\DEPLOY_README.txt" -Encoding UTF8
Write-Host "      Created: DEPLOY_README.txt" -ForegroundColor Green

# Create ZIP archive
Write-Host ""
Write-Host "[5/5] Creating ZIP archive..." -ForegroundColor Yellow
$zipFile = "$projectRoot\egoss-video-feature-deploy.zip"
if (Test-Path $zipFile) {
    Remove-Item -Path $zipFile -Force
}

Compress-Archive -Path "$deployFolder\*" -DestinationPath $zipFile -CompressionLevel Optimal
Write-Host "      Created: $zipFile" -ForegroundColor Green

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
Write-Host "📋 Next Steps:" -ForegroundColor Yellow
Write-Host "   1. Extract the ZIP file" -ForegroundColor White
Write-Host "   2. Read DEPLOY_README.txt for instructions" -ForegroundColor White
Write-Host "   3. Upload files to your live server via FTP/SFTP" -ForegroundColor White
Write-Host "   4. Clear Laravel caches on live server" -ForegroundColor White
Write-Host "   5. Test on live site" -ForegroundColor White
Write-Host ""
Write-Host "📖 Full Guide:" -ForegroundColor Yellow
Write-Host "   $projectRoot\LIVE_DEPLOYMENT_GUIDE.md" -ForegroundColor White
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan

# Open deployment folder
$openFolder = Read-Host "`nOpen deployment folder? (Y/N)"
if ($openFolder -eq "Y" -or $openFolder -eq "y") {
    explorer.exe $deployFolder
}

Write-Host ""
Write-Host "✨ Good luck with your deployment! ✨" -ForegroundColor Green
Write-Host ""
