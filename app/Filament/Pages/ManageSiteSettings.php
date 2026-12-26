<?php

namespace App\Filament\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Concerns\RestrictsFileUploadsToSchemaComponents;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ManageSiteSettings extends Page implements HasSchemas
{
    use InteractsWithSchemas;
    use RestrictsFileUploadsToSchemaComponents;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::Cog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan Situs';

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs & Branding';

    protected static ?int $navigationSort = 1;

    protected string $view = 'filament.pages.manage-site-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $record = SiteSetting::query()->first();
        $this->form->fill($record ? $record->attributesToArray() : SiteSetting::defaults());
    }

    public function form(Schema $schema): Schema
    {
        $titles = ['services' => 'Layanan', 'pricing' => 'Harga', 'addons' => 'Add-on', 'process' => 'Proses', 'portfolio' => 'Portofolio', 'testimonial' => 'Testimoni', 'faq' => 'FAQ', 'order' => 'Order'];
        $titleSections = [];
        foreach ($titles as $key => $label) {
            $titleSections[] = Section::make($label)->columnSpanFull()->schema([TextInput::make("{$key}_title")->required()->maxLength(150), Textarea::make("{$key}_subtitle")->rows(2)]);
        }

        return $schema->statePath('data')->components([
            Tabs::make('Pengaturan Situs')->columnSpanFull()->tabs([
                Tab::make('Identitas & Warna')->schema([TextInput::make('site_name')->required()->maxLength(100), TextInput::make('tagline')->maxLength(180), FileUpload::make('logo')->disk('public')->directory('branding')->image()->maxSize(2048), FileUpload::make('favicon')->disk('public')->directory('branding')->acceptedFileTypes(['image/png', 'image/x-icon', 'image/vnd.microsoft.icon', 'image/svg+xml', 'image/webp'])->maxSize(1024), Grid::make(['default' => 1, 'md' => 3])->columnSpanFull()->schema([ColorPicker::make('primary_color')->required()->regex('/^#[0-9a-fA-F]{6}$/'), ColorPicker::make('secondary_color')->required()->regex('/^#[0-9a-fA-F]{6}$/'), ColorPicker::make('accent_color')->required()->regex('/^#[0-9a-fA-F]{6}$/')])]),
                Tab::make('Hero Section')->schema([TextInput::make('hero_badge')->maxLength(120), TextInput::make('hero_title')->required()->maxLength(200), Textarea::make('hero_subtitle')->rows(3), TextInput::make('hero_cta_text')->required()->maxLength(80), TextInput::make('hero_cta_secondary_text')->maxLength(80), FileUpload::make('hero_image')->disk('public')->directory('hero')->image()->maxSize(3072)]),
                Tab::make('Tampilan Section')->schema([Grid::make(['default' => 1, 'md' => 2])->columnSpanFull()->schema(array_map(fn (array $item): Toggle => Toggle::make($item[0])->label($item[1]), [['show_services', 'Tampilkan Keunggulan / Layanan'], ['show_pricing', 'Tampilkan Paket Harga'], ['show_addons', 'Tampilkan Add-on'], ['show_calculator', 'Tampilkan Kalkulator Estimasi'], ['show_process', 'Tampilkan Alur Pengerjaan'], ['show_portfolio', 'Tampilkan Portofolio'], ['show_testimonials', 'Tampilkan Testimoni'], ['show_faq', 'Tampilkan FAQ']]))]),
                Tab::make('Judul & Subjudul')->schema($titleSections),
                Tab::make('Kontak & Sosmed')->schema([TextInput::make('whatsapp_number')->required()->maxLength(30)->helperText('Contoh: 6281234567890'), TextInput::make('email')->email()->maxLength(150), TextInput::make('working_hours')->maxLength(120), Textarea::make('address')->rows(2), ...array_map(fn (string $field): TextInput => TextInput::make($field)->url()->rule('url:http,https')->maxLength(255), ['instagram_url', 'tiktok_url', 'linkedin_url', 'github_url'])]),
                Tab::make('Template WA, Footer & SEO')->schema([Textarea::make('wa_message_template')->required()->rows(8)->helperText('Placeholder tersedia: {order_code}, {client_name}, {business_name}, {package_name}, {addons_list}, {total_price}, {notes}'), TextInput::make('footer_text')->maxLength(255), TextInput::make('meta_title')->maxLength(160), Textarea::make('meta_description')->rows(3), FileUpload::make('og_image')->disk('public')->directory('seo')->image()->maxSize(2048)]),
            ]),
        ]);
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $state['whatsapp_number'] = normalizeWhatsappNumber($state['whatsapp_number'] ?? '');
        $state['primary_color'] = sanitizeHexColor($state['primary_color'] ?? null, '#2563eb');
        $state['secondary_color'] = sanitizeHexColor($state['secondary_color'] ?? null, '#0f172a');
        $state['accent_color'] = sanitizeHexColor($state['accent_color'] ?? null, '#06b6d4');
        $record = SiteSetting::query()->first();
        $record ? $record->update($state) : SiteSetting::query()->create($state);
        SiteSetting::flushCache();
        Notification::make()->title('Pengaturan situs berhasil disimpan')->success()->send();
    }

    protected function getHeaderActions(): array
    {
        return [Action::make('preview')->label('Lihat Website')->url(route('home'))->openUrlInNewTab()->color('gray')];
    }
}
