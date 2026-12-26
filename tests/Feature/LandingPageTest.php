<?php

namespace Tests\Feature;

use App\Models\Addon;
use App\Models\Faq;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::flushCache();
    }

    public function test_landing_page_displays_active_content_and_hides_inactive_content(): void
    {
        SiteSetting::query()->create(SiteSetting::defaults());
        Service::query()->create(['title' => 'Aktif', 'description' => 'Desc', 'is_active' => true]);
        Service::query()->create(['title' => 'Tidak Aktif', 'description' => 'Desc', 'is_active' => false]);
        Package::query()->create(['name' => 'Paket Aktif', 'slug' => 'aktif', 'price' => 1000, 'is_active' => true]);
        Addon::query()->create(['name' => 'Add-on Aktif', 'price' => 1000, 'is_active' => true]);
        Portfolio::query()->create(['title' => 'Portofolio Aktif', 'slug' => 'aktif', 'category' => 'Web', 'summary' => 'Ringkasan', 'is_active' => true]);
        Testimonial::query()->create(['client_name' => 'Klien Aktif', 'role_or_company' => 'Perusahaan', 'content' => 'Bagus', 'is_active' => true]);
        Faq::query()->create(['question' => 'Pertanyaan aktif?', 'answer' => 'Jawaban', 'is_active' => true]);

        $response = $this->get('/');

        $response->assertOk()->assertSee('Webnexin')->assertSee('Aktif')->assertSee('Paket Aktif')->assertSee('Add-on Aktif')->assertSee('Portofolio Aktif')->assertSee('Klien Aktif')->assertSee('Pertanyaan aktif?')->assertDontSee('Tidak Aktif');
    }

    public function test_settings_cache_contains_attributes_only_and_invalid_color_uses_fallback(): void
    {
        $setting = SiteSetting::query()->create(array_merge(SiteSetting::defaults(), ['primary_color' => 'red;background:url(x)']));
        SiteSetting::flushCache();
        SiteSetting::current();

        $this->assertIsArray(Cache::get(SiteSetting::CACHE_KEY));
        $this->get('/')->assertSee('--color-primary: #2563eb');
    }
}
