<?php

namespace App\Filament\Resources\CollectionItemFinishes;

use App\Filament\Resources\CollectionItemFinishes\Pages\ManageCollectionItemFinishes;
use App\Models\Collection;
use App\Models\CollectionFinish;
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

class CollectionItemFinishResource extends Resource
{
    protected static ?string $model = CollectionFinish::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 34;

    protected static ?string $navigationLabel = 'Item Finishes';

    protected static ?string $modelLabel = 'Item Finish';

    protected static ?string $pluralModelLabel = 'Item Finishes';

    protected static ?string $navigationParentItem = 'Collection Items';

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
                            ->content(fn (?CollectionFinish $record): HtmlString => static::imagePreview($record?->image_path, 'images/collections/1280x1000_card_feature_wideplanks_wide-plank-european-oak-flooring-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Finish image')
                            ->disk('public')
                            ->directory('collections/finishes')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?CollectionFinish $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Settings')
                    ->schema([
                        Select::make('collection_id')
                            ->label('Collection')
                            ->options(fn (): array => Collection::query()->orderBy('sort_order')->pluck('title', 'id')->map(fn ($v) => data_get($v, 'en') ?? '')->all())
                            ->required()
                            ->searchable(),
                        TextInput::make('sort_order')->label('Sort order')->numeric()->required()->default(10),
                        Toggle::make('is_visible')->label('Visible')->default(true),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('collection.title.en')->label('Collection')->sortable(),
                TextColumn::make('name.en')->label('Name')->searchable(),
                TextColumn::make('subtitle.en')->label('Subtitle')->limit(50),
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
            'index' => ManageCollectionItemFinishes::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("name.{$locale}")->label('Name')->required()->maxLength(120),
            TextInput::make("subtitle.{$locale}")->label('Subtitle')->maxLength(120),
            Textarea::make("description.{$locale}")->label('Description')->rows(3)->maxLength(400),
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
