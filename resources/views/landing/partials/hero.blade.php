<section class="relative overflow-hidden bg-white"><div class="absolute -left-24 top-12 h-72 w-72 rounded-full bg-primary/10 blur-3xl"></div><div class="absolute right-0 top-0 h-80 w-80 rounded-full bg-accent/10 blur-3xl"></div><div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-28"><div class="lg:col-span-7">@if($settings->hero_badge)<span class="inline-flex rounded-full bg-primary/10 px-3 py-1 text-sm font-semibold text-primary">{{ $settings->hero_badge }}</span>@endif<h1 class="mt-5 text-4xl font-extrabold tracking-tight text-secondary sm:text-5xl lg:text-6xl">{{ $settings->hero_title }}</h1>@if($settings->hero_subtitle)<p class="mt-6 max-w-2xl text-lg leading-8 text-slate-600">{{ $settings->hero_subtitle }}</p>@endif<div class="mt-8 flex flex-wrap gap-3"><a href="{{ $settings->show_pricing ? '#paket' : '#order' }}" class="rounded-xl bg-primary px-6 py-3 font-semibold text-white shadow-lg shadow-primary/20 hover:bg-primary/90">{{ $settings->hero_cta_text ?: 'Lihat Paket' }}</a>@if($settings->hero_cta_secondary_text)<a href="{{ ($settings->show_calculator || $settings->show_addons) ? '#kalkulator' : '#order' }}" class="rounded-xl border border-slate-300 bg-white px-6 py-3 font-semibold text-secondary hover:border-primary hover:text-primary">{{ $settings->hero_cta_secondary_text }}</a>@endif</div><div class="mt-8 flex flex-wrap gap-6 text-sm text-slate-500">@if($packages->count() > 0)<span><strong class="text-secondary">{{ $packages->count() }}</strong> paket tersedia</span>@endif @if($portfolios->count() > 0)<span><strong class="text-secondary">{{ $portfolios->count() }}</strong> portofolio</span>@endif @if($settings->working_hours)<span>{{ $settings->working_hours }}</span>@endif</div></div><div class="lg:col-span-5">@if($image = publicMediaUrl($settings->hero_image))<img src="{{ $image }}" alt="{{ $settings->hero_title }}" class="w-full rounded-2xl object-cover shadow-2xl">@else<div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-2xl">
    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
        <div class="flex gap-2" aria-hidden="true">
            <span class="h-3 w-3 rounded-full bg-red-300"></span>
            <span class="h-3 w-3 rounded-full bg-yellow-300"></span>
            <span class="h-3 w-3 rounded-full bg-green-300"></span>
        </div>
        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">Status aktif</span>
    </div>
    <div class="mt-5 flex items-center justify-between rounded-xl bg-slate-50 px-3 py-2">
        <div class="h-2.5 w-24 rounded-full bg-slate-300"></div>
        <div class="flex gap-2"><span class="h-2.5 w-2.5 rounded-full bg-primary"></span><span class="h-2.5 w-2.5 rounded-full bg-accent"></span></div>
    </div>
    <div class="mt-5 grid grid-cols-3 gap-3">
        <div class="rounded-xl bg-primary/10 p-3"><div class="h-2 w-10 rounded bg-primary/40"></div><div class="mt-4 h-3 w-14 rounded bg-primary"></div></div>
        <div class="rounded-xl bg-accent/10 p-3"><div class="h-2 w-10 rounded bg-accent/50"></div><div class="mt-4 h-3 w-12 rounded bg-accent"></div></div>
        <div class="rounded-xl bg-slate-100 p-3"><div class="h-2 w-10 rounded bg-slate-300"></div><div class="mt-4 h-3 w-14 rounded bg-slate-500"></div></div>
    </div>
    <div class="mt-5 rounded-xl border border-slate-100 p-4">
        <div class="flex h-24 items-end gap-2" aria-label="Mini chart">
            <span class="h-8 flex-1 rounded-t bg-primary/40"></span><span class="h-14 flex-1 rounded-t bg-primary/60"></span><span class="h-10 flex-1 rounded-t bg-accent/60"></span><span class="h-20 flex-1 rounded-t bg-primary"></span><span class="h-16 flex-1 rounded-t bg-accent"></span>
        </div>
    </div>
    @if($settings->show_portfolio)
        <a href="#portofolio" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white">Live Demo <span aria-hidden="true">→</span></a>
    @endif
</div>@endif</div></div></section>
