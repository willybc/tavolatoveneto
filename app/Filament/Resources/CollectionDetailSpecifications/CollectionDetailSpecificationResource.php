<?php

namespace App\Filament\Resources\CollectionDetailSpecifications;

use App\Filament\Resources\CollectionDetailSpecifications\Pages\ManageCollectionDetailSpecifications;
use App\Models\Collection;
use App\Models\CollectionDetailSpecification;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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

class CollectionDetailSpecificationResource extends Resource
{
    protected static ?string $model = CollectionDetailSpecification::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedListBullet;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 32;

    protected static ?string $navigationLabel = 'Detail Specs';

    protected static ?string $modelLabel = 'Detail Specification';

    protected static ?string $pluralModelLabel = 'Detail Specifications';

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
                TextColumn::make('label.en')->label('Label')->searchable(),
                TextColumn::make('value.en')->label('Value')->limit(60),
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
            'index' => ManageCollectionDetailSpecifications::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("label.{$locale}")->label('Label')->required()->maxLength(120),
            TextInput::make("value.{$locale}")->label('Value')->required()->maxLength(220),
        ];
    }
}
