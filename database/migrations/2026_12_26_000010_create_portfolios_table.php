<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolios', function (Blueprint $t): void {
            $t->id();
            $t->string('title', 150);
            $t->string('slug', 170)->unique();
            $t->string('category', 80);
            $t->string('client_name', 120)->nullable();
            $t->text('summary');
            $t->string('thumbnail', 255)->nullable();
            $t->string('demo_url', 255)->nullable();
            $t->json('tech_stack')->nullable();
            $t->boolean('is_featured')->default(false);
            $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->index(['is_active', 'sort_order']);
            $t->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolios');
    }
};
