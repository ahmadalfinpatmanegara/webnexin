@if($settings->show_portfolio && $portfolios->isNotEmpty())
<section id="portofolio" x-data="portfolioPreview()" @keydown.escape.window="closePreview()" class="bg-slate-50 py-20">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-secondary">{{ $settings->portfolio_title }}</h2>
        @if($settings->portfolio_subtitle)
            <p class="mt-3 text-slate-600">{{ $settings->portfolio_subtitle }}</p>
        @endif
        <div class="mt-6 flex flex-wrap gap-2">
            <button type="button" @click="activeCategory = 'Semua'" class="rounded-full border px-4 py-2 text-sm" :class="activeCategory === 'Semua' ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-200'">Semua</button>
            @foreach($portfolioCategories as $category)
                <button type="button" data-category="{{ $category }}" @click="activeCategory = $el.dataset.category" class="rounded-full border px-4 py-2 text-sm" :class="activeCategory === $el.dataset.category ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-200'">{{ $category }}</button>
            @endforeach
        </div>
        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach($portfolios as $portfolio)
                @php($hasDemo = \App\Http\Controllers\DemoController::hasDemo($portfolio->slug))
                <article data-category="{{ $portfolio->category }}" x-show="activeCategory === 'Semua' || activeCategory === $el.dataset.category" class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                    @if($image = publicMediaUrl($portfolio->thumbnail))
                        <img src="{{ $image }}" alt="{{ $portfolio->title }}" class="aspect-video w-full object-cover">
                    @else
                        <button type="button" @if($hasDemo) @click="openPreview('{{ route('demos.show', $portfolio->slug) }}', '{{ $portfolio->slug }}', '{{ $portfolio->title }}')" @endif class="block aspect-video w-full p-5 text-left {{ $hasDemo ? 'cursor-pointer' : 'cursor-default' }}">
                            @if($portfolio->slug === 'toko-kita')
                                <div class="h-full rounded-xl bg-emerald-50 p-4"><div class="flex justify-between text-xs font-bold text-emerald-800"><span>Kopi & Craft</span><span>🛒</span></div><div class="mt-3 h-5 rounded bg-white"></div><div class="mt-3 grid grid-cols-4 gap-2">@foreach(range(1, 4) as $item)<div class="h-16 rounded bg-amber-200"></div>@endforeach</div></div>
                            @elseif($portfolio->slug === 'sistem-custom')
                                <div class="flex h-full gap-3 rounded-xl bg-slate-100 p-4"><div class="w-1/5 rounded bg-indigo-800"></div><div class="flex-1"><div class="grid grid-cols-3 gap-2">@foreach(range(1, 3) as $item)<div class="h-8 rounded bg-indigo-200"></div>@endforeach</div><div class="mt-3 grid grid-cols-3 gap-2">@foreach(range(1, 3) as $item)<div class="h-20 rounded bg-white"></div>@endforeach</div></div></div>
                            @elseif($portfolio->category === 'Company Profile')
                                <div class="h-full rounded-xl bg-sky-50 p-5"><div class="h-12 rounded bg-slate-900"></div><div class="mt-4 grid grid-cols-3 gap-3">@foreach(range(1, 3) as $item)<div class="h-20 rounded bg-sky-200"></div>@endforeach</div></div>
                            @else
                                <div class="h-full rounded-xl bg-teal-50 p-5"><span class="rounded-full bg-cyan-200 px-2 py-1 text-xs">PROMO</span><div class="mt-4 h-8 w-3/4 rounded bg-teal-700"></div><div class="mt-3 h-4 w-1/2 rounded bg-teal-200"></div><div class="mt-5 h-9 w-28 rounded bg-coral-400 bg-orange-400"></div></div>
                            @endif
                        </button>
                    @endif
                    <div class="p-6"><div class="flex flex-wrap gap-2"><span class="rounded-full bg-slate-100 px-2 py-1 text-xs text-slate-600">{{ $portfolio->category }}</span>@if($portfolio->is_featured)<span class="rounded-full bg-primary/10 px-2 py-1 text-xs text-primary">Unggulan</span>@endif</div><h3 class="mt-4 text-xl font-bold text-secondary">{{ $portfolio->title }}</h3><p class="mt-3 text-sm leading-6 text-slate-600">{{ $portfolio->summary }}</p><div class="mt-5 flex items-center gap-4">@if($hasDemo)<button type="button" @click="openPreview('{{ route('demos.show', $portfolio->slug) }}', '{{ $portfolio->slug }}', '{{ $portfolio->title }}')" class="font-semibold text-primary">Coba Demo Interaktif</button><a href="{{ route('demos.show', $portfolio->slug) }}" target="_blank" rel="noopener noreferrer" class="text-sm text-slate-500">Tab Baru</a>@elseif($demo = safeExternalUrl($portfolio->demo_url))<a href="{{ $demo }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-primary">Lihat Demo</a>@else<span class="text-sm text-slate-400">Demo segera hadir</span>@endif</div></div>
                </article>
            @endforeach
        </div>
    </div>
    <div x-show="previewOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-3" @click.self="closePreview()">
        <div class="flex h-[92vh] w-full max-w-6xl flex-col overflow-hidden rounded-2xl bg-slate-100 shadow-2xl"><header class="flex items-center gap-3 border-b bg-white p-3"><div class="flex gap-1.5"><i class="h-3 w-3 rounded-full bg-red-400"></i><i class="h-3 w-3 rounded-full bg-yellow-400"></i><i class="h-3 w-3 rounded-full bg-green-400"></i></div><span class="flex-1 rounded bg-slate-100 px-3 py-1 text-xs text-slate-500" x-text="activeDemoUrl"></span><button @click="reloadPreview()" class="text-sm">Reload</button><a :href="activeDemoUrl" target="_blank" rel="noopener noreferrer" class="text-sm">Tab Baru</a><button @click="closePreview()" class="text-sm font-bold">Tutup</button></header><main class="flex flex-1 justify-center overflow-hidden bg-slate-200 p-3"><div class="h-full w-full overflow-hidden rounded-lg bg-white shadow transition-all" :class="viewportClass"><iframe :src="activeDemoUrl" sandbox="allow-scripts allow-same-origin allow-forms" class="h-full w-full bg-white"></iframe></div></main><footer class="flex flex-wrap items-center justify-between gap-3 bg-white p-3"><strong x-text="activeTitle"></strong><div class="flex gap-2"><button @click="viewport = 'desktop'" class="rounded border px-2 py-1 text-xs">Desktop</button><button @click="viewport = 'tablet'" class="rounded border px-2 py-1 text-xs">Tablet</button><button @click="viewport = 'mobile'" class="rounded border px-2 py-1 text-xs">Mobile</button><button @click="closePreview(); selectPackage(matchingPackageId(activeSlug))" class="rounded bg-primary px-3 py-2 text-xs font-bold text-white">Pesan Website Seperti Ini</button></div></footer></div>
    </div>
