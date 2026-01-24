<x-filament-panels::page>
    <div class="space-y-6">
        <x-filament-panels::form wire:submit="updateProfile"> 
            {{ $this->profileForm }}
            
            <div class="text-left px-4">
                <x-filament::button type="submit">
                    Save
                </x-filament::button>
            </div>
        </x-filament-panels::form>

        <x-filament-panels::form wire:submit="updatePassword">
            {{ $this->passwordForm }}

            <div class="text-left px-4">
                <x-filament::button type="submit">
                    Save
                </x-filament::button>
            </div>
        </x-filament-panels::form>
    </div>
</x-filament-panels::page>