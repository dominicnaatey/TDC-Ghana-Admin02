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
    }
}