</section>
<script>
function portfolioPreview() {
    return { activeCategory: 'Semua', previewOpen: false, activeDemoUrl: '', activeSlug: '', activeTitle: '', viewport: 'desktop', get viewportClass() { return this.viewport === 'tablet' ? 'max-w-[768px]' : this.viewport === 'mobile' ? 'max-w-[390px]' : 'max-w-full'; }, openPreview(url, slug, title) { this.activeDemoUrl = url; this.activeSlug = slug; this.activeTitle = title; this.previewOpen = true; document.body.classList.add('overflow-hidden'); }, closePreview() { this.previewOpen = false; this.activeDemoUrl = ''; document.body.classList.remove('overflow-hidden'); }, reloadPreview() { this.activeDemoUrl = this.activeDemoUrl.split('?')[0] + '?r=' + Date.now(); }, matchingPackageId(slug) { const map = { 'toko-kita': 'toko-online-web-app', 'sistem-custom': 'toko-online-web-app', 'bisnis-pro': 'company-profile', 'promo-digital': 'landing-page' }; const packageItem = window.__webnexinLandingConfig?.packages?.find((item) => item.name.toLowerCase().replaceAll(' ', '-') === map[slug] || item.name.toLowerCase().includes(slug === 'bisnis-pro' ? 'company' : slug === 'promo-digital' ? 'landing' : 'toko')); return packageItem?.id || ''; } };
}
</script>
@endif
