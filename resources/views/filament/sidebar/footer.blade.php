<div class="mt-auto border-t border-gray-200 dark:border-white/10 pt-4 space-y-1 pb-4 px-6">
    <a href="{{ \App\Filament\Pages\Profile::getUrl() }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/5 text-gray-700 dark:text-gray-200 transition group">
        <x-heroicon-o-user class="w-5 h-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500 dark:group-hover:text-gray-400" />
        <span class="font-medium text-sm">Profile</span>
    </a>
    <a href="{{ route('filament.admin.auth.logout.get') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-white/5 text-gray-700 dark:text-gray-200 transition group">
        <x-heroicon-o-arrow-left-start-on-rectangle class="w-5 h-5 text-gray-400 group-hover:text-gray-500 dark:text-gray-500 dark:group-hover:text-gray-400" />
        <span class="font-medium text-sm">Log Out</span>
    </a>
</div>