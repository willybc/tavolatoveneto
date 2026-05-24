<?php

namespace App\Filament\Resources\HomeHeroes;

use App\Filament\Resources\HomeHeroes\Pages\ManageHomeHeroes;
use App\Models\HomeHero;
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

class HomeHeroResource extends Resource
{
    protected static ?string $model = HomeHero::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Page Content';

    protected static ?string $modelLabel = 'Page Content';

    protected static ?string $pluralModelLabel = 'Page Content';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Content')
                    ->tabs([
                        Tab::make('English')
                            ->schema(static::localizedContentFields('en')),
                        Tab::make('Italian')
                            ->schema(static::localizedContentFields('it')),
                        Tab::make('Russian')
                            ->schema(static::localizedContentFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Hero media and action')
                    ->schema([
                        Placeholder::make('current_image')
                            ->label('Current image — desktop')
                            ->content(fn (?HomeHero $record): HtmlString => static::imagePreview($record?->image_path, 'images/home/1920x1200_home_naturally-dried-wood-flooring-naples.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('image_path')
                            ->label('Hero image — desktop (1920×1200)')
                            ->disk('public')
                            ->directory('home/hero')
                            ->visibility('public')
                            ->image()
                            ->imagePreviewHeight('260')
                            ->previewable()
                            ->openable()
                            ->downloadable()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(8192)
                            ->helperText('Upload a new JPG, PNG, or WebP image. Existing public images remain visible above.')
                            ->required(fn (?HomeHero $record): bool => blank($record?->image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                        Placeholder::make('current_mobile_image')
                            ->label('Current image — mobile')
                            ->content(fn (?HomeHero $record): HtmlString => static::imagePreview($record?->mobile_image_path, 'images/home/1200x1600_home_naturally-dried-wood-flooring-naples.webp'))
                            ->columnSpanFull(),
                        FileUpload::make('mobile_image_path')
                            ->label('Hero image — mobile (1200×1600)')
                            ->disk('public')
                            ->directory('home/hero')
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
                        TextInput::make('cta_url')
                            ->label('CTA URL')
                            ->required()
                            ->maxLength(255)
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
                TextColumn::make('eyebrow.en')
                    ->label('Eyebrow')
                    ->placeholder('Crafted in Italy'),
                TextColumn::make('headline_emphasis.en')
                    ->label('Emphasis')
                    ->placeholder('age'),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }

    public static function canCreate(): bool
    {
        return HomeHero::query()->doesntExist();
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
            'index' => ManageHomeHeroes::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedContentFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")
                ->label('Eyebrow')
                ->required()
                ->maxLength(80),
            TextInput::make("headline_prefix.{$locale}")
                ->label('Headline prefix')
                ->required()
                ->maxLength(120),
            TextInput::make("headline_emphasis.{$locale}")
                ->label('Headline emphasis')
                ->required()
                ->maxLength(80),
            TextInput::make("headline_suffix.{$locale}")
                ->label('Headline suffix')
                ->required()
                ->maxLength(120),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->maxLength(220)
                ->rows(3),
            TextInput::make("cta_label.{$locale}")
                ->label('CTA label')
                ->required()
                ->maxLength(80),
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
