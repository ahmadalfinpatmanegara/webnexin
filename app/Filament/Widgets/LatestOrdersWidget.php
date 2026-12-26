<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\OrderResource;
use App\Models\Order;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestOrdersWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function getHeading(): string
    {
        return '5 Pesanan Terbaru';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(Order::query()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('order_code')->copyable(),
                TextColumn::make('client_name'),
                TextColumn::make('package_name_snapshot'),
                TextColumn::make('total_price')->formatStateUsing(fn ($state): string => formatRupiah($state)),
                TextColumn::make('status')->badge()->formatStateUsing(fn (string $state): string => Order::STATUS_LABELS[$state] ?? $state)->color(fn (string $state): string => Order::STATUS_COLORS[$state] ?? 'gray'),
                TextColumn::make('created_at')->dateTime('d M Y H:i'),
            ])
            ->recordActions([
                Action::make('detail')->label('Detail')->color('primary')->url(fn (Order $record): string => OrderResource::getUrl('view', ['record' => $record])),
                Action::make('whatsapp')->label('Chat WA')->url(fn (Order $record): string => buildWhatsappUrl($record->client_whatsapp, "Halo {$record->client_name}, terkait pesanan {$record->order_code} di ".SiteSetting::current()->site_name.'.'))->openUrlInNewTab()->color('success'),
            ]);
    }
}
