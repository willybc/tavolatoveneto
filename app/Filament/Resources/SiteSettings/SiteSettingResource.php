<?php

namespace App\Filament\Resources\SiteSettings;

use App\Filament\Resources\SiteSettings\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|\UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $modelLabel = 'Site Settings';

    protected static ?string $pluralModelLabel = 'Site Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('English')
                            ->schema(static::localizedSeoFields('en')),
                        Tab::make('Italian')
                            ->schema(static::localizedSeoFields('it')),
                        Tab::make('Russian')
                            ->schema(static::localizedSeoFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Contact')
                    ->schema([
                        TextInput::make('contact_phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('contact_email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                        Toggle::make('inquiry_mail_enabled')
                            ->label('Send contact form emails')
                            ->live()
                            ->helperText('Enable this only after setting a valid recipient email below.'),
                        TextInput::make('inquiry_mail_to')
                            ->label('Inquiry recipient email')
                            ->email()
                            ->maxLength(255)
                            ->required(fn (Get $get): bool => (bool) $get('inquiry_mail_enabled'))
                            ->helperText('Contact and sample request forms will be sent to this address when email sending is enabled.'),
                        TextInput::make('copyright.en')
                            ->label('Copyright EN')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('copyright.it')
                            ->label('Copyright IT')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('copyright.ru')
                            ->label('Copyright RU')
                            ->required()
                            ->maxLength(120),
                    ])
                    ->columns(2),
                Section::make('Social sharing')
                    ->schema([
                        Placeholder::make('current_og_image')
                            ->label('Current Open Graph image')
                            ->content(fn (?SiteSetting $record): HtmlString => static::imagePreview($record?->og_image, 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp')),
                        FileUpload::make('og_image')
                            ->label('Open Graph image')
                            ->disk('public')
                            ->directory('seo')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(4096)
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->helperText('Used by link previews and social sharing. Upload JPG, PNG, or WebP.'),
                    ]),
                Section::make('Brand')
                    ->schema([
                        Placeholder::make('current_logo')
                            ->label('Current logo')
                            ->content(fn (?SiteSetting $record): HtmlString => static::imagePreview($record?->logo_path, 'images/logo.svg')),
                        FileUpload::make('logo_path')
                            ->label('Logo')
                            ->disk('public')
                            ->directory('brand')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('140')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/svg+xml', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->helperText('Used in the site header. Upload SVG, PNG, or WebP.'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('seo_title.en')
                    ->label('Title')
                    ->placeholder('Tavolato Veneto')
                    ->searchable(),
                TextColumn::make('contact_email')
                    ->label('Email')
                    ->placeholder('hello@tavolatoveneto.com'),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }

    public static function canCreate(): bool
    {
        return SiteSetting::query()->doesntExist();
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSiteSettings::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedSeoFields(string $locale): array
    {
        return [
            TextInput::make("seo_title.{$locale}")
                ->label('SEO title')
                ->required()
                ->maxLength(80),
            Textarea::make("seo_description.{$locale}")
                ->label('SEO description')
                ->required()
                ->maxLength(180)
                ->rows(3),
        ];
    }

    private static function imagePreview(?string $path, string $fallback): HtmlString
    {
        $url = PublicImage::url($path, $fallback);

        return new HtmlString(
            '<img src="'.e($url).'" alt="" style="max-width: 100%; max-height: 220px; object-fit: cover; border-radius: 8px;">',
        );
    }
}
