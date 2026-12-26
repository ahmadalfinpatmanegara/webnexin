<?php

namespace Tests\Feature;

use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DemoRoutesTest extends TestCase
{
    use RefreshDatabase;

    private function seedLandingContent(): void
    {
        SiteSetting::query()->create(SiteSetting::defaults());
        $services = [
            ['Desain Responsif & Modern', 'device', 'Tampilan rapi dan nyaman diakses di ponsel, tablet, hingga layar desktop dengan navigasi yang jelas.'],
            ['Cepat & SEO-Friendly', 'bolt', 'Aset ringan, struktur HTML semantik, dan meta dinamis agar website cepat dibuka serta mudah ditemukan di mesin pencari.'],
            ['Panel Admin Fleksibel', 'code', 'Kelola teks, warna tema, harga paket, portofolio, testimoni, hingga FAQ langsung dari dashboard tanpa menyentuh kode.'],
            ['Dukungan & Garansi Teknis', 'headset', 'Pendampingan pasca peluncuran, perbaikan bug sesuai masa garansi, dan konsultasi pengembangan fitur lanjutan.'],
        ];
        foreach ($services as $index => [$title, $icon, $description]) {
            Service::query()->create(['title' => $title, 'icon' => $icon, 'description' => $description, 'is_active' => true, 'sort_order' => $index]);
        }
        foreach ([['bisnis-pro', 'Company Profile'], ['toko-kita', 'Toko Online'], ['promo-digital', 'Landing Page'], ['sistem-custom', 'Web App']] as $index => [$slug, $category]) {
            Portfolio::query()->create(['title' => $slug, 'slug' => $slug, 'category' => $category, 'summary' => 'Demo', 'is_active' => true, 'sort_order' => $index]);
        }
    }

    public function test_all_demo_routes_return_secure_noindex_pages(): void
    {
        foreach (['bisnis-pro', 'toko-kita', 'promo-digital', 'sistem-custom'] as $slug) {
            $this->get('/demo/'.$slug)->assertOk()->assertHeader('X-Frame-Options', 'SAMEORIGIN')->assertHeader('Content-Security-Policy', "frame-ancestors 'self'")->assertSee('noindex');
        }
    }

    public function test_invalid_demo_routes_return_not_found(): void
    {
        $this->get('/demo/tidak-ada')->assertNotFound();
        $this->get('/demo/..%2F..%2Fetc')->assertNotFound();
        $this->get('/demo/INVALID_SLUG')->assertNotFound();
    }

    public function test_landing_page_links_to_all_interactive_demos(): void
    {
        $this->seedLandingContent();
        $this->get('/')->assertOk()->assertSee('Coba Demo Interaktif')->assertSee('/demo/bisnis-pro')->assertSee('/demo/toko-kita')->assertSee('/demo/promo-digital')->assertSee('/demo/sistem-custom');
    }

    public function test_landing_page_renders_unique_service_descriptions_and_svg_icons(): void
    {
        $this->seedLandingContent();
        $response = $this->get('/');
        $response->assertOk()->assertSee('id="layanan"', false)->assertSee('<svg', false);
        foreach (['Tampilan rapi dan nyaman', 'Aset ringan, struktur HTML semantik', 'Kelola teks, warna tema', 'Pendampingan pasca peluncuran'] as $description) {
            $response->assertSee($description);
        }
    }
}
