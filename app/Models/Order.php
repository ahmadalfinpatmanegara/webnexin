<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

#[Fillable(['order_code', 'client_name', 'client_whatsapp', 'client_email', 'business_name', 'package_id', 'package_name_snapshot', 'package_price_snapshot', 'selected_addons_snapshot', 'total_price', 'notes', 'status'])]
class Order extends Model
{
    public const STATUSES = ['baru', 'konsultasi', 'dp', 'proses', 'selesai', 'batal'];

    public const STATUS_LABELS = ['baru' => 'Baru', 'konsultasi' => 'Konsultasi', 'dp' => 'DP Masuk', 'proses' => 'Proses Pengerjaan', 'selesai' => 'Selesai', 'batal' => 'Batal'];

    public const STATUS_COLORS = ['baru' => 'info', 'konsultasi' => 'warning', 'dp' => 'primary', 'proses' => 'primary', 'selesai' => 'success', 'batal' => 'danger'];

    protected function casts(): array
    {
        return ['package_id' => 'integer', 'package_price_snapshot' => 'integer', 'selected_addons_snapshot' => 'array', 'total_price' => 'integer'];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public static function generateOrderCode(): string
    {
        do {
            $code = 'WNX-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (self::query()->where('order_code', $code)->exists());

        return $code;
    }
}
