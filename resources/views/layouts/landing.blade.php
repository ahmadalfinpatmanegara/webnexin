@php($settings = $settings ?? \App\Models\SiteSetting::current())
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $settings->meta_title ?: $settings->site_name)</title>
    <meta name="description" content="{{ $settings->meta_description ?: $settings->tagline }}">
    <meta property="og:title" content="{{ $settings->meta_title ?: $settings->site_name }}">
    <meta property="og:description" content="{{ $settings->meta_description ?: $settings->tagline }}">
    <meta property="og:type" content="website">
    @if($ogImage = publicMediaUrl($settings->og_image))<meta property="og:image" content="{{ $ogImage }}">@endif
    @if($favicon = publicMediaUrl($settings->favicon))<link rel="icon" href="{{ $favicon }}">@endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root { --color-primary: {{ sanitizeHexColor($settings->primary_color, '#2563eb') }}; --color-primary-rgb: {{ hexToRgbChannels($settings->primary_color, '#2563eb') }}; --color-secondary: {{ sanitizeHexColor($settings->secondary_color, '#0f172a') }}; --color-secondary-rgb: {{ hexToRgbChannels($settings->secondary_color, '#0f172a') }}; --color-accent: {{ sanitizeHexColor($settings->accent_color, '#06b6d4') }}; --color-accent-rgb: {{ hexToRgbChannels($settings->accent_color, '#06b6d4') }}; }
    </style>
</head>
<body class="bg-slate-50 font-sans text-slate-900 antialiased selection:bg-primary/20 selection:text-secondary">
    @yield('content')
</body>
</html>
