<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Resources\OrderResource\Pages\ViewOrder;
use App\Models\Order;
use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::InboxArrowDown;

    protected static string|\UnitEnum|null $navigationGroup = 'Pesanan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pesanan Masuk';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $count = Order::query()->where('status', 'baru')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): string
    {
        return 'warning';
    }

    public static function infolist(Schema $s): Schema
    {
        return $s->components([Section::make('Data Klien')->columnSpanFull()->columns(2)->schema([TextEntry::make('order_code')->label('Kode Order')->copyable(), TextEntry::make('status')->badge()->formatStateUsing(fn (?string $state): string => Order::STATUS_LABELS[$state] ?? ($state ?? '-'))->color(fn (?string $state): string => Order::STATUS_COLORS[$state] ?? 'gray'), TextEntry::make('client_name')->label('Nama Klien'), TextEntry::make('business_name')->label('Nama Bisnis')->placeholder('-'), TextEntry::make('client_whatsapp')->label('WhatsApp'), TextEntry::make('client_email')->label('Email')->placeholder('-'), TextEntry::make('created_at')->label('Tanggal Masuk')->dateTime('d M Y H:i')]), Section::make('Rincian Snapshot Order')->columnSpanFull()->columns(2)->schema([TextEntry::make('package_name_snapshot')->label('Paket Dipilih'), TextEntry::make('package_price_snapshot')->label('Harga Paket Snapshot')->formatStateUsing(fn ($state): string => formatRupiah($state)), RepeatableEntry::make('selected_addons_snapshot')->label('Add-on Dipilih')->columnSpanFull()->placeholder('Tidak ada add-on dipilih')->schema([TextEntry::make('name')->label('Add-on'), TextEntry::make('price')->label('Harga')->formatStateUsing(fn ($state): string => formatRupiah($state))])->columns(2), TextEntry::make('total_price')->label('Total Estimasi')->weight('bold')->formatStateUsing(fn ($state): string => formatRupiah($state)), TextEntry::make('notes')->label('Catatan Klien')->placeholder('-')->columnSpanFull()])]);
    }

    public static function form(Schema $s): Schema
    {
        return $s->components([Section::make('Update Status Pesanan')->columnSpanFull()->columns(2)->schema([TextInput::make('order_code')->disabled()->dehydrated(false), TextInput::make('client_name')->disabled()->dehydrated(false), TextInput::make('package_name_snapshot')->disabled()->dehydrated(false), TextInput::make('total_price')->disabled()->dehydrated(false), Select::make('status')->required()->options(Order::STATUS_LABELS), Textarea::make('notes')->rows(4)->columnSpanFull()])]);
    }

    public static function table(Table $t): Table
    {
        return $t->defaultSort('created_at', 'desc')->columns([TextColumn::make('order_code')->copyable()->searchable(), TextColumn::make('client_name')->searchable(), TextColumn::make('business_name')->placeholder('-'), TextColumn::make('package_name_snapshot'), TextColumn::make('total_price')->formatStateUsing(fn ($state): string => formatRupiah($state)), TextColumn::make('status')->badge()->formatStateUsing(fn (?string $state): string => Order::STATUS_LABELS[$state] ?? ($state ?? '-'))->color(fn (?string $state): string => Order::STATUS_COLORS[$state] ?? 'gray'), TextColumn::make('created_at')->dateTime('d M Y H:i')])->filters([SelectFilter::make('status')->options(Order::STATUS_LABELS)])->recordActions([ViewAction::make(), Action::make('whatsapp')->label('Chat WA')->color('success')->icon(Heroicon::ChatBubbleOvalLeftEllipsis)->url(fn (Order $record): string => buildWhatsappUrl($record->client_whatsapp, "Halo {$record->client_name}, kami dari ".SiteSetting::current()->site_name." ingin menindaklanjuti pesanan {$record->order_code}."))->openUrlInNewTab(), EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListOrders::route('/'), 'view' => ViewOrder::route('/{record}'), 'edit' => EditOrder::route('/{record}/edit')];
    }
}
