<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'light') == 'dark'])>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ business_config('business_name', config('app.name', 'Invexa')) }}</title>

    @php
        $favicon = business_config('favicon_url');
        if ($favicon && !str_starts_with($favicon, 'http')) {
            $favicon = '/storage/' . $favicon;
        }
        $cssVars = '';
        foreach (config('branding.colors.css_vars', []) as $key => $data) {
            $value = $data['key'] ? business_config($data['key'], $data['default']) : $data['default'];
            $cssVars .= "            {$key}: {$value};\n";
        }
        $fontPrimary = business_config('font_primary', config('branding.fonts.primary', 'Instrument Sans'));
        $fontSecondary = business_config('font_secondary', config('branding.fonts.secondary', 'Roboto'));
    @endphp

    <link rel="icon" href="{{ $favicon ?: '/favicon.ico' }}" sizes="any">
    @if(!$favicon)
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    @endif

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    <style>
        :root {
            {!! $cssVars !!}
            --font-primary: "{{ $fontPrimary }}", sans-serif;
            --font-secondary: "{{ $fontSecondary }}", sans-serif;
        }
    </style>

    <script>
        (function() {
            try {
                var d = {{ config('branding.theme.dark_mode', false) ? 'true' : 'false' }};
                var t = localStorage.getItem('theme');
                if (t === 'dark' || (!t && d)) { document.documentElement.classList.add('dark'); }
                else { document.documentElement.classList.remove('dark'); }
            } catch(e) {}
        })();
    </script>
    <script>window.appName = "{{ business_config('business_name', config('app.name', 'Invexa')) }}";</script>

    @routes
    @vite(['resources/js/app.ts'])
    @inertiaHead
</head>
<body class="font-sans antialiased">
    @inertia
</body>
</html>
