<?php

namespace App\Filament\Resources\CollectionStories;

use App\Filament\Resources\CollectionStories\Pages\ManageCollectionStories;
use App\Models\CollectionPage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CollectionStoryResource extends Resource
{
    protected static ?string $model = CollectionPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Story Section';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $slug = 'collection-story';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Story content')
                    ->tabs([
                        Tab::make('English')->schema(static::localizedFields('en')),
                        Tab::make('Italian')->schema(static::localizedFields('it')),
                        Tab::make('Russian')->schema(static::localizedFields('ru')),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('story_headline.en')->label('Headline')->limit(60),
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
        return false;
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
            'index' => ManageCollectionStories::route('/'),
        ];
    }

    /**
     * @return array<int, Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            Textarea::make("story_headline.{$locale}")->label('Headline')->required()->rows(3)->maxLength(160),
            Textarea::make("story_paragraph_one.{$locale}")->label('Paragraph one')->required()->rows(4)->maxLength(420),
            Textarea::make("story_paragraph_two.{$locale}")->label('Paragraph two')->required()->rows(3)->maxLength(260),
        ];
    }
}
