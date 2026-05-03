<?php

namespace App\Filament\Resources\CollectionSpecificationHeaders;

use App\Filament\Resources\CollectionSpecificationHeaders\Pages\ManageCollectionSpecificationHeaders;
use App\Models\CollectionPage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class CollectionSpecificationHeaderResource extends Resource
{
    protected static ?string $model = CollectionPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 50;

    protected static ?string $navigationLabel = 'Specification Header';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $slug = 'collection-specification-header';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Specification heading')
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
                TextColumn::make('specifications_eyebrow.en')->label('Eyebrow')->searchable(),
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
            'index' => ManageCollectionSpecificationHeaders::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("specifications_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
        ];
    }
}
