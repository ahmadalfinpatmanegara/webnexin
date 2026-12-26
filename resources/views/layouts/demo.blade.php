<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $portfolio?->title ?? 'Demo Interaktif' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 font-sans text-slate-900">
    <div class="flex items-center justify-between gap-4 bg-slate-900 px-4 py-2 text-xs text-slate-200">
        <span class="font-semibold">Mode Demo Interaktif</span>
        <span class="hidden sm:inline">Data tersimpan lokal di browser Anda (aman untuk dicoba)</span>
        <button type="button" class="rounded bg-slate-700 px-3 py-1 hover:bg-slate-600" @click="window.dispatchEvent(new CustomEvent('demo:reset'))">Reset Data Demo</button>
    </div>
    @yield('demo-content')
</body>
</html>
