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
                            ->content(fn (?Collection $record): HtmlString => static::imagePreview($record?->image_path, 'images/collections/wide-planks.png'))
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
                            ->content(fn (?Collection $record): HtmlString => static::imagePreview($record?->hero_image_path, $record?->image_path ?: 'images/collections/wide-planks.png'))
                            ->columnSpanFull(),
                        FileUpload::make('hero_image_path')
                            ->label('Detail page hero image')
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
                IconColumn::make('show_on_home')->label('Home')->boolean(),
                TextColumn::make('home_sort_order')->label('Home order')->sortable(),
                IconColumn::make('show_in_footer')->label('Footer')->boolean(),
                TextColumn::make('footer_sort_order')->label('Footer order')->sortable(),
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

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required()->maxLength(120),
            Textarea::make("description.{$locale}")->label('Description')->required()->maxLength(220)->rows(2),
            TextInput::make("hero_image_alt.{$locale}")->label('Detail hero alt text')->maxLength(180),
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
