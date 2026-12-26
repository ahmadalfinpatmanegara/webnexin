<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Package;
use App\Models\Portfolio;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $newOrders = Order::query()->where('status', 'baru')->count();

        return [
            Stat::make('Total Pesanan', Order::query()->count()),
            Stat::make('Pesanan Baru', $newOrders)->color($newOrders > 0 ? 'warning' : 'info'),
            Stat::make('Nilai Order Aktif & Selesai', formatRupiah(Order::query()->whereIn('status', ['dp', 'proses', 'selesai'])->sum('total_price'))),
            Stat::make('Paket Aktif / Portofolio Aktif', Package::query()->where('is_active', true)->count().' Paket · '.Portfolio::query()->where('is_active', true)->count().' Portofolio'),
        ];
    }
}
