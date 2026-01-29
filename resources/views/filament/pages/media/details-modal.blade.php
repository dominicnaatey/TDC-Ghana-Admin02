@if($image)
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    {{-- Left Column: Image Preview --}}
    <div class="flex items-center justify-center bg-gray-100 dark:bg-gray-800 rounded-lg p-4 border border-gray-200 dark:border-gray-700">
        <img 
            src="{{ $image['url'] }}" 
            alt="{{ $image['name'] }}" 
            class="max-h-[60vh] object-contain shadow-sm rounded"
        >
    </div>

    {{-- Right Column: Details --}}
    <div class="flex flex-col gap-4">
        <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 break-all">
                {{ $image['name'] }}
            </h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                {{ $image['last_modified_formatted'] }}
            </p>
        </div>

        <dl class="space-y-4 text-sm">
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">File Type:</dt>
                <dd class="font-medium text-gray-900 dark:text-gray-100 uppercase">{{ $image['extension'] }}</dd>
            </div>
            
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">File Size:</dt>
                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $image['size'] }}</dd>
            </div>
            
            <div class="flex justify-between">
                <dt class="text-gray-500 dark:text-gray-400">Dimensions:</dt>
                <dd class="font-medium text-gray-900 dark:text-gray-100">{{ $image['dimensions'] }} pixels</dd>
            </div>
        </dl>

        <div class="mt-4 space-y-2">
            <label class="text-sm font-medium text-gray-700 dark:text-gray-300">File URL</label>
            <div class="flex gap-2">
                <input 
                    type="text" 
                    value="{{ $image['url'] }}" 
                    readonly 
                    class="flex-1 bg-gray-50 dark:bg-gray-800 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5"
                    onclick="this.select()"
                >
                <x-filament::button
                    color="gray"
                    icon="heroicon-o-clipboard"
                    onclick="navigator.clipboard.writeText('{{ $image['url'] }}'); $dispatch('notify', { title: 'URL copied to clipboard' })"
                >
                    Copy
                </x-filament::button>
            </div>
        </div>
        
        <div class="mt-auto pt-6 text-xs text-gray-400 dark:text-gray-500">
            Path: {{ $image['path'] }}
        </div>
    </div>
</div>
@else
    <div class="flex items-center justify-center h-64 text-gray-500">
        File not found or has been deleted.
    </div>
@endif
