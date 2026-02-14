<?php

// Define the password here
$access_password = '$fix_init'; // CHANGE THIS PASSWORD

$submitted_password = $_POST['password'] ?? '';

if ($submitted_password !== $access_password) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Maintenance Access</title>
        <style>
            body { font-family: system-ui, -apple-system, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f3f4f6; }
            .card { background: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); width: 100%; max-width: 400px; }
            input { width: 100%; padding: 0.5rem; margin-bottom: 1rem; border: 1px solid #d1d5db; border-radius: 0.375rem; box-sizing: border-box; }
            button { width: 100%; background: #2563eb; color: white; padding: 0.5rem; border: none; border-radius: 0.375rem; cursor: pointer; font-weight: 500; }
            button:hover { background: #1d4ed8; }
            h2 { margin-top: 0; text-align: center; color: #1f2937; }
        </style>
    </head>
    <body>
        <div class="card">
            <h2>Maintenance Access</h2>
            <form method="post">
                <input type="password" name="password" placeholder="Enter Password" required autofocus>
                <button type="submit">Run Fixer</button>
            </form>
        </div>
    </body>
    </html>
    <?php
    exit;
}

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

define('LARAVEL_START', microtime(true));

// 1. Load Composer
require __DIR__.'/../vendor/autoload.php';

// 2. Bootstrap App
$app = require_once __DIR__.'/../bootstrap/app.php';

// 3. Boot the Console Kernel to enable Artisan
$app->make(Kernel::class)->bootstrap();

echo "<h1>Production Fixer</h1>";
echo "<pre>";

// --- A. Clear Caches ---
echo "<h2>1. Clearing Caches...</h2>";
try {
    Artisan::call('optimize:clear');
    echo "✅ optimize:clear executed successfully.\n";
    echo Artisan::output();
} catch (\Exception $e) {
    echo "❌ optimize:clear failed: " . $e->getMessage() . "\n";
    
    // Fallback: Manual deletion if Artisan fails
    $files = [
        '../bootstrap/cache/config.php',
        '../bootstrap/cache/routes-v7.php',
        '../bootstrap/cache/routes.php',
        '../bootstrap/cache/events.php',
        '../bootstrap/cache/packages.php',
        '../bootstrap/cache/services.php',
    ];
    foreach ($files as $file) {
        if (file_exists(__DIR__ . '/' . $file)) {
            unlink(__DIR__ . '/' . $file);
            echo "   -> Manually deleted: $file\n";
        }
    }
}

// --- B. Fix Storage Permissions/Structure ---
echo "\n<h2>2. Fixing Storage Structure...</h2>";
$folders = [
    'framework/sessions',
    'framework/views',
    'framework/cache',
    'framework/cache/data',
    'logs'
];

foreach ($folders as $folder) {
    $path = __DIR__ . '/../storage/' . $folder;
    if (!file_exists($path)) {
        try {
            mkdir($path, 0755, true);
            echo "✅ Created directory: storage/$folder\n";
        } catch (\Exception $e) {
            echo "❌ Failed to create storage/$folder: " . $e->getMessage() . "\n";
        }
    } else {
        echo "ℹ️ Directory exists: storage/$folder\n";
    }
}

// --- C. Check Build Assets ---
echo "\n<h2>3. Checking Build Assets...</h2>";

// Check for "hot" file (Crucial fix for CORS/localhost error)
$hotFile = __DIR__ . '/hot';
if (file_exists($hotFile)) {
    echo "⚠️ 'hot' file found! This forces the app to look for localhost.\n";
    try {
        unlink($hotFile);
        echo "✅ DELETED 'hot' file. The app should now use production assets.\n";
    } catch (\Exception $e) {
        echo "❌ Failed to delete 'hot' file: " . $e->getMessage() . "\n";
        echo "   ACTION REQUIRED: Manually delete the file named 'hot' in your public folder.\n";
    }
} else {
    echo "✅ No 'hot' file found (Good).\n";
}

$manifestPath = __DIR__ . '/build/manifest.json';
if (file_exists($manifestPath)) {
    echo "✅ Build manifest found at public/build/manifest.json\n";
} else {
    echo "❌ Build manifest MISSING! (public/build/manifest.json)\n";
    echo "   ACTION REQUIRED: Upload the 'public/build' folder from your local machine to the server.\n";
}

// --- D. Storage Link Check ---
echo "\n<h2>4. Checking Storage Link...</h2>";
$target = __DIR__ . '/../storage/app/public';
$link = __DIR__ . '/storage';

if (file_exists($link)) {
    echo "ℹ️ 'public/storage' link exists.\n";
} else {
    echo "⚠️ 'public/storage' link is MISSING.\n";
    if (function_exists('symlink')) {
        try {
            symlink($target, $link);
            echo "✅ Created symlink via PHP.\n";
        } catch (\Exception $e) {
            echo "❌ Failed to create symlink: " . $e->getMessage() . "\n";
        }
    } else {
        echo "❌ 'symlink' function is disabled. Please enable it in hosting or contact support.\n";
    }
}

echo "</pre>";
echo "<p>Done. <a href='/'>Go to Home</a></p>";
