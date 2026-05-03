<?php

namespace App\Filament\Resources\CollectionPageContents;

use App\Filament\Resources\CollectionPageContents\Pages\ManageCollectionPageContents;
use App\Models\CollectionPage;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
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
                                    ->tabs([
                                        Tab::make('English')->schema(static::heroFields('en')),
                                        Tab::make('Italian')->schema(static::heroFields('it')),
                                        Tab::make('Russian')->schema(static::heroFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                                Section::make('Hero media')
                                    ->schema([
                                        Placeholder::make('current_image')
                                            ->label('Current image')
                                            ->content(fn (?CollectionPage $record): HtmlString => static::imagePreview($record?->hero_image_path, 'images/collections/hero.png'))
                                            ->columnSpanFull(),
                                        FileUpload::make('hero_image_path')
                                            ->label('Hero image')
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
                                            ->required()
                                            ->columnSpanFull(),
                                        Toggle::make('is_visible')->label('Page visible')->default(true),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Story')
                            ->schema([
                                Tabs::make('Story content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::storyFields('en')),
                                        Tab::make('Italian')->schema(static::storyFields('it')),
                                        Tab::make('Russian')->schema(static::storyFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Collections Header')
                            ->schema([
                                Tabs::make('Header content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::collectionsHeaderFields('en')),
                                        Tab::make('Italian')->schema(static::collectionsHeaderFields('it')),
                                        Tab::make('Russian')->schema(static::collectionsHeaderFields('ru')),
                                    ])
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
                                    ->tabs([
                                        Tab::make('English')->schema(static::finishFields('en')),
                                        Tab::make('Italian')->schema(static::finishFields('it')),
                                        Tab::make('Russian')->schema(static::finishFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                                Section::make('Action')
                                    ->schema([
                                        TextInput::make('finish_cta_url')->label('CTA URL')->required()->maxLength(255),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                        Tab::make('Specification Data')
                            ->schema([
                                Tabs::make('Specification heading')
                                    ->tabs([
                                        Tab::make('English')->schema(static::specificationHeadingFields('en')),
                                        Tab::make('Italian')->schema(static::specificationHeadingFields('it')),
                                        Tab::make('Russian')->schema(static::specificationHeadingFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                                Repeater::make('specifications')
                                    ->schema([
                                        Tabs::make('Specification content')
                                            ->tabs([
                                                Tab::make('English')->schema(static::specificationFields('en')),
                                                Tab::make('Italian')->schema(static::specificationFields('it')),
                                                Tab::make('Russian')->schema(static::specificationFields('ru')),
                                            ])
                                            ->columnSpanFull(),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['label']['en'] ?? null)
                                    ->reorderable()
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
                TextColumn::make('collections_eyebrow.en')->label('Collections heading'),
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
    private static function collectionsHeaderFields(string $locale): array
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
    private static function specificationHeadingFields(string $locale): array
    {
        return [
            TextInput::make("specifications_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function specificationFields(string $locale): array
    {
        return [
            TextInput::make("label.{$locale}")->label('Label')->required()->maxLength(120),
            TextInput::make("value.{$locale}")->label('Value')->required()->maxLength(180),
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
