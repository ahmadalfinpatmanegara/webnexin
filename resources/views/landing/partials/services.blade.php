@if($settings->show_services && $services->isNotEmpty())
<section id="layanan" class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
            <h2 class="text-3xl font-bold text-secondary">{{ $settings->services_title }}</h2>
            @if($settings->services_subtitle)
                <p class="mt-3 text-slate-600">{{ $settings->services_subtitle }}</p>
            @endif
        </div>
        <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($services as $service)
                <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-primary/10 text-primary">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ match($service->icon) {
                                'bolt' => 'M13 2L4 14h6l-1 8 9-12h-6l1-8z',
                                'shield' => 'M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4z',
                                'device' => 'M5 3h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V5a2 2 0 012-2z',
                                'chart' => 'M4 19V5m0 14h16M8 16v-3m4 3V8m4 8v-5',
                                'code' => 'M8 9l-3 3 3 3m8-6l3 3-3 3m-3-8l-2 10',
                                'sparkles' => 'M12 3l1.5 5.5L19 10l-5.5 1.5L12 17l-1.5-5.5L5 10l5.5-1.5L12 3z',
                                'headset' => 'M4 13a8 8 0 0116 0v5m-16-5v4a2 2 0 002 2h2v-6H6m12 0v4a2 2 0 01-2 2h-2v-6h4',
                                'globe' => 'M12 3a9 9 0 100 18 9 9 0 000-18zm0 0c2 2.5 2 15.5 0 18m-8-9h16',
                                default => 'M12 3v18m9-9H3',
                            } }}"></path>
                        </svg>
                    </div>
                    <h3 class="mt-5 font-bold text-secondary">{{ $service->title }}</h3>
                    <p class="mt-2 text-sm leading-6 text-slate-600">{{ $service->description }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif
