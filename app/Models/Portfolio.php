<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'slug', 'category', 'client_name', 'summary', 'thumbnail', 'demo_url', 'tech_stack', 'is_featured', 'is_active', 'sort_order'])]
class Portfolio extends Model
{
    protected function casts(): array
    {
        return ['tech_stack' => 'array', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
