<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Tema Development Corporation leads Ghana's transformation through innovative housing projects, strategic land development, and essential infrastructure that creates thriving communities.">

        <title inertia>TDC Ghana Ltd - Building Ghana's Future Together</title>

        <link rel="icon" href="/tdc_logo.ico">
        <link rel="shortcut icon" href="/tdc_logo.ico">
        <link rel="apple-touch-icon" href="/tdc_logo.ico">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- Google Analytics -->
        @php
            $analyticsSettings = \Illuminate\Support\Facades\Cache::remember('app_analytics_settings', 3600, function () {
                if (\Illuminate\Support\Facades\Schema::hasTable('analytics_settings')) {
                    return \App\Models\AnalyticsSetting::first();
                }
                return null;
            });
        @endphp
        @if($analyticsSettings && $analyticsSettings->measurement_id)
            <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analyticsSettings->measurement_id }}"></script>
            <script>
                window.dataLayer = window.dataLayer || [];
                function gtag(){dataLayer.push(arguments);}
                gtag('js', new Date());

                gtag('config', '{{ $analyticsSettings->measurement_id }}');
            </script>
        @endif

        <!-- Scripts -->
        <script>
            window.ASSET_URL = "{{ asset('') }}";
        </script>
        @routes
        @viteReactRefresh
        @vite(['resources/js/app.tsx'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
