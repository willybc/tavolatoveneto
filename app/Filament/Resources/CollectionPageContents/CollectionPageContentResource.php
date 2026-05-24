<?php

namespace App\Filament\Resources\CollectionPageContents;

use App\Filament\Resources\CollectionPageContents\Pages\ManageCollectionPageContents;
use App\Models\CollectionPage;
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
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;

class CollectionPageContentResource extends Resource
{
    protected static ?string $model = CollectionPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Page Content';

    protected static ?string $modelLabel = 'Page Content';

    protected static ?string $pluralModelLabel = 'Page Content';

    protected static ?string $slug = 'collection-page-content';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Page sections')
                    ->tabs([
                        Tab::make('Hero')
                            ->schema([
                                Tabs::make('Hero content')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::heroFields($locale)))
                                    ->columnSpanFull(),
                                Section::make('Hero media')
                                    ->schema([
                                        Placeholder::make('current_image')
                                            ->label('Current image')
                                            ->content(fn (?CollectionPage $record): HtmlString => static::imagePreview($record?->hero_image_path, 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp'))
                                            ->columnSpanFull(),
                                        FileUpload::make('hero_image_path')
                                            ->label('Hero image — desktop (1920×1200)')
                                            ->disk('public')
                                            ->directory('collections')
                                            ->visibility('public')
                                            ->image()
                                            ->imagePreviewHeight('260')
                                            ->previewable()
                                            ->openable()
                                            ->downloadable()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(8192)
                                            ->required(fn (?CollectionPage $record): bool => blank($record?->hero_image_path))
                                            ->dehydrated(fn ($state): bool => filled($state))
                                            ->columnSpanFull(),
                                        Placeholder::make('current_mobile_hero_image')
                                            ->label('Current mobile hero image')
                                            ->content(fn (?CollectionPage $record): HtmlString => static::imagePreview($record?->mobile_hero_image_path, 'images/collections/1800x2400_collection_luxury-wood-flooring-collections.webp'))
                                            ->columnSpanFull(),
                                        FileUpload::make('mobile_hero_image_path')
                                            ->label('Hero image — mobile (1200×1600)')
                                            ->disk('public')
                                            ->directory('collections')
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
                                        Toggle::make('is_visible')->label('Page visible')->default(true),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Story')
                            ->schema([
                                Tabs::make('Story content')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::storyFields($locale)))
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Collections Grid')
                            ->schema([
                                Tabs::make('Collections grid content')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::collectionsGridFields($locale)))
                                    ->columnSpanFull(),
                                Section::make('Action')
                                    ->schema([
                                        TextInput::make('collections_cta_url')->label('CTA URL')->required()->maxLength(255),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Finish')
                            ->schema([
                                Tabs::make('Finish content')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::finishFields($locale)))
                                    ->columnSpanFull(),
                                Section::make('Action')
                                    ->schema([
                                        TextInput::make('finish_cta_url')->label('CTA URL')->required()->maxLength(255),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Specifications')
                            ->schema([
                                Tabs::make('Specification heading')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::specificationFields($locale)))
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('FAQ')
                            ->schema([
                                Tabs::make('FAQ heading')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::faqFields($locale)))
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('SEO')
                            ->schema([
                                Tabs::make('SEO content')
                                    ->tabs(static::localizedTabs(fn (string $locale): array => static::seoFields($locale)))
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('hero_title.en')->label('Hero title')->searchable(),
                TextColumn::make('hero_body.en')->label('Hero body')->limit(70),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
                TextColumn::make('updated_at')->label('Updated')->dateTime()->sortable(),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function canCreate(): bool
    {
        return CollectionPage::query()->doesntExist();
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
            'index' => ManageCollectionPageContents::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function heroFields(string $locale): array
    {
        return [
            TextInput::make("hero_title.{$locale}")->label('Title')->required()->maxLength(120),
            Textarea::make("hero_body.{$locale}")->label('Body')->required()->rows(3)->maxLength(260),
        ];
    }

    /**
     * @return array<int, Textarea>
     */
    private static function storyFields(string $locale): array
    {
        return [
            Textarea::make("story_headline.{$locale}")->label('Headline')->required()->rows(3)->maxLength(160),
            Textarea::make("story_paragraph_one.{$locale}")->label('Paragraph one')->required()->rows(4)->maxLength(420),
            Textarea::make("story_paragraph_two.{$locale}")->label('Paragraph two')->required()->rows(3)->maxLength(260),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function collectionsGridFields(string $locale): array
    {
        return [
            TextInput::make("collections_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
            TextInput::make("collections_cta_label.{$locale}")->label('CTA label')->required()->maxLength(120),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function finishFields(string $locale): array
    {
        return [
            TextInput::make("finish_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
            TextInput::make("finish_headline_first.{$locale}")->label('Headline first line')->required()->maxLength(120),
            TextInput::make("finish_headline_emphasis.{$locale}")->label('Headline emphasis')->required()->maxLength(120),
            Textarea::make("finish_headline_rest.{$locale}")->label('Headline rest')->required()->rows(2)->maxLength(160),
            Textarea::make("finish_body.{$locale}")->label('Body')->required()->rows(4)->maxLength(520),
            TextInput::make("finish_cta_label.{$locale}")->label('CTA label')->required()->maxLength(120),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function specificationFields(string $locale): array
    {
        return [
            TextInput::make("specifications_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function faqFields(string $locale): array
    {
        return [
            TextInput::make("faq_heading.{$locale}")->label('FAQ heading')->nullable()->maxLength(120),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function seoFields(string $locale): array
    {
        return [
            TextInput::make("meta_title.{$locale}")->label('Meta title')->required()->maxLength(120),
            Textarea::make("meta_description.{$locale}")->label('Meta description')->required()->rows(3)->maxLength(220),
            TextInput::make("image_alt.{$locale}")->label('Hero image alt text')->required()->maxLength(180),
        ];
    }

    /**
     * @param  callable(string): array<int, mixed>  $fields
     * @return array<int, Tab>
     */
    private static function localizedTabs(callable $fields): array
    {
        return [
            Tab::make('English')->schema($fields('en')),
            Tab::make('Italian')->schema($fields('it')),
            Tab::make('Russian')->schema($fields('ru')),
        ];
    }

    private static function imagePreview(?string $path, string $fallback): HtmlString
    {
        $url = PublicImage::url($path, $fallback);

        return new HtmlString(
            '<img src="'.e($url).'" alt="" style="max-width: 100%; max-height: 260px; object-fit: cover; border-radius: 8px;">',
        );
    }
}
