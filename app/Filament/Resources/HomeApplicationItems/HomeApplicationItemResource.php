<?php

namespace App\Filament\Resources\HomeApplicationItems;

use App\Filament\Resources\HomeApplicationItems\Pages\ManageHomeApplicationItems;
use App\Models\HomeApplicationItem;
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

class HomeApplicationItemResource extends Resource
{
    protected static ?string $model = HomeApplicationItem::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 90;

    protected static ?string $navigationLabel = 'Application Items';

    protected static ?string $modelLabel = 'Application Item';

    protected static ?string $pluralModelLabel = 'Application Items';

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
                            ->content(fn (?HomeApplicationItem $record): HtmlString => static::imagePreview($record?->image_path, 'images/applications/1280x600_home_application_parquet_patterns_wood-flooring.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Application image')
                            ->disk('public')
                            ->directory('home/applications')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('220')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?HomeApplicationItem $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Layout')
                    ->schema([
                        Select::make('alignment')
                            ->label('Alignment')
                            ->options([
                                'left' => 'Left',
                                'right' => 'Right',
                            ])
                            ->required(),
                        Select::make('image_position')
                            ->label('Image position')
                            ->options([
                                'object-[50%_54%]' => 'Center 54%',
                                'object-[50%_55%]' => 'Center 55%',
                                'object-center' => 'Center',
                            ])
                            ->required(),
                        Select::make('overlay_variant')
                            ->label('Overlay')
                            ->options([
                                'soft' => 'Soft accent',
                                'warm' => 'Warm gradient',
                            ])
                            ->required(),
                        TextInput::make('content_offset')
                            ->label('Content offset classes')
                            ->helperText('Optional Tailwind offset, e.g. lg:ml-16 or lg:mr-[260px].')
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->required(),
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
                TextColumn::make('title.en')
                    ->label('Title')
                    ->searchable(),
                TextColumn::make('alignment')
                    ->label('Alignment')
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
            'index' => ManageHomeApplicationItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")
                ->label('Eyebrow')
                ->required()
                ->maxLength(100),
            TextInput::make("title.{$locale}")
                ->label('Title')
                ->required()
                ->maxLength(120),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->maxLength(300)
                ->rows(4),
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
