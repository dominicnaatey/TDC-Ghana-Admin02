<x-filament-panels::page>
    <div class="flex flex-col gap-4">
        {{-- Toolbar --}}
        <div class="flex justify-between items-center bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
            <div class="flex items-center gap-4">
                <x-filament::button
                    wire:click="toggleBulkSelectMode"
                    color="{{ $isBulkSelectMode ? 'primary' : 'gray' }}"
                >
                    {{ $isBulkSelectMode ? 'Cancel Selection' : 'Bulk Select' }}
                </x-filament::button>

                @if($isBulkSelectMode)
                    <span class="text-sm text-gray-600 dark:text-gray-400">
                        {{ count($selectedImages) }} selected
                    </span>
                @endif
            </div>

            @if($isBulkSelectMode && count($selectedImages) > 0)
                <x-filament::button
                    wire:click="mountAction('deleteSelected')"
                    color="danger"
                    icon="heroicon-o-trash"
                >
                    Delete Selected
                </x-filament::button>
            @endif
        </div>

        {{-- Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
            @forelse($images as $image)
                @php
                    $isSelected = in_array($image['path'], $selectedImages);
                @endphp
                <div 
                    @class([
                        'group relative aspect-square bg-gray-100 dark:bg-gray-800 rounded-lg overflow-hidden border transition-all duration-200 cursor-pointer',
                        'border-primary-500 ring-2 ring-primary-500 ring-offset-2 dark:ring-offset-gray-900' => $isSelected,
                        'border-gray-200 dark:border-gray-700 hover:border-primary-400' => !$isSelected,
                    ])
                    @if($isBulkSelectMode)
                        wire:click="toggleSelection('{{ $image['path'] }}')"
                    @else
                        wire:click="mountAction('openImage', { path: '{{ $image['path'] }}' })"
                    @endif
                >
                    <img 
                        src="{{ $image['url'] }}" 
                        alt="{{ $image['name'] }}" 
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                        loading="lazy"
                    >
                    
                    {{-- Selection Overlay --}}
                    @if($isBulkSelectMode)
                        <div class="absolute inset-0 bg-black/10 flex items-start justify-end p-2">
                            <div @class([
                                'w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors',
                                'bg-primary-500 border-primary-500' => $isSelected,
                                'bg-white/50 border-white hover:bg-white' => !$isSelected,
                            ])>
                                @if($isSelected)
                                    <x-heroicon-m-check class="w-4 h-4 text-white" />
                                @endif
                            </div>
                        </div>
                    @endif
                    
                    {{-- Hover Details (Only when not selecting) --}}
                    @if(!$isBulkSelectMode)
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-end p-3 pointer-events-none">
                            <p class="text-white text-xs truncate font-medium" title="{{ $image['name'] }}">
                                {{ $image['name'] }}
                            </p>
                            <span class="text-gray-300 text-[10px] mt-1">{{ $image['size'] }}</span>
                        </div>
                    @endif
                </div>
            @empty
                <div class="col-span-full flex flex-col items-center justify-center p-12 text-center text-gray-500 dark:text-gray-400">
                    <x-heroicon-o-photo class="w-12 h-12 mb-4 opacity-50" />
                    <p class="text-lg font-medium">No images found</p>
                    <p class="text-sm">Upload images via posts or projects to see them here.</p>
                </div>
            @endforelse
        </div>
    </div>
    
    <x-filament-actions::modals />
</x-filament-panels::page>
