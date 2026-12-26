<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

#[Fillable(['site_name', 'tagline', 'logo', 'favicon', 'primary_color', 'secondary_color', 'accent_color', 'hero_badge', 'hero_title', 'hero_subtitle', 'hero_cta_text', 'hero_cta_secondary_text', 'hero_image', 'show_services', 'show_pricing', 'show_addons', 'show_calculator', 'show_process', 'show_portfolio', 'show_testimonials', 'show_faq', 'services_title', 'services_subtitle', 'pricing_title', 'pricing_subtitle', 'addons_title', 'addons_subtitle', 'process_title', 'process_subtitle', 'portfolio_title', 'portfolio_subtitle', 'testimonial_title', 'testimonial_subtitle', 'faq_title', 'faq_subtitle', 'order_title', 'order_subtitle', 'whatsapp_number', 'email', 'address', 'working_hours', 'instagram_url', 'tiktok_url', 'linkedin_url', 'github_url', 'wa_message_template', 'footer_text', 'meta_title', 'meta_description', 'og_image'])]
class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings';

    protected function casts(): array
    {
        return array_fill_keys(['show_services', 'show_pricing', 'show_addons', 'show_calculator', 'show_process', 'show_portfolio', 'show_testimonials', 'show_faq'], 'boolean');
    }

    public static function defaults(): array
    {
        return ['site_name' => 'Webnexin', 'tagline' => 'Partner Digital untuk Website Bisnis yang Cepat, Modern & Siap Berkembang', 'primary_color' => '#2563eb', 'secondary_color' => '#0f172a', 'accent_color' => '#06b6d4', 'hero_badge' => 'Jasa Pembuatan Website Profesional', 'hero_title' => 'Bangun Website Bisnis yang Menarik Klien & Mudah Dikelola', 'hero_subtitle' => 'Solusi website company profile, landing page, hingga web app custom dengan panel admin dinamis untuk mengatur harga, fitur, dan konten kapan saja.', 'hero_cta_text' => 'Lihat Paket & Harga', 'hero_cta_secondary_text' => 'Hitung Estimasi', 'show_services' => true, 'show_pricing' => true, 'show_addons' => true, 'show_calculator' => true, 'show_process' => true, 'show_portfolio' => true, 'show_testimonials' => true, 'show_faq' => true, 'services_title' => 'Layanan yang Kami Sediakan', 'services_subtitle' => 'Fondasi digital untuk membantu bisnis tumbuh lebih cepat.', 'pricing_title' => 'Paket Website Transparan', 'pricing_subtitle' => 'Pilih paket yang sesuai dengan kebutuhan bisnis Anda.', 'addons_title' => 'Tambahkan Fitur Sesuai Kebutuhan', 'addons_subtitle' => 'Perlu fitur tambahan? Sesuaikan website Anda dengan mudah.', 'process_title' => 'Proses Kerja yang Terarah', 'process_subtitle' => 'Dari konsultasi hingga website siap digunakan.', 'portfolio_title' => 'Karya yang Pernah Kami Kerjakan', 'portfolio_subtitle' => 'Lihat beberapa proyek digital yang kami bangun.', 'testimonial_title' => 'Apa Kata Klien Kami', 'testimonial_subtitle' => 'Pengalaman nyata dari klien yang berkembang bersama kami.', 'faq_title' => 'Pertanyaan yang Sering Diajukan', 'faq_subtitle' => 'Temukan jawaban sebelum memulai proyek Anda.', 'order_title' => 'Mulai Proyek Website Anda', 'order_subtitle' => 'Ceritakan kebutuhan Anda, kami bantu siapkan solusinya.', 'whatsapp_number' => '6281234567890', 'email' => 'halo@webnexin.test', 'address' => 'Indonesia (Layanan Seluruh Kota / Remote)', 'working_hours' => 'Senin–Sabtu, 09.00–17.00 WIB', 'wa_message_template' => "Halo, saya ingin konsultasi pemesanan website.\n\nKode Order: {order_code}\nNama: {client_name}\nBisnis/Usaha: {business_name}\nPaket: {package_name}\nAdd-on: {addons_list}\nEstimasi Total: {total_price}\nCatatan: {notes}", 'footer_text' => '© 2026 Webnexin. Jasa Pembuatan Website Profesional.', 'meta_title' => 'Webnexin — Jasa Pembuatan Website Profesional & Dinamis', 'meta_description' => 'Jasa pembuatan website landing page, company profile, toko online, dan web app custom dengan panel admin dinamis dan harga transparan.', 'logo' => null, 'favicon' => null, 'hero_image' => null, 'instagram_url' => null, 'tiktok_url' => null, 'linkedin_url' => null, 'github_url' => null, 'og_image' => null];
    }

    public static function current(): self
    {
        $cached = Cache::get(self::CACHE_KEY);
        if (is_array($cached) && $cached !== []) {
            $model = new self;
            $model->forceFill(array_merge(self::defaults(), $cached));
            $model->exists = isset($cached['id']);
            $model->syncOriginal();

            return $model;
        }
        if (! Schema::hasTable('site_settings')) {
            return new self(self::defaults());
        }
        $record = self::query()->first();
        if ($record === null) {
            return new self(self::defaults());
        }
        Cache::forever(self::CACHE_KEY, $record->getAttributes());

        return $record;
    }

    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    protected static function booted(): void
    {
        static::saved(fn () => self::flushCache());
        static::deleted(fn () => self::flushCache());
    }
}
