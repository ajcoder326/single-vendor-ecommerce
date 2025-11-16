# LIGHTWEIGHT DEPLOYMENT - Excludes vendor & node_modules

Write-Host "Creating LIGHTWEIGHT deployment..." -ForegroundColor Cyan
$root = "C:\xampp\htdocs\egoss"
$deploy = "$root\lightweight-deploy"
$ts = Get-Date -Format "yyyyMMdd_HHmmss"

if (Test-Path $deploy) { Remove-Item $deploy -Recurse -Force }
New-Item $deploy -ItemType Directory | Out-Null

# Export database
Write-Host "1. Exporting database..." -ForegroundColor Yellow
$db = "$deploy\database_$ts.sql"
& "C:\xampp\mysql\bin\mysqldump.exe" -u root --databases ninico --add-drop-table --no-tablespaces > $db 2>$null
Write-Host "   Done!" -ForegroundColor Green

# Copy folders (EXCLUDING vendor and node_modules)
Write-Host "2. Copying folders..." -ForegroundColor Yellow
$folders = 'app','bootstrap','config','database','lang','platform','public','resources','routes'
foreach ($f in $folders) {
    Copy-Item "$root\$f" "$deploy\$f" -Recurse -Force
    Write-Host "   $f" -ForegroundColor Green
}

# Copy files
Write-Host "3. Copying root files..." -ForegroundColor Yellow
$files = 'artisan','composer.json','composer.lock','package.json','package-lock.json','webpack.mix.js','.htaccess'
foreach ($f in $files) {
    if (Test-Path "$root\$f") {
        Copy-Item "$root\$f" $deploy -Force
        Write-Host "   $f" -ForegroundColor Green
    }
}

# Create storage
Write-Host "4. Creating storage..." -ForegroundColor Yellow
$dirs = 'storage\app\public','storage\framework\cache\data','storage\framework\sessions','storage\framework\views','storage\logs','bootstrap\cache'
foreach ($d in $dirs) {
    New-Item "$deploy\$d" -ItemType Directory -Force | Out-Null
    "" | Out-File "$deploy\$d\.gitkeep"
}
Write-Host "   Done!" -ForegroundColor Green

# Create .env template
Write-Host "5. Creating .env template..." -ForegroundColor Yellow
@"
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
"@ | Out-File "$deploy\.env.production"
Write-Host "   Done!" -ForegroundColor Green

# Create instructions
Write-Host "6. Creating instructions..." -ForegroundColor Yellow
@"
LIGHTWEIGHT DEPLOYMENT PACKAGE
===============================

SIZE: ~15-20 MB (vendor & node_modules EXCLUDED)

DEPLOYMENT STEPS:
=================

1. Upload ALL files to web root

2. Rename .env.production to .env
   Edit: DB credentials, APP_URL, FORCE_ROOT_URL
   Verify: CMS_ENABLE_INSTALLER=false

3. Import database_$ts.sql via phpMyAdmin or mysql

4. IMPORTANT - Install dependencies:
   composer install --no-dev --optimize-autoloader

5. Set permissions:
   chmod -R 755 storage bootstrap/cache

6. Run Laravel commands:
   php artisan storage:link
   php artisan cache:clear
   php artisan config:cache
   php artisan optimize

7. Point domain to /public folder

8. Test: https://your-domain.com

ADMIN: 
URL: /admin
User: admin
Pass: 12345678

WHY EXCLUDED?
=============
vendor/: 111 MB - Install fresh on server
node_modules/: 205 MB - Not needed (assets already compiled in public/)

AFTER UPLOAD RUN:
composer install --no-dev
"@ | Out-File "$deploy\README.txt"
Write-Host "   Done!" -ForegroundColor Green

# Create ZIP
Write-Host "7. Creating ZIP..." -ForegroundColor Yellow
$zip = "$root\egoss-lightweight-$ts.zip"
[Reflection.Assembly]::LoadWithPartialName("System.IO.Compression.FileSystem") | Out-Null
[System.IO.Compression.ZipFile]::CreateFromDirectory($deploy, $zip, 'Optimal', $false)
$size = [math]::Round((Get-Item $zip).Length / 1MB, 2)
Write-Host "   ZIP: $size MB" -ForegroundColor Green

Write-Host ""
Write-Host "DONE!" -ForegroundColor Green
Write-Host "Package: $zip" -ForegroundColor Cyan
Write-Host "Size: $size MB (vs 85+ MB with vendor/node_modules!)" -ForegroundColor Yellow
Write-Host ""
Write-Host "REMEMBER: Run 'composer install --no-dev' on your server!" -ForegroundColor Red
Write-Host ""

explorer (Split-Path $zip)
