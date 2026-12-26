<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $t): void {
            $t->id();
            $t->string('name', 120);
            $t->string('slug', 140)->unique();
            $t->text('description')->nullable();
            $t->unsignedBigInteger('price');
            $t->unsignedBigInteger('discount_price')->nullable();
            $t->string('billing_label', 60)->default('Sekali Bayar');
            $t->string('delivery_estimate', 60)->default('5–7 Hari Kerja');
            $t->string('badge_text', 40)->nullable();
            $t->boolean('is_popular')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
