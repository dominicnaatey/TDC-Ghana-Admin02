<div
    x-data="{ open: false }"
    x-on:session-expired-open.window="open = true"
    x-show="open"
    style="display: none;"
    class="fixed inset-0 z-[99999] flex items-center justify-center bg-gray-900/50 backdrop-blur-sm p-4"
    x-transition:enter="ease-out duration-300"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="ease-in duration-200"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
>
    <div 
        class="bg-white dark:bg-gray-900 rounded-xl shadow-2xl p-6 max-w-sm w-full text-center border border-gray-100 dark:border-gray-800"
        x-trap="open"
        x-transition:enter="ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
    >
        <div class="mb-5 flex justify-center">
            <div class="p-3 bg-amber-50 dark:bg-amber-900/20 rounded-full">
                <svg class="w-8 h-8 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        
        <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Session Expired</h3>
        <p class="text-gray-500 dark:text-gray-400 mb-6 text-sm leading-relaxed">
            Your session has expired due to inactivity. Please reload the page to verify your identity and continue.
        </p>

        <button 
            type="button" 
            onclick="window.location.reload()" 
            class="w-full inline-flex justify-center items-center px-4 py-2.5 bg-amber-600 hover:bg-amber-500 border border-transparent rounded-lg font-semibold text-sm text-white shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2"
        >
            Reload Page
        </button>
    </div>
</div>

<script>
    document.addEventListener('livewire:init', () => {
        Livewire.hook('request', ({ fail }) => {
            fail(({ status, preventDefault }) => {
                if (status === 419) {
                    preventDefault();
                    window.dispatchEvent(new CustomEvent('session-expired-open'));
                }
            })
        })
    })
</script>