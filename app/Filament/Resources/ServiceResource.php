<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServiceResource\Pages\CreateService;
use App\Filament\Resources\ServiceResource\Pages\EditService;
use App\Filament\Resources\ServiceResource\Pages\ListServices;
use App\Models\Service;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Sparkles;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Layanan & Keunggulan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Section::make('Layanan')->columnSpanFull()->columns(2)->schema([TextInput::make('title')->required()->maxLength(120), Select::make('icon')->required()->options(Service::ICONS)->default('bolt'), Textarea::make('description')->rows(3)->required()->columnSpanFull(), Toggle::make('is_active')->default(true), TextInput::make('sort_order')->numeric()->integer()->default(0)])]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')->columns([TextColumn::make('title')->searchable(), TextColumn::make('icon')->formatStateUsing(fn (?string $state): string => Service::ICONS[$state] ?? ($state ?? '-')), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([TernaryFilter::make('is_active')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListServices::route('/'), 'create' => CreateService::route('/create'), 'edit' => EditService::route('/{record}/edit')];
    }
}
