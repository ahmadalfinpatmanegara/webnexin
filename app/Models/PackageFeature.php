<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['package_id', 'label', 'is_included', 'note', 'sort_order'])]
class PackageFeature extends Model
{
    protected function casts(): array
    {
        return ['package_id' => 'integer', 'is_included' => 'boolean', 'sort_order' => 'integer'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
