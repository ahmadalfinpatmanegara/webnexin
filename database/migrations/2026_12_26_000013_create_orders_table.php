<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $t): void {
            $t->id();
            $t->string('order_code', 32)->unique();
            $t->string('client_name', 120);
            $t->string('client_whatsapp', 30);
            $t->string('client_email', 150)->nullable();
            $t->string('business_name', 150)->nullable();
            $t->foreignId('package_id')->nullable()->constrained('packages')->nullOnDelete();
            $t->string('package_name_snapshot', 150)->default('Custom / Tanpa Paket Dasar');
            $t->unsignedBigInteger('package_price_snapshot')->default(0);
            $t->json('selected_addons_snapshot')->nullable();
            $t->unsignedBigInteger('total_price');
            $t->text('notes')->nullable();
            $t->string('status', 20)->default('baru');
            $t->timestamps();
            $t->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
