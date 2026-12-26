@extends('layouts.landing')

@php
    $landingConfig = [
        'packages' => $packages->map(fn ($p): array => ['id' => (string) (int) $p->id, 'name' => $p->name, 'effective_price' => (int) $p->effective_price, 'original_price' => (int) $p->price, 'has_discount' => (bool) $p->has_discount, 'discount_percentage' => (int) $p->discount_percentage, 'delivery_estimate' => (string) $p->delivery_estimate])->values(),
        'addons' => $addons->map(fn ($a): array => ['id' => (string) (int) $a->id, 'name' => $a->name, 'price' => (int) $a->price, 'category' => $a->category ?: 'Lainnya'])->values(),
        'initialPackageId' => (string) old('package_id', ''),
        'initialAddonIds' => array_values(array_map('strval', is_array(old('addon_ids')) ? old('addon_ids') : [])),
    ];
@endphp

@section('content')
    <script>
        window.__webnexinLandingConfig = @js($landingConfig);
        window.webnexinLanding = function () {
            const config = window.__webnexinLandingConfig || {};
            return {
                selectedPackageId: String(config.initialPackageId ?? ''),
                selectedAddonIds: Array.isArray(config.initialAddonIds) ? config.initialAddonIds.map(String) : [],
                packages: Array.isArray(config.packages) ? config.packages : [],
                addons: Array.isArray(config.addons) ? config.addons : [],
                selectPackage(id) { this.selectedPackageId = String(id ?? ''); document.getElementById('order')?.scrollIntoView({ behavior: 'smooth', block: 'start' }); },
                toggleAddon(id) { const key = String(id); const idx = this.selectedAddonIds.indexOf(key); idx === -1 ? this.selectedAddonIds.push(key) : this.selectedAddonIds.splice(idx, 1); },
                hasAddon(id) { return this.selectedAddonIds.includes(String(id)); },
                selectedPackage() { return this.selectedPackageId ? this.packages.find((pkg) => String(pkg.id) === this.selectedPackageId) || null : null; },
                selectedAddonsList() { return this.addons.filter((addon) => this.selectedAddonIds.includes(String(addon.id))); },
                estimatedTotal() { return (Number(this.selectedPackage()?.effective_price) || 0) + this.selectedAddonsList().reduce((sum, addon) => sum + (Number(addon.price) || 0), 0); },
                formatRupiahJs(val) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(val) || 0); },
            };
        };
    </script>
    <div class="flex min-h-screen flex-col" x-data="webnexinLanding()">
        @include('landing.partials.navbar')
        <main class="flex-1">
            @include('landing.partials.hero')
            @include('landing.partials.services')
            @include('landing.partials.pricing')
            @include('landing.partials.calculator')
            @include('landing.partials.process')
            @include('landing.partials.portfolio')
            @include('landing.partials.testimonials')
            @include('landing.partials.faq')
            @include('landing.partials.order-form')
        </main>
        @include('landing.partials.footer')
    </div>
@endsection
