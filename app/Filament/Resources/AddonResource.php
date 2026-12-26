<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AddonResource\Pages\CreateAddon;
use App\Filament\Resources\AddonResource\Pages\EditAddon;
use App\Filament\Resources\AddonResource\Pages\ListAddons;
use App\Models\Addon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AddonResource extends Resource
{
    protected static ?string $model = Addon::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::PlusCircle;

    protected static string|\UnitEnum|null $navigationGroup = 'Katalog & Harga';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Add-on / Fitur Tambahan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Section::make('Detail Add-on')->columnSpanFull()->columns(2)->schema([TextInput::make('name')->required()->maxLength(150), TextInput::make('category')->maxLength(80)->datalist(['Fitur', 'Konten', 'SEO & Maintenance']), TextInput::make('price')->numeric()->required()->minValue(0)->prefix('Rp'), TextInput::make('sort_order')->numeric()->integer()->default(0), Toggle::make('is_active')->default(true), Textarea::make('description')->rows(3)->columnSpanFull()])]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')->columns([TextColumn::make('name')->searchable(), TextColumn::make('category')->badge()->placeholder('-'), TextColumn::make('price')->formatStateUsing(fn ($state) => formatRupiah($state)), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([SelectFilter::make('category')->options(fn (): array => Addon::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category', 'category')->all()), TernaryFilter::make('is_active')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListAddons::route('/'), 'create' => CreateAddon::route('/create'), 'edit' => EditAddon::route('/{record}/edit')];
    }
}
