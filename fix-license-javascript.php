<?php
/**
 * License System JavaScript Removal Script
 * 
 * This script removes the license check code from the compiled JavaScript file
 * Run: php fix-license-javascript.php
 */

$jsFile = __DIR__ . '/platform/core/base/public/js/app.js';

if (!file_exists($jsFile)) {
    die("❌ Error: JavaScript file not found at: $jsFile\n");
}

echo "📝 Reading JavaScript file...\n";
$content = file_get_contents($jsFile);

if ($content === false) {
    die("❌ Error: Could not read JavaScript file\n");
}

echo "🔍 Searching for license check code...\n";

// Pattern to find and remove the license check setTimeout block
// This matches the minified code that checks licenseCheckUrl
$patterns = [
    // Main license check setTimeout
    '/,setTimeout\(function\(\)\{if\("undefined"!=typeof licenseCheckUrl&&"undefined"!=typeof isAuthenticated&&isAuthenticated&&!\$\(\'\[data-bb-toggle="license-reminder"\]\'\)\.length\)\{[^}]*localStorage\.getItem\("license_check_time"\)[^}]*\}\},1500\)/',
    
    // Alternative pattern if the above doesn't match
    '/setTimeout\(function\(\)\{[^}]*licenseCheckUrl[^}]*license_check_time[^}]*\},\s*1500\)/',
];

$removed = false;

foreach ($patterns as $pattern) {
    if (preg_match($pattern, $content)) {
        echo "✅ Found license check code, removing...\n";
        $content = preg_replace($pattern, '', $content);
        $removed = true;
        break;
    }
}

if (!$removed) {
    echo "⚠️  Warning: License check pattern not found. Trying alternative method...\n";
    
    // Try simple string replacement
    $searches = [
        'setTimeout(function(){if("undefined"!=typeof licenseCheckUrl',
        'localStorage.getItem("license_check_time")',
        'localStorage.setItem("license_check_time"',
    ];
    
    $found = false;
    foreach ($searches as $search) {
        if (strpos($content, $search) !== false) {
            $found = true;
            echo "⚠️  Found license check references but couldn't automatically remove.\n";
            echo "    Manual editing required. See LICENSE_SYSTEM_REMOVAL_COMPLETE.md\n";
            break;
        }
    }
    
    if (!$found) {
        echo "✅ No license check code found - may already be removed!\n";
    }
    
    exit(1);
}

// Backup original file
$backupFile = $jsFile . '.backup-' . date('Y-m-d-His');
copy($jsFile, $backupFile);
echo "💾 Backup created: $backupFile\n";

// Write modified content
if (file_put_contents($jsFile, $content) === false) {
    die("❌ Error: Could not write to JavaScript file\n");
}

echo "✅ Successfully removed license check from JavaScript!\n";
echo "\n";
echo "🔄 Next steps:\n";
echo "1. Clear browser cache (Ctrl+Shift+Delete)\n";
echo "2. Clear application cache:\n";
echo "   php artisan cache:clear\n";
echo "   php artisan config:clear\n";
echo "3. Clear browser localStorage:\n";
echo "   localStorage.clear(); (in browser console)\n";
echo "4. Test plugin installation at: http://localhost:8000/admin/plugins/new\n";
echo "\n";
echo "✨ Done!\n";
