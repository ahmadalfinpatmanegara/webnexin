<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages\CreatePortfolio;
use App\Filament\Resources\PortfolioResource\Pages\EditPortfolio;
use App\Filament\Resources\PortfolioResource\Pages\ListPortfolios;
use App\Models\Portfolio;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Photo;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Portofolio';

    public static function form(Schema $s): Schema
    {
        return $s->components([Section::make('Detail Portofolio')->columnSpanFull()->columns(2)->schema([TextInput::make('title')->required()->maxLength(150)->live(onBlur: true)->afterStateUpdated(fn ($state, $operation, $set) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null), TextInput::make('slug')->required()->maxLength(170)->unique(ignoreRecord: true), TextInput::make('category')->required()->maxLength(80)->datalist(['Company Profile', 'Toko Online', 'Landing Page', 'Web App']), TextInput::make('client_name')->maxLength(120), Textarea::make('summary')->required()->rows(3)->columnSpanFull(), FileUpload::make('thumbnail')->disk('public')->visibility('public')->directory('portfolios')->image()->maxSize(3072), TextInput::make('demo_url')->url()->rule('url:http,https')->maxLength(255), TagsInput::make('tech_stack')->placeholder('Contoh: Laravel, Tailwind CSS')->columnSpanFull(), Toggle::make('is_featured')->default(false), Toggle::make('is_active')->default(true), TextInput::make('sort_order')->numeric()->integer()->default(0)])]);
    }

    public static function table(Table $t): Table
    {
        return $t->reorderable('sort_order')->defaultSort('sort_order')->columns([ImageColumn::make('thumbnail')->disk('public')->square(), TextColumn::make('title')->searchable(), TextColumn::make('category')->badge(), TextColumn::make('client_name')->placeholder('-'), ToggleColumn::make('is_featured'), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([SelectFilter::make('category')->options(fn (): array => Portfolio::query()->whereNotNull('category')->distinct()->pluck('category', 'category')->all()), TernaryFilter::make('is_featured'), TernaryFilter::make('is_active')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListPortfolios::route('/'), 'create' => CreatePortfolio::route('/create'), 'edit' => EditPortfolio::route('/{record}/edit')];
    }
}
