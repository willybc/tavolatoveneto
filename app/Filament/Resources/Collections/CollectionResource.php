<?php

namespace App\Filament\Resources\Collections;

use App\Filament\Resources\Collections\Pages\ManageCollections;
use App\Models\Collection;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class CollectionResource extends Resource
{
    protected static ?string $model = Collection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Collection Items';

    protected static ?string $modelLabel = 'Collection Item';

    protected static ?string $pluralModelLabel = 'Collection Items';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Content')
                    ->tabs([
                        Tab::make('English')->schema(static::localizedFields('en')),
                        Tab::make('Italian')->schema(static::localizedFields('it')),
                        Tab::make('Russian')->schema(static::localizedFields('ru')),
                    ])
                    ->columnSpanFull(),

                Section::make('Image')
                    ->schema([
                        Placeholder::make('current_image')
                            ->label('Current image')
                            ->content(fn (?Collection $record): HtmlString => static::imagePreview($record?->image_path, 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Collection image')
                            ->disk('public')
                            ->directory('collections/items')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?Collection $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Detail hero')
                    ->schema([
                        Placeholder::make('current_hero_image')
                            ->label('Current hero image')
                            ->content(fn (?Collection $record): HtmlString => static::imagePreview($record?->hero_image_path, $record?->image_path ?: 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('hero_image_path')
                            ->label('Hero image — desktop (1920×1200)')
                            ->disk('public')
                            ->directory('collections/heroes')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('260')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                        Placeholder::make('current_mobile_hero_image')
                            ->label('Current mobile hero image')
                            ->content(fn (?Collection $record): HtmlString => static::imagePreview($record?->mobile_hero_image_path, $record?->image_path ?: 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('mobile_hero_image_path')
                            ->label('Hero image — mobile (1200×1600)')
                            ->disk('public')
                            ->directory('collections/heroes')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('260')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Detail section')
                    ->description('Content for the left panel of the detail/specifications section.')
                    ->schema([
                        TextInput::make('detail_cta_url')
                            ->label('CTA URL')
                            ->maxLength(120)
                            ->placeholder('/contact')
                            ->columnSpanFull(),
                        Tabs::make('detail_locale')
                            ->tabs([
                                Tab::make('English')->schema(static::detailLocalizedFields('en')),
                                Tab::make('Italian')->schema(static::detailLocalizedFields('it')),
                                Tab::make('Russian')->schema(static::detailLocalizedFields('ru')),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Finishes / Patterns section')
                    ->description('Leave empty to hide this section on the detail page.')
                    ->schema([
                        Tabs::make('finishes_locale')
                            ->tabs([
                                Tab::make('English')->schema(static::finishesLocalizedFields('en')),
                                Tab::make('Italian')->schema(static::finishesLocalizedFields('it')),
                                Tab::make('Russian')->schema(static::finishesLocalizedFields('ru')),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Quote / Phrase section')
                    ->description('Leave quote text empty to hide this section.')
                    ->schema([
                        Placeholder::make('current_quote_image')
                            ->label('Current quote image')
                            ->content(fn (?Collection $record): HtmlString => static::imagePreview($record?->quote_image_path, $record?->image_path ?: 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('quote_image_path')
                            ->label('Quote background image')
                            ->disk('public')
                            ->directory('collections/quotes')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                        Tabs::make('quote_locale')
                            ->tabs([
                                Tab::make('English')->schema(static::quoteLocalizedFields('en')),
                                Tab::make('Italian')->schema(static::quoteLocalizedFields('it')),
                                Tab::make('Russian')->schema(static::quoteLocalizedFields('ru')),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('FAQ section')
                    ->description('Leave heading empty to hide the collection-specific FAQ section.')
                    ->schema([
                        Select::make('faq_background')
                            ->label('FAQ background')
                            ->options([
                                'primary' => 'Primary',
                                'secondary' => 'Secondary',
                            ])
                            ->default('primary')
                            ->required()
                            ->columnSpanFull(),
                        Placeholder::make('faq_background_preview')
                            ->label('Background colors')
                            ->content(new HtmlString(
                                '<div style="display:grid; gap:12px; grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">'.
                                '<div style="display:flex; align-items:center; gap:10px;">'.
                                '<span style="display:block; width:44px; height:28px; border-radius:6px; border:1px solid rgba(36,31,21,.25); background:#F7F3EC;"></span>'.
                                '<span><strong>Primary</strong><br><small>#F7F3EC</small></span>'.
                                '</div>'.
                                '<div style="display:flex; align-items:center; gap:10px;">'.
                                '<span style="display:block; width:44px; height:28px; border-radius:6px; border:1px solid rgba(36,31,21,.25); background:#EEE8DC;"></span>'.
                                '<span><strong>Secondary</strong><br><small>#EEE8DC</small></span>'.
                                '</div>'.
                                '</div>',
                            ))
                            ->columnSpanFull(),
                        Tabs::make('faq_locale')
                            ->tabs([
                                Tab::make('English')->schema(static::faqLocalizedFields('en')),
                                Tab::make('Italian')->schema(static::faqLocalizedFields('it')),
                                Tab::make('Russian')->schema(static::faqLocalizedFields('ru')),
                            ])
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),

                Section::make('Layout')
                    ->schema([
                        Select::make('layout_variant')
                            ->label('Layout')
                            ->options([
                                'featured' => 'Featured large card',
                                'standard' => 'Standard card',
                            ])
                            ->required(),
                        TextInput::make('slug')
                            ->label('URL slug')
                            ->required()
                            ->maxLength(120)
                            ->unique(ignoreRecord: true),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->required(),
                        Toggle::make('detail_inverted')
                            ->label('Detail inverted')
                            ->helperText('Swap panel colors: light left / dark right (used for Stairs, White Oak, Inlays).')
                            ->default(false),
                        Toggle::make('show_on_home')
                            ->label('Show on home')
                            ->helperText('The home Collections section renders the first 3 visible items by home order.')
                            ->default(false),
                        TextInput::make('home_sort_order')
                            ->label('Home order')
                            ->numeric()
                            ->nullable(),
                        Toggle::make('show_in_footer')
                            ->label('Show in footer')
                            ->helperText('The footer renders the first 6 visible items by footer order.')
                            ->default(false),
                        TextInput::make('footer_sort_order')
                            ->label('Footer order')
                            ->numeric()
                            ->nullable(),
                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable(),
                TextColumn::make('layout_variant')->label('Layout')->badge(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('has_detail')
                    ->label('Detail')
                    ->boolean()
                    ->getStateUsing(fn (Collection $record): bool => filled(data_get($record->detail_headline, 'en'))),
                IconColumn::make('has_finishes')
                    ->label('Finishes')
                    ->boolean()
                    ->getStateUsing(fn (Collection $record): bool => filled(data_get($record->finishes_headline, 'en'))),
                IconColumn::make('has_quote')
                    ->label('Quote')
                    ->boolean()
                    ->getStateUsing(fn (Collection $record): bool => filled(data_get($record->quote_text, 'en'))),
                IconColumn::make('show_on_home')->label('Home')->boolean(),
                IconColumn::make('show_in_footer')->label('Footer')->boolean(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCollections::route('/'),
        ];
    }

    /** @return array<int, TextInput|Textarea> */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required()->maxLength(120),
            TextInput::make("card_title.{$locale}")->label('Card title override')->maxLength(120)
                ->helperText('Optional — overrides the title shown on collection cards in the /collections grid. Leave blank to use the main title.'),
            Textarea::make("description.{$locale}")->label('Description')->required()->maxLength(220)->rows(2),
            TextInput::make("hero_image_alt.{$locale}")->label('Detail hero alt text')->maxLength(180),
        ];
    }

    /** @return array<int, TextInput|Textarea> */
    private static function detailLocalizedFields(string $locale): array
    {
        return [
            TextInput::make("detail_eyebrow.{$locale}")->label('Eyebrow')->maxLength(120),
            Textarea::make("detail_headline.{$locale}")->label('Headline')->rows(3)
                ->helperText('HTML allowed — use <span class="font-semibold italic text-accent-deep"> or text-accent-soft for styled emphasis.'),
            Textarea::make("detail_body.{$locale}")->label('Body')->rows(5),
            TextInput::make("detail_cta_label.{$locale}")->label('CTA label')->maxLength(80),
        ];
    }

    /** @return array<int, TextInput|Textarea> */
    private static function finishesLocalizedFields(string $locale): array
    {
        return [
            TextInput::make("finishes_headline.{$locale}")->label('Section headline')->maxLength(120),
            Textarea::make("finishes_body.{$locale}")->label('Section body')->rows(3),
        ];
    }

    /** @return array<int, TextInput|Textarea> */
    private static function quoteLocalizedFields(string $locale): array
    {
        return [
            Textarea::make("quote_text.{$locale}")->label('Quote text')->rows(3),
            TextInput::make("quote_context.{$locale}")->label('Context line')->maxLength(120),
            Textarea::make("quote_details.{$locale}")->label('Details')->rows(2),
        ];
    }

    /** @return array<int, TextInput> */
    private static function faqLocalizedFields(string $locale): array
    {
        return [
            TextInput::make("faq_heading.{$locale}")->label('FAQ heading')->maxLength(120),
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
