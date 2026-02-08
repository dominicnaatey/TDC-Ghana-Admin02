<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page Expired</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, "Noto Sans", sans-serif; }
    </style>
</head>
<body class="antialiased bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="max-w-md w-full bg-white shadow-xl rounded-2xl p-8 text-center border border-gray-100">
        <div class="mb-6 flex justify-center">
            <div class="p-4 bg-amber-50 rounded-full">
                <svg class="w-10 h-10 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
        <h2 class="text-2xl font-bold text-gray-900 mb-3">Page Expired</h2>
        <p class="text-gray-500 mb-8 leading-relaxed">Your session has expired due to inactivity. Don't worry, simply reload the page to restore your session and continue where you left off.</p>
        <button onclick="window.location.reload()" class="w-full bg-amber-600 hover:bg-amber-700 text-white font-semibold py-3 px-6 rounded-xl transition duration-200 shadow-lg shadow-amber-600/20 transform hover:-translate-y-0.5">
            Reload Page
        </button>
    </div>
</body>
</html>
