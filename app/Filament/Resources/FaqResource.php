<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FaqResource\Pages\CreateFaq;
use App\Filament\Resources\FaqResource\Pages\EditFaq;
use App\Filament\Resources\FaqResource\Pages\ListFaqs;
use App\Models\Faq;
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

class FaqResource extends Resource
{
    protected static ?string $model = Faq::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::QuestionMarkCircle;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'FAQ';

    public static function form(Schema $s): Schema
    {
        return $s->components([Section::make('Pertanyaan & Jawaban')->columnSpanFull()->schema([TextInput::make('question')->required()->maxLength(255), Textarea::make('answer')->required()->rows(4), Toggle::make('is_active')->default(true), TextInput::make('sort_order')->numeric()->integer()->default(0)])]);
    }

    public static function table(Table $t): Table
    {
        return $t->reorderable('sort_order')->defaultSort('sort_order')->columns([TextColumn::make('question')->searchable()->wrap(), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([TernaryFilter::make('is_active')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListFaqs::route('/'), 'create' => CreateFaq::route('/create'), 'edit' => EditFaq::route('/{record}/edit')];
    }
}
