<?php

namespace App\Filament\Resources\CollectionSpecificationItems;

use App\Filament\Resources\CollectionSpecificationItems\Pages\ManageCollectionSpecificationItems;
use App\Models\CollectionPage;
use App\Models\CollectionSpecificationItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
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

class CollectionSpecificationItemResource extends Resource
{
    protected static ?string $model = CollectionSpecificationItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 50;

    protected static ?string $navigationLabel = 'Specification Items';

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
                Section::make('Settings')
                    ->schema([
                        Hidden::make('collection_page_id')
                            ->default(fn (): ?int => CollectionPage::query()->value('id'))
                            ->required(),
                        TextInput::make('sort_order')->label('Sort order')->numeric()->required(),
                        Toggle::make('is_visible')->label('Visible')->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('label.en')->label('Label')->searchable(),
                TextColumn::make('value.en')->label('Value')->limit(60),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
            ])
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
            'index' => ManageCollectionSpecificationItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("label.{$locale}")->label('Label')->required()->maxLength(120),
            TextInput::make("value.{$locale}")->label('Value')->required()->maxLength(180),
        ];
    }
}
