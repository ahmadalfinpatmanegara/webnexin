<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'price', 'discount_price', 'billing_label', 'delivery_estimate', 'badge_text', 'is_popular', 'is_active', 'sort_order'])]
class Package extends Model
{
    protected function casts(): array
    {
        return ['price' => 'integer', 'discount_price' => 'integer', 'is_popular' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function features(): HasMany
    {
        return $this->hasMany(PackageFeature::class)->orderBy('sort_order');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    protected function hasDiscount(): Attribute
    {
        return Attribute::get(fn (): bool => $this->discount_price !== null && $this->discount_price > 0 && $this->discount_price < $this->price);
    }

    protected function effectivePrice(): Attribute
    {
        return Attribute::get(fn (): int => $this->has_discount ? (int) $this->discount_price : (int) $this->price);
    }

    protected function discountPercentage(): Attribute
    {
        return Attribute::get(fn (): int => ! $this->has_discount || $this->price <= 0 ? 0 : (int) round((($this->price - $this->discount_price) / $this->price) * 100));
    }
}
