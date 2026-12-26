<?php

namespace Database\Seeders;

use App\Models\Addon;
use App\Models\Faq;
use App\Models\Package;
use App\Models\PackageFeature;
use App\Models\Portfolio;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! SiteSetting::query()->exists()) {
            SiteSetting::query()->create(SiteSetting::defaults());
        }
        foreach ([
            ['Desain Responsif & Modern', 'device', 'Tampilan rapi dan nyaman diakses di ponsel, tablet, hingga layar desktop dengan navigasi yang jelas.'],
            ['Cepat & SEO-Friendly', 'bolt', 'Aset ringan, struktur HTML semantik, dan meta dinamis agar website cepat dibuka serta mudah ditemukan di mesin pencari.'],
            ['Panel Admin Fleksibel', 'code', 'Kelola teks, warna tema, harga paket, portofolio, testimoni, hingga FAQ langsung dari dashboard tanpa menyentuh kode.'],
            ['Dukungan & Garansi Teknis', 'headset', 'Pendampingan pasca peluncuran, perbaikan bug sesuai masa garansi, dan konsultasi pengembangan fitur lanjutan.'],
        ] as $i => [$title, $icon, $description]) {
            Service::query()->updateOrCreate(['title' => $title], ['description' => $description, 'icon' => $icon, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach ([['01', 'Konsultasi & Riset'], ['02', 'Desain & Struktur'], ['03', 'Pengembangan & Uji Coba'], ['04', 'Peluncuran & Pendampingan']] as $i => [$number,$title]) {
            ProcessStep::query()->updateOrCreate(['step_number' => $number], ['title' => $title, 'description' => 'Proses terarah dan transparan dari awal hingga selesai.', 'is_active' => true, 'sort_order' => $i]);
        }
        $packages = [
            ['Landing Page', 'landing-page', 1500000, null, false, null, '3–5 Hari Kerja', 6],
            ['Company Profile', 'company-profile', 3500000, 2800000, true, 'Terlaris', '7–10 Hari Kerja', 7],
            ['Toko Online / Web App', 'toko-online-web-app', 7500000, 6500000, false, 'Lengkap', '14–21 Hari Kerja', 7],
        ];
        foreach ($packages as $i => [$name,$slug,$price,$discount,$popular,$badge,$delivery,$count]) {
            $package = Package::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'price' => $price, 'discount_price' => $discount, 'billing_label' => 'Sekali Bayar', 'delivery_estimate' => $delivery, 'badge_text' => $badge, 'is_popular' => $popular, 'is_active' => true, 'sort_order' => $i]);
            for ($n = 1; $n <= $count; $n++) {
                PackageFeature::query()->updateOrCreate(['package_id' => $package->id, 'label' => 'Fitur '.$n], ['is_included' => $n % 3 !== 0, 'note' => $n % 3 === 0 ? 'Tersedia sebagai add-on' : null, 'sort_order' => $n - 1]);
            }
        }
        foreach ([['Integrasi Payment Gateway', 'Fitur', 750000], ['Optimasi SEO Lanjutan', 'SEO & Maintenance', 500000], ['Fitur Multi-Bahasa', 'Fitur', 600000], ['Maintenance Bulanan', 'SEO & Maintenance', 350000], ['Copywriting Profesional', 'Konten', 450000]] as $i => [$name,$category,$price]) {
            Addon::query()->updateOrCreate(['name' => $name], ['description' => 'Layanan tambahan untuk website.', 'category' => $category, 'price' => $price, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach ([
            ['bisnis-pro', 'Profil Bisnis Modern', 'Company Profile', 'Website profil perusahaan dengan struktur layanan yang jelas.', ['Laravel', 'Tailwind CSS', 'Alpine.js'], true],
            ['toko-kita', 'Toko Online Praktis', 'Toko Online', 'Etalase produk dengan alur belanja sederhana untuk UMKM.', ['Laravel', 'Tailwind CSS', 'Alpine.js', 'MySQL'], true],
            ['promo-digital', 'Landing Page Konversi', 'Landing Page', 'Landing page kampanye dengan fokus pada CTA dan lead generation.', ['Blade', 'Tailwind CSS', 'Alpine.js'], false],
            ['sistem-custom', 'Web App Internal', 'Web App', 'Dashboard internal untuk memantau tugas dan aktivitas tim.', ['Laravel', 'FilamentPHP', 'Tailwind CSS'], false],
        ] as $i => [$slug,$title,$category,$summary,$techStack,$featured]) {
            Portfolio::query()->updateOrCreate(['slug' => $slug], ['title' => $title, 'category' => $category, 'summary' => $summary, 'tech_stack' => $techStack, 'is_featured' => $featured, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach ([['Andi Pratama', 'Pemilik UMKM', 5], ['Sari Wijaya', 'Founder Startup', 5], ['Budi Santoso', 'Manajer Perusahaan', 4]] as $i => [$name,$role,$rating]) {
            Testimonial::query()->updateOrCreate(['client_name' => $name, 'role_or_company' => $role], ['content' => 'Websitenya profesional, cepat, dan mudah dikelola.', 'rating' => $rating, 'is_active' => true, 'sort_order' => $i]);
        }
        foreach (['Berapa lama estimasi pengerjaan website?', 'Apakah domain dan hosting sudah termasuk?', 'Berapa kali revisi yang tersedia?', 'Apakah harga dan konten dapat diubah lewat admin?', 'Bagaimana aturan pembayaran DP dan garansi?'] as $i => $question) {
            Faq::query()->updateOrCreate(['question' => $question], ['answer' => 'Detailnya dapat dikonsultasikan sesuai kebutuhan proyek Anda.', 'is_active' => true, 'sort_order' => $i]);
        }
        if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
            $user = User::query()->firstOrCreate(['email' => env('ADMIN_EMAIL')], ['name' => 'Admin Webnexin', 'password' => Hash::make(env('ADMIN_PASSWORD'))]);
            $user->is_admin = true;
            $user->save();
        }
        SiteSetting::flushCache();
    }
}
