<?php

namespace App\Filament\Resources\HomeMaterialItems;

use App\Filament\Resources\HomeMaterialItems\Pages\ManageHomeMaterialItems;
use App\Models\HomeMaterialItem;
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

class HomeMaterialItemResource extends Resource
{
    protected static ?string $model = HomeMaterialItem::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 70;

    protected static ?string $navigationLabel = 'Material Items';

    protected static ?string $modelLabel = 'Material Item';

    protected static ?string $pluralModelLabel = 'Material Items';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Content')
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
                            ->content(fn (?HomeMaterialItem $record): HtmlString => static::imagePreview($record?->image_path, 'images/materials/800x1200_card_vertical_planks_engineered-european-oak-flooring.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Material image')
                            ->disk('public')
                            ->directory('home/materials')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?HomeMaterialItem $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Layout')
                    ->schema([
                        Select::make('image_position')
                            ->label('Image position')
                            ->options([
                                'object-[50%_33%]' => 'Upper center',
                                'object-[50%_55%]' => 'Lower center',
                                'object-[50%_50%]' => 'Center',
                                'object-[50%_30%]' => 'Top center',
                            ])
                            ->required(),
                        TextInput::make('cta_url')
                            ->label('Target URL')
                            ->required()
                            ->maxLength(255),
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
                TextColumn::make('title.en')
                    ->label('Title')
                    ->searchable(),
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
            'index' => ManageHomeMaterialItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")
                ->label('Title')
                ->required()
                ->maxLength(80),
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
