<?php

namespace App\Filament\Widgets;

use App\Models\GalleryImage;
use App\Models\Post;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Posts', Post::count())
                ->description('All published and unpublished posts')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
            Stat::make('Total Projects', Project::count())
                ->description('Portfolio projects')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('success'),
            Stat::make('Gallery Images', GalleryImage::count())
                ->description('Images in gallery')
                ->descriptionIcon('heroicon-m-photo')
                ->color('warning'),
        ];
    }
}