<?php

namespace App\Filament\Resources\TradeHeroes;

use App\Filament\Resources\TradeHeroes\Pages\ManageTradeHeroes;
use App\Models\TradeHero;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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

class TradeHeroResource extends Resource
{
    protected static ?string $model = TradeHero::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Trade';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Page Content';

    protected static ?string $modelLabel = 'Hero';

    protected static ?string $pluralModelLabel = 'Hero';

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
                Section::make('Hero media')
                    ->schema([
                        Placeholder::make('current_image')
                            ->label('Current image — desktop')
                            ->content(fn (?TradeHero $record): HtmlString => static::imagePreview($record?->image_path, 'images/trade/1920x1200_trade_architectural-wood-surfaces-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Hero image — desktop (1920×1200)')
                            ->disk('public')
                            ->directory('trade/hero')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('260')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->required(fn (?TradeHero $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                        Placeholder::make('current_mobile_image')
                            ->label('Current image — mobile')
                            ->content(fn (?TradeHero $record): HtmlString => static::imagePreview($record?->mobile_image_path, 'images/trade/1200x1600_trade_architectural-wood-surfaces-florida.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('mobile_image_path')
                            ->label('Hero image — mobile (1200×1600)')
                            ->disk('public')
                            ->directory('trade/hero')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('260')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->helperText('Portrait image for mobile and tablet (up to 1023px wide). Falls back to desktop image if empty.')
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                    ])
                    ->columns(12)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('headline_line_one.en')->label('Line one')->searchable(),
                TextColumn::make('headline_line_three.en')->label('Line three'),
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
        return TradeHero::query()->doesntExist();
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
            'index' => ManageTradeHeroes::route('/'),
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
                ->maxLength(80),
            TextInput::make("headline_line_one.{$locale}")
                ->label('Headline line one')
                ->required()
                ->maxLength(120),
            TextInput::make("headline_line_two.{$locale}")
                ->label('Headline line two')
                ->required()
                ->maxLength(120),
            TextInput::make("headline_line_three.{$locale}")
                ->label('Headline line three')
                ->required()
                ->maxLength(120),
            TextInput::make("headline_line_four.{$locale}")
                ->label('Headline line four')
                ->required()
                ->maxLength(120),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->maxLength(220)
                ->rows(3),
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
