<?php

namespace App\Filament\Resources\ProjectContactInfoResource\Pages;

use App\Filament\Resources\ProjectContactInfoResource;
use App\Filament\Resources\ProjectResource;
use App\Models\ProjectContactInfo;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProjectContactInfos extends ListRecords
{
    protected static string $resource = ProjectContactInfoResource::class;

    public function getBreadcrumbs(): array
    {
        return [
            ProjectResource::getUrl() => 'Projects',
            $this->getResource() => 'Project Contact Infos',
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->disabled(fn () => ProjectContactInfo::count() > 0)
                ->label(fn () => ProjectContactInfo::count() > 0 ? 'Contact Info Already Exists' : 'Create Contact Info'),
        ];
    }
}
