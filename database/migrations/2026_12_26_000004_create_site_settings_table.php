<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $t): void {
            $t->id();
            $t->string('site_name', 100);
            $t->string('tagline', 180)->nullable();
            $t->string('logo', 255)->nullable();
            $t->string('favicon', 255)->nullable();
            $t->string('primary_color', 20)->default('#2563eb');
            $t->string('secondary_color', 20)->default('#0f172a');
            $t->string('accent_color', 20)->default('#06b6d4');
            $t->string('hero_badge', 120)->nullable();
            $t->string('hero_title', 200);
            $t->text('hero_subtitle')->nullable();
            $t->string('hero_cta_text', 80)->default('Lihat Paket');
            $t->string('hero_cta_secondary_text', 80)->nullable();
            $t->string('hero_image', 255)->nullable();
            foreach (['services', 'pricing', 'addons', 'calculator', 'process', 'portfolio', 'testimonials', 'faq'] as $s) {
                $t->boolean("show_$s")->default(true);
            } foreach (['services', 'pricing', 'addons', 'process', 'portfolio', 'testimonial', 'faq', 'order'] as $s) {
                $t->string("{$s}_title", 150);
                $t->text("{$s}_subtitle")->nullable();
            } $t->string('whatsapp_number', 30);
            $t->string('email', 150)->nullable();
            $t->text('address')->nullable();
            $t->string('working_hours', 120)->nullable();
            foreach (['instagram_url', 'tiktok_url', 'linkedin_url', 'github_url'] as $c) {
                $t->string($c, 255)->nullable();
            } $t->text('wa_message_template');
            $t->string('footer_text', 255)->nullable();
            $t->string('meta_title', 160)->nullable();
            $t->text('meta_description')->nullable();
            $t->string('og_image', 255)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
