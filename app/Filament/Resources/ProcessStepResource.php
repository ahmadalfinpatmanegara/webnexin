<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProcessStepResource\Pages\CreateProcessStep;
use App\Filament\Resources\ProcessStepResource\Pages\EditProcessStep;
use App\Filament\Resources\ProcessStepResource\Pages\ListProcessSteps;
use App\Models\ProcessStep;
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
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProcessStepResource extends Resource
{
    protected static ?string $model = ProcessStep::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::QueueList;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Alur Pengerjaan';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([Section::make('Alur Pengerjaan')->columnSpanFull()->columns(2)->schema([TextInput::make('step_number')->required()->maxLength(10)->helperText('Contoh: 01'), TextInput::make('title')->required()->maxLength(120), Textarea::make('description')->rows(3)->required()->columnSpanFull(), Toggle::make('is_active')->default(true), TextInput::make('sort_order')->numeric()->integer()->default(0)])]);
    }

    public static function table(Table $table): Table
    {
        return $table->reorderable('sort_order')->defaultSort('sort_order')->columns([TextColumn::make('step_number')->badge(), TextColumn::make('title')->searchable(), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([TernaryFilter::make('is_active')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListProcessSteps::route('/'), 'create' => CreateProcessStep::route('/create'), 'edit' => EditProcessStep::route('/{record}/edit')];
    }
}
