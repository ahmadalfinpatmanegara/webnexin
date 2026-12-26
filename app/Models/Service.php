<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'description', 'icon', 'is_active', 'sort_order'])]
class Service extends Model
{
    public const ICONS = ['bolt' => 'Cepat & Performa', 'shield' => 'Aman & Terpercaya', 'device' => 'Responsif Semua Layar', 'chart' => 'SEO & Konversi', 'code' => 'Kode Bersih & Dinamis', 'sparkles' => 'Desain Modern', 'headset' => 'Dukungan Teknis', 'globe' => 'Siap Online & Skalabel'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
