<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Notifications\Notification;
use Filament\Support\Enums\MaxWidth;

class Media extends Page implements HasActions
{
    use InteractsWithActions;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static string $view = 'filament.pages.media';
    protected static ?string $navigationLabel = 'Media Library';
    protected static ?string $title = 'Media Library';
    protected static ?int $navigationSort = 3;

    public array $images = [];
    public array $selectedImages = [];
    public bool $isBulkSelectMode = false;

    public function mount(): void
    {
        $this->loadImages();
    }

    public function loadImages(): void
    {
        $disk = Storage::disk('public');
        // Get all files recursively
        $files = $disk->allFiles();
        
        $imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
        
        $this->images = collect($files)
            ->filter(function ($file) use ($imageExtensions) {
                $extension = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                return in_array($extension, $imageExtensions);
            })
            ->map(function ($file) use ($disk) {
                return $this->getImageDetails($file);
            })
            ->filter()
            ->sortByDesc('last_modified')
            ->values()
            ->all();
    }

    protected function getImageDetails($path): ?array
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($path)) {
            return null;
        }

        $fullPath = $disk->path($path);
        $dimensions = @getimagesize($fullPath);

        return [
            'path' => $path,
            'url' => $disk->url($path),
            'name' => basename($path),
            'extension' => pathinfo($path, PATHINFO_EXTENSION),
            'size' => $this->formatSize($disk->size($path)),
            'last_modified' => $disk->lastModified($path),
            'last_modified_formatted' => date('F j, Y, g:i a', $disk->lastModified($path)),
            'dimensions' => $dimensions ? $dimensions[0] . ' x ' . $dimensions[1] : 'N/A',
            'mime_type' => $disk->mimeType($path),
        ];
    }

    protected function formatSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    public function toggleBulkSelectMode(): void
    {
        $this->isBulkSelectMode = !$this->isBulkSelectMode;
        $this->selectedImages = [];
    }

    public function toggleSelection($path): void
    {
        if (in_array($path, $this->selectedImages)) {
            $this->selectedImages = array_diff($this->selectedImages, [$path]);
        } else {
            $this->selectedImages[] = $path;
        }
    }

    public function deleteSelected(): void
    {
        if (empty($this->selectedImages)) {
            return;
        }

        $count = count($this->selectedImages);
        Storage::disk('public')->delete($this->selectedImages);
        
        $this->selectedImages = [];
        $this->isBulkSelectMode = false;
        $this->loadImages();

        Notification::make()
            ->title("{$count} images deleted successfully")
            ->success()
            ->send();
    }

    public function deleteSingleImage($path): void
    {
        Storage::disk('public')->delete($path);
        $this->loadImages();
        
        Notification::make()
            ->title('Image deleted successfully')
            ->success()
            ->send();
            
        // Close the modal by dispatching the close-modal event
        $this->dispatch('close-modal', id: 'openImage');
    }

    public function deleteSelectedAction(): Action
    {
        return Action::make('deleteSelected')
            ->label('Delete Selected')
            ->color('danger')
            ->icon('heroicon-o-trash')
            ->requiresConfirmation()
            ->modalHeading('Delete Selected Images')
            ->modalDescription(fn () => 'Are you sure you want to delete ' . count($this->selectedImages) . ' images? This action cannot be undone.')
            ->modalSubmitActionLabel('Yes, delete them')
            ->action(fn () => $this->deleteSelected());
    }

    public function openImageAction(): Action
    {
        return Action::make('openImage')
            ->label('Image Details')
            ->modalContent(fn (array $arguments) => view('filament.pages.media.details-modal', [
                'image' => $this->getImageDetails($arguments['path'])
            ]))
            ->modalSubmitAction(false)
            ->modalCancelAction(false)
            ->modalWidth(MaxWidth::FiveExtraLarge)
            ->extraModalFooterActions(fn (array $arguments) => [
                Action::make('delete')
                    ->label('Delete Permanently')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->action(fn () => $this->deleteSingleImage($arguments['path'])),
                Action::make('close')
                    ->label('Close')
                    ->color('gray')
                    ->action(fn () => $this->dispatch('close-modal', id: 'openImage')),
            ]);
    }
}
