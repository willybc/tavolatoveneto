<?php

namespace App\Filament\Resources\CollectionSeo;

use App\Filament\Resources\CollectionSeo\Pages\ManageCollectionSeo;
use App\Models\CollectionPage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CollectionSeoResource extends Resource
{
    protected static ?string $model = CollectionPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMagnifyingGlass;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 90;

    protected static ?string $navigationLabel = 'SEO';

    protected static ?string $modelLabel = 'SEO';

    protected static ?string $pluralModelLabel = 'SEO';

    protected static ?string $slug = 'collection-seo';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('SEO content')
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
                TextColumn::make('meta_title.en')->label('Meta title')->searchable(),
                TextColumn::make('meta_description.en')->label('Meta description')->limit(80),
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
            'index' => ManageCollectionSeo::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("meta_title.{$locale}")->label('Meta title')->required()->maxLength(120),
            Textarea::make("meta_description.{$locale}")->label('Meta description')->required()->rows(3)->maxLength(220),
            TextInput::make("image_alt.{$locale}")->label('Hero image alt text')->required()->maxLength(180),
        ];
    }
}
