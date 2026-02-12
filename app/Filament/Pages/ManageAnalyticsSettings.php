<?php

namespace App\Filament\Pages;

use App\Models\AnalyticsSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Illuminate\Support\Facades\Auth;

class ManageAnalyticsSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Analytics Settings';
    protected static ?string $title = 'Google Analytics Settings';
    protected static ?string $slug = 'analytics-settings';
    protected static ?string $navigationGroup = 'Settings';
    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.pages.manage-analytics-settings';

    public static function canAccess(): bool
    {
        return Auth::user()?->hasRole('super_admin') ?? false;
    }

    public ?array $data = [];

    public function mount(): void
    {
        $settings = AnalyticsSetting::first();
        if ($settings) {
            $this->form->fill([
                'measurement_id' => $settings->measurement_id,
                'property_id' => $settings->property_id,
                'service_account_json' => $settings->service_account_json,
            ]);
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Frontend Tracking')
                    ->description('Configuration for public-facing site tracking')
                    ->schema([
                        Forms\Components\TextInput::make('measurement_id')
                            ->label('Measurement ID')
                            ->placeholder('G-XXXXXXXXXX')
                            ->helperText('Found in Google Analytics > Admin > Data Streams')
                            ->required(),
                    ]),

                Forms\Components\Section::make('Admin Dashboard Widgets')
                    ->description('Configuration for displaying analytics in this dashboard')
                    ->schema([
                        Forms\Components\TextInput::make('property_id')
                            ->label('Property ID')
                            ->placeholder('123456789')
                            ->helperText('Found in Google Analytics > Admin > Property Settings'),
                        
                        Forms\Components\Textarea::make('service_account_json')
                            ->label('Service Account JSON')
                            ->rows(10)
                            ->helperText('Paste the entire content of your Google Cloud Service Account JSON file here. Required for dashboard widgets.'),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $settings = AnalyticsSetting::first();
        if (!$settings) {
            $settings = new AnalyticsSetting();
        }

        $settings->measurement_id = $data['measurement_id'];
        $settings->property_id = $data['property_id'];
        $settings->service_account_json = $data['service_account_json'];
        $settings->save();

        // Clear cache
        Cache::forget('app_analytics_settings');
        
        // Update environment file for the package to work immediately if possible
        // Note: The package uses config/filament-google-analytics.php which pulls from env.
        // We might need to dynamically set config in AppServiceProvider if we want to use DB settings for the package.

        Notification::make()
            ->success()
            ->title('Settings saved successfully')
            ->send();
    }
}
