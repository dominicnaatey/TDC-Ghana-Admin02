<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PublicController;

Route::get('/', [PublicController::class, 'home'])->name('home');

// News
Route::get('/news', [PublicController::class, 'news'])->name('news.index');
Route::get('/news/{post:slug}', [PublicController::class, 'post'])->name('news.show');

// About
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/management', [PublicController::class, 'management'])->name('management');
Route::get('/board-of-directors', [PublicController::class, 'boardMembers'])->name('board-members');
Route::get('/gallery', [PublicController::class, 'gallery'])->name('gallery');
Route::get('/gallery/{slug}', [PublicController::class, 'galleryAlbum'])->name('gallery.album');

// Projects
Route::get('/projects', [PublicController::class, 'projects'])->name('projects.index');
Route::get('/projects/{slug}', [PublicController::class, 'project'])->name('projects.show');

// Serviced Plots
Route::get('/serviced-plots', [PublicController::class, 'servicedPlots'])->name('serviced-plots');
Route::get('/serviced-plots/residential-commercial', [PublicController::class, 'residentialCommercial'])->name('serviced-plots.residential-commercial');
Route::get('/serviced-plots/plot-options-prices', [PublicController::class, 'plotOptions'])->name('serviced-plots.plot-options');
Route::get('/serviced-plots/why-choose-tdc', [PublicController::class, 'whyChoose'])->name('serviced-plots.why-choose');

// Careers
Route::get('/careers/job-openings', [PublicController::class, 'jobOpenings'])->name('careers.job-openings');
Route::get('/careers/consultancy-service', [PublicController::class, 'consultancy'])->name('careers.consultancy');

// Other
Route::get('/downloads', [PublicController::class, 'downloads'])->name('downloads');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');

Route::get('/admin/logout-action', function () {
    auth()->logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/admin/login');
})->name('filament.admin.auth.logout.get');

Route::get('/fix-production', function () {
    $results = [];

    // 1. Clear Caches
    try {
        Artisan::call('optimize:clear');
        $results[] = '✅ Caches cleared (optimize:clear)';
    } catch (\Exception $e) {
        $results[] = '❌ Cache clear failed: ' . $e->getMessage();
    }

    // 2. Fix Storage Structure
    $folders = [
        'framework/sessions',
        'framework/views',
        'framework/cache',
        'framework/cache/data',
        'logs'
    ];

    foreach ($folders as $folder) {
        $path = storage_path($folder);
        if (!file_exists($path)) {
            try {
                mkdir($path, 0755, true);
                $results[] = "✅ Created directory: storage/$folder";
            } catch (\Exception $e) {
                $results[] = "❌ Failed to create storage/$folder: " . $e->getMessage();
            }
        } else {
            $results[] = "ℹ️ Directory exists: storage/$folder";
        }
    }

    // 3. Check for Build Assets
    $manifestPath = public_path('build/manifest.json');
    if (file_exists($manifestPath)) {
        $results[] = '✅ Build manifest found.';
    } else {
        $results[] = '❌ Build manifest MISSING! (public/build/manifest.json). Please upload the "public/build" folder.';
    }

    return response()->json($results);
});


