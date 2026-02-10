<?php

namespace App\Filament\Pages;

use App\Models\MailSetting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class ManageMailSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';
    
    protected static ?string $navigationGroup = 'Settings';

    protected static string $view = 'filament.pages.manage-mail-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $settings = MailSetting::first();
        if ($settings) {
            $this->form->fill($settings->toArray());
        }
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('SMTP Configuration')
                    ->description('Configure your email sending settings.')
                    ->schema([
                        Forms\Components\TextInput::make('mail_host')
                            ->label('SMTP Host')
                            ->required(),
                        Forms\Components\TextInput::make('mail_port')
                            ->label('SMTP Port')
                            ->numeric()
                            ->default(587)
                            ->required(),
                        Forms\Components\TextInput::make('mail_username')
                            ->label('SMTP Username'),
                        Forms\Components\TextInput::make('mail_password')
                            ->label('SMTP Password')
                            ->password()
                            ->revealable(),
                        Forms\Components\Select::make('mail_encryption')
                            ->label('Encryption')
                            ->options([
                                'tls' => 'TLS',
                                'starttls' => 'STARTTLS (Office 365)',
                                'ssl' => 'SSL',
                                'null' => 'None',
                            ])
                            ->default('tls'),
                        Forms\Components\TextInput::make('mail_from_address')
                            ->label('From Address')
                            ->email()
                            ->required(),
                        Forms\Components\TextInput::make('mail_from_name')
                            ->label('From Name')
                            ->default(config('app.name')),
                    ])->columns(2),

                Forms\Components\Section::make('Contact Form Settings')
                    ->schema([
                        Forms\Components\TextInput::make('receiver_email')
                            ->label('Receiver Email')
                            ->helperText('Where contact form submissions should be sent.')
                            ->email()
                            ->required(),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $settings = MailSetting::firstOrNew();
        $settings->fill($data);
        $settings->save();

        Notification::make() 
            ->success()
            ->title('Settings saved successfully')
            ->send();
    }
}
