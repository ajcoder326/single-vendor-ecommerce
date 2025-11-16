# EGOSS Full Site Deployment - Simple Version
# Creates deployment package without triggering reinstall

Write-Host "Creating deployment package..." -ForegroundColor Cyan

$projectRoot = "C:\xampp\htdocs\egoss"
$deployFolder = "$projectRoot\full-deploy-package"
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"

# Clean old folder
if (Test-Path $deployFolder) {
    Remove-Item -Path $deployFolder -Recurse -Force
}
New-Item -ItemType Directory -Path $deployFolder | Out-Null

Write-Host "1. Exporting database..." -ForegroundColor Yellow
$dbFile = "$deployFolder\database_$timestamp.sql"
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --databases ninico --add-drop-table --no-tablespaces > $dbFile 2>$null
if ($?) {
    Write-Host "   Database exported!" -ForegroundColor Green
}

Write-Host "2. Copying site files..." -ForegroundColor Yellow
$folders = @('app', 'bootstrap', 'config', 'database', 'lang', 'platform', 'public', 'resources', 'routes')
foreach ($folder in $folders) {
    $src = Join-Path $projectRoot $folder
    $dest = Join-Path $deployFolder $folder
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination $dest -Recurse -Force
        Write-Host "   Copied: $folder" -ForegroundColor Green
    }
}

Write-Host "3. Copying root files..." -ForegroundColor Yellow
$files = @('artisan', 'composer.json', 'package.json', 'webpack.mix.js', '.htaccess')
foreach ($file in $files) {
    $src = Join-Path $projectRoot $file
    if (Test-Path $src) {
        Copy-Item -Path $src -Destination $deployFolder -Force
        Write-Host "   Copied: $file" -ForegroundColor Green
    }
}

Write-Host "4. Creating storage folders..." -ForegroundColor Yellow
$storageDirs = @(
    'storage\app\public',
    'storage\framework\cache\data',
    'storage\framework\sessions',
    'storage\framework\views',
    'storage\logs',
    'bootstrap\cache'
)
foreach ($dir in $storageDirs) {
    $path = Join-Path $deployFolder $dir
    New-Item -ItemType Directory -Path $path -Force | Out-Null
}
Write-Host "   Storage created!" -ForegroundColor Green

Write-Host "5. Creating .env template..." -ForegroundColor Yellow
$envContent = @'
APP_NAME="Your Site"
APP_DEBUG=false
APP_ENV=production
APP_URL=https://your-domain.com
APP_KEY=base64:aupx1RSuyw8STqR4i3nxG5Xks5OGwbZN5xelUG0NVPE=

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password

ADMIN_DIR=admin
CMS_ENABLE_INSTALLER=false
FOB_PLUGIN_MANAGER_ENABLED=true

SESSION_SECURE_COOKIE=true
FORCE_SCHEMA=https
FORCE_ROOT_URL=https://your-domain.com
'@

$envContent | Out-File -FilePath "$deployFolder\.env.production" -Encoding UTF8
Write-Host "   .env template created!" -ForegroundColor Green

Write-Host "6. Creating instructions..." -ForegroundColor Yellow
$instructions = @"
DEPLOYMENT INSTRUCTIONS
=======================

1. UPLOAD ALL FILES to your web root (/public_html/ or /www/)

2. RENAME .env.production to .env and edit:
   - Update APP_URL
   - Update DB_* credentials
   - Keep CMS_ENABLE_INSTALLER=false

3. IMPORT DATABASE:
   - database_$timestamp.sql

4. RUN ON SERVER (SSH):
   composer install --no-dev --optimize-autoloader
   php artisan cache:clear
   php artisan config:cache
   php artisan view:cache
   php artisan storage:link
   chmod -R 755 storage bootstrap/cache

5. POINT DOMAIN to /public folder

Admin Login:
Username: admin
Password: 12345678
"@

$instructions | Out-File -FilePath "$deployFolder\README.txt" -Encoding UTF8
Write-Host "   Instructions created!" -ForegroundColor Green

Write-Host "7. Creating ZIP..." -ForegroundColor Yellow
$zipFile = "$projectRoot\egoss-deploy-$timestamp.zip"
Add-Type -Assembly System.IO.Compression.FileSystem
[System.IO.Compression.ZipFile]::CreateFromDirectory($deployFolder, $zipFile, 'Optimal', $false)
$zipSize = (Get-Item $zipFile).Length / 1MB
Write-Host "   ZIP created: $([math]::Round($zipSize, 2)) MB" -ForegroundColor Green

Write-Host ""
Write-Host "DONE!" -ForegroundColor Green
Write-Host "Package: $zipFile" -ForegroundColor Cyan
Write-Host ""
Write-Host "CRITICAL:" -ForegroundColor Red
Write-Host "- CMS_ENABLE_INSTALLER is FALSE (no reinstall)" -ForegroundColor Yellow
Write-Host "- Import the SQL file to your live database" -ForegroundColor Yellow
Write-Host "- Edit .env with your live credentials" -ForegroundColor Yellow
Write-Host ""

explorer.exe (Split-Path -Parent $zipFile)
