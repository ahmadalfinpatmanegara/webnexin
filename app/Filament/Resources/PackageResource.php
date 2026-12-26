<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageResource\Pages\CreatePackage;
use App\Filament\Resources\PackageResource\Pages\EditPackage;
use App\Filament\Resources\PackageResource\Pages\ListPackages;
use App\Models\Package;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::RectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Katalog & Harga';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Paket Harga';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Section::make('Informasi Paket')->columnSpanFull()->columns(2)->schema([TextInput::make('name')->required()->maxLength(120)->live(onBlur: true)->afterStateUpdated(fn ($state, $operation, $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null), TextInput::make('slug')->required()->maxLength(140)->unique(ignoreRecord: true), Textarea::make('description')->rows(3)->columnSpanFull(), TextInput::make('badge_text')->maxLength(40), TextInput::make('billing_label')->default('Sekali Bayar')->required(), TextInput::make('delivery_estimate')->default('5–7 Hari Kerja')->required()]), Section::make('Harga & Status')->columnSpanFull()->columns(2)->schema([TextInput::make('price')->numeric()->required()->minValue(0)->prefix('Rp'), TextInput::make('discount_price')->numeric()->minValue(0)->prefix('Rp'), Toggle::make('is_popular')->default(false), Toggle::make('is_active')->default(true), TextInput::make('sort_order')->numeric()->integer()->default(0)]), Section::make('Fitur Paket')->columnSpanFull()->schema([Repeater::make('features')->relationship('features')->schema([TextInput::make('label')->required(), Toggle::make('is_included')->default(true), TextInput::make('note')])->columns(3)])]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')->columns([TextColumn::make('name')->searchable(), TextColumn::make('price')->formatStateUsing(fn ($state) => formatRupiah($state)), TextColumn::make('discount_price')->formatStateUsing(fn ($state) => $state ? formatRupiah($state) : '-'), TextColumn::make('features_count')->counts('features')->label('Fitur'), TextColumn::make('badge_text')->placeholder('-'), IconColumn::make('is_popular')->boolean(), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([TernaryFilter::make('is_active'), TernaryFilter::make('is_popular')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPackages::route('/'), 'create' => CreatePackage::route('/create'), 'edit' => EditPackage::route('/{record}/edit')];
    }
}
