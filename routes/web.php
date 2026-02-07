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

Route::get('/debug-mail', function () {
    try {
        $settings = \App\Models\MailSetting::first();
        $receiver = config('mail.contact_receiver_email');
        $sender = config('mail.from.address');
        
        $results = [];

        // Test 1: Current Configuration (usually 465/SSL)
        try {
            \Illuminate\Support\Facades\Mail::raw('Test 1: Current Configuration', function ($message) use ($receiver) {
                $message->to($receiver)
                    ->subject('Debug Test 1: Current Config');
            });
            $results['test_1'] = 'Success';
        } catch (\Exception $e) {
            $results['test_1'] = 'Error: ' . $e->getMessage();
        }

        // Test 2: Alternative Port 587 / TLS
        if ($settings) {
            // Backup original config
            $originalTransport = config('mail.mailers.smtp.transport');
            $originalPort = config('mail.mailers.smtp.port');
            $originalEncryption = config('mail.mailers.smtp.encryption');

            // Set new config
            config(['mail.mailers.smtp.port' => 587]);
            config(['mail.mailers.smtp.encryption' => 'tls']);
            
            // Re-create transport (Laravel caches mailers, so we need to purge)
            \Illuminate\Support\Facades\Mail::purge('smtp');

            try {
                \Illuminate\Support\Facades\Mail::raw('Test 2: Port 587 / TLS', function ($message) use ($receiver) {
                    $message->to($receiver)
                        ->subject('Debug Test 2: Port 587 TLS');
                });
                $results['test_2'] = 'Success';
            } catch (\Exception $e) {
                $results['test_2'] = 'Error: ' . $e->getMessage();
            }

            // Restore config
            config(['mail.mailers.smtp.port' => $originalPort]);
            config(['mail.mailers.smtp.encryption' => $originalEncryption]);
            \Illuminate\Support\Facades\Mail::purge('smtp');
        }

        // Test 3: Send to Self (Sender = Receiver) to rule out spam filters
        try {
            \Illuminate\Support\Facades\Mail::raw('Test 3: Sending to Self', function ($message) use ($sender) {
                $message->to($sender)
                    ->subject('Debug Test 3: Self Send');
            });
            $results['test_3_self_send'] = "Sent to $sender: Success";
        } catch (\Exception $e) {
            $results['test_3_self_send'] = 'Error: ' . $e->getMessage();
        }

        return [
            'config_summary' => [
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'encryption' => config('mail.mailers.smtp.encryption'),
                'from' => $sender,
                'to' => $receiver,
            ],
            'results' => $results,
        ];

    } catch (\Exception $e) {
        return [
            'critical_error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ];
    }
});
