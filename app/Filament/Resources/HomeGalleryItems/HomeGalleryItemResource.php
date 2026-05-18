<?php

namespace App\Filament\Resources\HomeGalleryItems;

use App\Filament\Resources\HomeGalleryItems\Pages\ManageHomeGalleryItems;
use App\Models\HomeGalleryItem;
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

class HomeGalleryItemResource extends Resource
{
    protected static ?string $model = HomeGalleryItem::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 120;

    protected static ?string $navigationLabel = 'Gallery Items';

    protected static ?string $modelLabel = 'Gallery Item';

    protected static ?string $pluralModelLabel = 'Gallery Items';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Alt text')
                    ->tabs([
                        Tab::make('English')
                            ->schema(static::localizedFields('en')),
                        Tab::make('Italian')
                            ->schema(static::localizedFields('it')),
                        Tab::make('Russian')
                            ->schema(static::localizedFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Image')
                    ->schema([
                        Placeholder::make('current_image')
                            ->label('Current image')
                            ->content(fn (?HomeGalleryItem $record): HtmlString => static::imagePreview($record?->image_path, 'images/gallery/1920x1000_carrousel_home_1_luxury-wood-flooring-naples-fl.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Gallery image')
                            ->disk('public')
                            ->directory('home/gallery')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?HomeGalleryItem $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Layout')
                    ->schema([
                        Select::make('layout_variant')
                            ->label('Layout')
                            ->options([
                                'featured' => 'Featured',
                                'standard' => 'Standard',
                            ])
                            ->required(),
                        Select::make('image_position')
                            ->label('Image crop')
                            ->options([
                                'h-[135.16%] w-[112.5%] left-0 top-[-19.41%] object-cover' => 'Gallery featured crop',
                                'inset-0 size-full object-cover' => 'Gallery bottom left crop',
                                'h-[169.88%] w-[106.36%] left-[-2.54%] top-[-40.02%] object-cover' => 'Gallery bottom center crop',
                                'h-[160.41%] w-full left-0 top-[-36.29%] object-cover' => 'Gallery bottom right crop',
                                'object-center' => 'Center',
                                'object-[50%_50%]' => 'Center 50%',
                                'object-[50%_55%]' => 'Center 55%',
                                'object-[50%_58%]' => 'Center 58%',
                            ])
                            ->required(),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->required(),
                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('alt_text.en')
                    ->label('Alt text')
                    ->placeholder('Decorative image')
                    ->searchable(),
                TextColumn::make('layout_variant')
                    ->label('Layout')
                    ->badge(),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageHomeGalleryItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("alt_text.{$locale}")
                ->label('Alt text')
                ->maxLength(120),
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
