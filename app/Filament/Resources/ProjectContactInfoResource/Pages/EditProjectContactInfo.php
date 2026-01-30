<?php

namespace App\Filament\Resources\ProjectContactInfoResource\Pages;

use App\Filament\Resources\ProjectContactInfoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProjectContactInfo extends EditRecord
{
    protected static string $resource = ProjectContactInfoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Contact Info updated successfully';
    }
}
