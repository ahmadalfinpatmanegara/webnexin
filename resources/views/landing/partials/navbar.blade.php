<header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-40 border-b border-slate-200/80 bg-white/85 backdrop-blur-md">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-secondary">
            @if($logo = publicMediaUrl($settings->logo))<img src="{{ $logo }}" alt="{{ $settings->site_name }}" class="h-10 w-10 rounded-xl object-cover">@else<span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-lg text-white">{{ mb_substr($settings->site_name, 0, 1) }}</span>@endif
            <span>{{ $settings->site_name }}</span>
        </a>
        <nav class="hidden items-center gap-5 text-sm font-medium text-slate-600 md:flex">
            @if($settings->show_services)<a href="#layanan" class="hover:text-primary">Layanan</a>@endif
            @if($settings->show_pricing)<a href="#paket" class="hover:text-primary">Paket & Harga</a>@endif
            @if($settings->show_addons || $settings->show_calculator)<a href="#kalkulator" class="hover:text-primary">Estimasi</a>@endif
            @if($settings->show_process)<a href="#proses" class="hover:text-primary">Alur Kerja</a>@endif
            @if($settings->show_portfolio)<a href="#portofolio" class="hover:text-primary">Portofolio</a>@endif
            @if($settings->show_testimonials)<a href="#testimoni" class="hover:text-primary">Testimoni</a>@endif
            @if($settings->show_faq)<a href="#faq" class="hover:text-primary">FAQ</a>@endif
        </nav>
        <div class="flex items-center gap-3"><a href="#order" class="hidden rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white hover:bg-primary/90 sm:inline-flex">Pesan Sekarang</a><button type="button" class="md:hidden" @click="mobileMenuOpen = !mobileMenuOpen" aria-label="Menu"><svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg></button></div>
    </div>
    <div x-show="mobileMenuOpen" x-cloak class="border-t border-slate-200 bg-white px-4 py-4 md:hidden"><div class="flex flex-col gap-3">@foreach([['show_services','layanan','Layanan'],['show_pricing','paket','Paket & Harga'],['show_addons','kalkulator','Estimasi'],['show_process','proses','Alur Kerja'],['show_portfolio','portofolio','Portofolio'],['show_testimonials','testimoni','Testimoni'],['show_faq','faq','FAQ']] as $item) @if($settings->{$item[0]})<a @click="mobileMenuOpen = false" href="#{{ $item[1] }}" class="py-1">{{ $item[2] }}</a>@endif @endforeach<a @click="mobileMenuOpen = false" href="#order" class="rounded-lg bg-primary px-4 py-2 text-center font-semibold text-white">Pesan Sekarang</a></div></div>
</header>
