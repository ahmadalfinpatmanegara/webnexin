<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('package_features', function (Blueprint $t): void {
            $t->id();
            $t->foreignId('package_id')->constrained('packages')->cascadeOnDelete();
            $t->string('label', 255);
            $t->boolean('is_included')->default(true);
            $t->string('note', 255)->nullable();
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->index(['package_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('package_features');
    }
};
