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
                            ->required(fn (?CollectionPage $record): bool => blank($record?->hero_image_path))
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->columnSpanFull(),
                        Toggle::make('is_visible')->label('Page visible')->default(true),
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

    private static function imagePreview(?string $path, string $fallback): HtmlString
    {
        $url = PublicImage::url($path, $fallback);

        return new HtmlString(
            '<img src="'.e($url).'" alt="" style="max-width: 100%; max-height: 260px; object-fit: cover; border-radius: 8px;">',
        );
    }
}
