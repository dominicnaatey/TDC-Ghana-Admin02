<?php

namespace App\Filament\Resources\ProjectResource\Pages;

use App\Filament\Resources\ProjectContactInfoResource;
use App\Filament\Resources\ProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjects extends ListRecords
{
    protected static string $resource = ProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('contact_info')
                ->label('Contact Info')
                ->icon('heroicon-o-phone')
                ->url(ProjectContactInfoResource::getUrl('index')),
            Actions\CreateAction::make(),
        ];
    }
}
