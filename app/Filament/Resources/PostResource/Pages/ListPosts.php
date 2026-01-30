<?php

namespace App\Filament\Resources\PostResource\Pages;

use App\Filament\Resources\CategoryResource;
use App\Filament\Resources\PostResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('categories')
                ->label('Categories')
                ->icon('heroicon-o-tag')
                ->url(CategoryResource::getUrl('index')),
            Actions\CreateAction::make(),
        ];
    }
}
