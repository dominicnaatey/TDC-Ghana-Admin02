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

Route::get('/fix-storage', function () {
    $target = storage_path('app/public');
    $link = public_path('storage');

    if (file_exists($link)) {
        return 'The "public/storage" link already exists.';
    }

    if (function_exists('symlink')) {
        try {
            symlink($target, $link);
            return 'Storage link created successfully via symlink().';
        } catch (\Exception $e) {
            return 'Failed to create link: ' . $e->getMessage();
        }
    } else {
        return 'The symlink() function is disabled on this server. Please enable it in your hosting control panel (PHP Configuration -> Disabled Functions).';
    }
});


