<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages\CreateTestimonial;
use App\Filament\Resources\TestimonialResource\Pages\EditTestimonial;
use App\Filament\Resources\TestimonialResource\Pages\ListTestimonials;
use App\Models\Testimonial;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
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
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::ChatBubbleLeftRight;

    protected static string|\UnitEnum|null $navigationGroup = 'Konten Website';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Testimoni';

    public static function form(Schema $s): Schema
    {
        return $s->components([Section::make('Data Testimoni')->columnSpanFull()->columns(2)->schema([TextInput::make('client_name')->required()->maxLength(120), TextInput::make('role_or_company')->required()->maxLength(120), Select::make('rating')->required()->options([5 => '5 Bintang', 4 => '4 Bintang', 3 => '3 Bintang', 2 => '2 Bintang', 1 => '1 Bintang'])->default(5), TextInput::make('sort_order')->numeric()->integer()->default(0), Textarea::make('content')->required()->rows(3)->columnSpanFull(), FileUpload::make('avatar')->disk('public')->visibility('public')->directory('testimonials')->image()->maxSize(2048), Toggle::make('is_active')->default(true)])]);
    }

    public static function table(Table $t): Table
    {
        return $t->reorderable('sort_order')->defaultSort('sort_order')->columns([ImageColumn::make('avatar')->disk('public')->circular(), TextColumn::make('client_name')->searchable(), TextColumn::make('role_or_company'), TextColumn::make('rating')->formatStateUsing(fn ($state): string => "{$state} / 5"), ToggleColumn::make('is_active'), TextColumn::make('sort_order')])->filters([TernaryFilter::make('is_active')])->recordActions([EditAction::make(), DeleteAction::make()])->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return ['index' => ListTestimonials::route('/'), 'create' => CreateTestimonial::route('/create'), 'edit' => EditTestimonial::route('/{record}/edit')];
    }
}
