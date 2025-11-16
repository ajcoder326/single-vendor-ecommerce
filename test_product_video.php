<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

echo "=== Product Video Plugin Test ===\n\n";

// Test 1: Check if product_videos table exists
echo "1. Checking database table...\n";
try {
    $tableExists = Schema::hasTable('product_videos');
    echo "   ✓ product_videos table exists: " . ($tableExists ? 'YES' : 'NO') . "\n";
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 2: Check if products exist
echo "\n2. Checking for products...\n";
try {
    $products = Botble\Ecommerce\Models\Product::take(3)->get(['id', 'name']);
    if ($products->count() > 0) {
        echo "   ✓ Found " . $products->count() . " product(s):\n";
        foreach ($products as $product) {
            echo "      - ID: {$product->id} - {$product->name}\n";
        }
    } else {
        echo "   ⚠ No products found in database\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 3: Test Product->videos() relationship
echo "\n3. Testing Product->videos() relationship...\n";
try {
    $product = Botble\Ecommerce\Models\Product::first();
    if ($product) {
        // Check if relationship method exists
        $hasVideosMethod = method_exists($product, 'videos');
        echo "   ✓ Product model has videos() method: " . ($hasVideosMethod ? 'YES' : 'NO') . "\n";
        
        // Try to call the relationship
        $videos = $product->videos;
        echo "   ✓ Relationship query works: YES\n";
        echo "   ✓ Videos count for product '{$product->name}': " . $videos->count() . "\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 4: Check if helper functions exist
echo "\n4. Checking helper functions...\n";
try {
    $helperFile = __DIR__ . '/platform/plugins/product-video/helpers/functions.php';
    if (file_exists($helperFile)) {
        echo "   ✓ Helper file exists\n";
        
        if (function_exists('get_product_videos')) {
            echo "   ✓ get_product_videos() function loaded\n";
        } else {
            echo "   ⚠ get_product_videos() function not loaded\n";
        }
        
        if (function_exists('get_featured_product_video')) {
            echo "   ✓ get_featured_product_video() function loaded\n";
        } else {
            echo "   ⚠ get_featured_product_video() function not loaded\n";
        }
    } else {
        echo "   ✗ Helper file not found\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 5: Check if routes are registered
echo "\n5. Checking routes...\n";
try {
    $routes = Route::getRoutes();
    $videoRoutes = [];
    foreach ($routes as $route) {
        if (str_contains($route->uri(), 'product-videos')) {
            $videoRoutes[] = $route->methods()[0] . ' ' . $route->uri();
        }
    }
    
    if (count($videoRoutes) > 0) {
        echo "   ✓ Found " . count($videoRoutes) . " product-video route(s):\n";
        foreach (array_slice($videoRoutes, 0, 5) as $route) {
            echo "      - {$route}\n";
        }
    } else {
        echo "   ⚠ No product-video routes found\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

// Test 6: Check if views exist
echo "\n6. Checking view files...\n";
try {
    $viewFile = __DIR__ . '/platform/plugins/product-video/resources/views/admin/product-videos-section.blade.php';
    if (file_exists($viewFile)) {
        echo "   ✓ Admin section view exists\n";
    } else {
        echo "   ✗ Admin section view not found\n";
    }
} catch (Exception $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
}

echo "\n=== Test Complete ===\n";
