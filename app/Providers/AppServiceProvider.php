<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

use Filament\Http\Responses\Auth\Contracts\LoginResponse;
use App\Http\Responses\LoginResponse as CustomLoginResponse;
use Livewire\Mechanisms\HandleRequests\HandleRequests;
use App\Overrides\MyHandleRequests;

use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LoginResponse::class, CustomLoginResponse::class);
        $this->app->bind(HandleRequests::class, MyHandleRequests::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Schema::defaultStringLength(191);

        // Fix for cURL SSL certificate issue in local development
        if ($this->app->isLocal()) {
            $cacertPath = base_path('cacert.pem');
            if (file_exists($cacertPath)) {
                ini_set('curl.cainfo', $cacertPath);
                ini_set('openssl.cafile', $cacertPath);
                putenv("CURL_CA_BUNDLE={$cacertPath}");
                putenv("SSL_CERT_FILE={$cacertPath}");
            }
        }

        if (env('APP_URL')) {
            $url = env('APP_URL');
            URL::forceRootUrl($url);
            
            if (parse_url($url, PHP_URL_SCHEME) === 'https') {
                URL::forceScheme('https');
            }
        }

        FilamentView::registerRenderHook(
            PanelsRenderHook::SIDEBAR_NAV_END,
            fn () => view('filament.sidebar.footer')
        );

        $this->configureMailSettings();
        
        $this->configureAnalyticsSettings();

        $this->configureRateLimiting();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('contact', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });
    }

    protected function configureAnalyticsSettings(): void
    {
        try {
            $settings = Cache::remember('app_analytics_settings', 3600, function () {
                if (Schema::hasTable('analytics_settings')) {
                    return \App\Models\AnalyticsSetting::first();
                }
                return null;
            });

            if ($settings) {
                if ($settings->property_id) {
                    Config::set('analytics.property_id', $settings->property_id);
                }
                
                if ($settings->service_account_json) {
                    $json = json_decode($settings->service_account_json, true);
                    if ($json) {
                        Config::set('analytics.service_account_credentials_json', $json);
                    }
                }
            }
        } catch (\Exception $e) {
            // Log error or fail silently if DB connection fails
        }
    }

    protected function configureMailSettings(): void
    {
        try {
            // Cache the settings for 60 minutes to prevent DB queries on every request
            $settings = Cache::remember('app_mail_settings', 3600, function () {
                if (Schema::hasTable('mail_settings')) {
                    return \App\Models\MailSetting::first();
                }
                return null;
            });

            if ($settings) {
                if ($settings->mail_host) Config::set('mail.mailers.smtp.host', $settings->mail_host);
                if ($settings->mail_port) Config::set('mail.mailers.smtp.port', $settings->mail_port);
                if ($settings->mail_username) Config::set('mail.mailers.smtp.username', $settings->mail_username);
                if ($settings->mail_password) Config::set('mail.mailers.smtp.password', $settings->mail_password);
                if ($settings->mail_encryption && $settings->mail_encryption !== 'null') {
                    $encryption = $settings->mail_encryption;
                    // Map explicit starttls to tls as Laravel uses 'tls' for STARTTLS
                    if ($encryption === 'starttls') {
                        $encryption = 'tls';
                    }
                    Config::set('mail.mailers.smtp.encryption', $encryption);
                } elseif ($settings->mail_encryption === 'null') {
                    Config::set('mail.mailers.smtp.encryption', null);
                }
                
                if ($settings->mail_from_address) Config::set('mail.from.address', $settings->mail_from_address);
                if ($settings->mail_from_name) Config::set('mail.from.name', $settings->mail_from_name);
                
                if ($settings->receiver_email) Config::set('mail.contact_receiver_email', $settings->receiver_email);
                
                // Force mailer to SMTP if settings are present
                Config::set('mail.default', 'smtp');
                Config::set('mail.mailers.smtp.transport', 'smtp');
            }
        } catch (\Exception $e) {
            // Quietly fail if DB is not ready
        }
    }
}
