<?php

namespace App\Filament\Resources\ProjectContactInfoResource\Pages;

use App\Filament\Resources\ProjectContactInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateProjectContactInfo extends CreateRecord
{
    protected static string $resource = ProjectContactInfoResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getCreatedNotificationTitle(): ?string
    {
        return 'Contact Info created successfully';
    }

    public static function canCreateAnother(): bool
    {
        return false;
    }
}
