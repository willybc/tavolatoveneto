<?php

namespace App\Filament\Resources\CollectionGalleryItems;

use App\Filament\Resources\CollectionGalleryItems\Pages\ManageCollectionGalleryItems;
use App\Models\Collection;
use App\Models\CollectionGalleryItem;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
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

class CollectionGalleryItemResource extends Resource
{
    protected static ?string $model = CollectionGalleryItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 36;

    protected static ?string $navigationLabel = 'Gallery Items';

    protected static ?string $modelLabel = 'Gallery Item';

    protected static ?string $pluralModelLabel = 'Gallery Items';

    protected static ?string $navigationParentItem = 'Collection Items';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Image')
                    ->schema([
                        Placeholder::make('current_slide_image')
                            ->label('Current slide image')
                            ->content(fn (?CollectionGalleryItem $record): HtmlString => static::imagePreview($record?->image_path, 'images/collections/page-gallery/1920x1000_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Slide image (desktop — 1920×1000)')
                            ->disk('public')
                            ->directory('collections/gallery')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?CollectionGalleryItem $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                        Placeholder::make('current_mobile_image')
                            ->label('Current mobile slide image')
                            ->content(fn (?CollectionGalleryItem $record): HtmlString => static::imagePreview($record?->mobile_image_path, 'images/collections/page-gallery/1280x800_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('mobile_image_path')
                            ->label('Slide image (mobile — 700×700)')
                            ->disk('public')
                            ->directory('collections/gallery')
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
                        Placeholder::make('current_thumbnail_image')
                            ->label('Current thumbnail image')
                            ->content(fn (?CollectionGalleryItem $record): HtmlString => static::imagePreview($record?->thumbnail_image_path ?: $record?->image_path, 'images/collections/page-gallery/900x900_carrousel_collections_wideplanks_1_wide-plank-european-oak-flooring.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('thumbnail_image_path')
                            ->label('Thumbnail image')
                            ->disk('public')
                            ->directory('collections/gallery')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?CollectionGalleryItem $record): bool => blank($record?->thumbnail_image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Tabs::make('Alt Text')
                    ->tabs([
                        Tab::make('English')->schema([TextInput::make('alt_text.en')->label('Alt text')->maxLength(200)]),
                        Tab::make('Italian')->schema([TextInput::make('alt_text.it')->label('Alt text')->maxLength(200)]),
                        Tab::make('Russian')->schema([TextInput::make('alt_text.ru')->label('Alt text')->maxLength(200)]),
                    ])
                    ->columnSpanFull(),
                Section::make('Settings')
                    ->schema([
                        Select::make('collection_id')
                            ->label('Collection')
                            ->options(fn (): array => Collection::query()->orderBy('sort_order')->pluck('title', 'id')->map(fn ($v) => data_get($v, 'en') ?? '')->all())
                            ->required()
                            ->searchable(),
                        Select::make('layout_variant')
                            ->label('Layout')
                            ->options([
                                'featured' => 'Featured (main slide)',
                                'standard' => 'Standard (thumbnail)',
                            ])
                            ->default('standard')
                            ->required(),
                        TextInput::make('sort_order')->label('Sort order')->numeric()->required()->default(10),
                        Toggle::make('is_visible')->label('Visible')->default(true),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('collection.title.en')->label('Collection')->sortable(),
                TextColumn::make('alt_text.en')->label('Alt text')->limit(50),
                TextColumn::make('layout_variant')->label('Layout')->badge(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
            ])
            ->defaultSort('collection_id')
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
            'index' => ManageCollectionGalleryItems::route('/'),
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
