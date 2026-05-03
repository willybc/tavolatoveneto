<?php

namespace App\Filament\Resources\CollectionHeaders;

use App\Filament\Resources\CollectionHeaders\Pages\ManageCollectionHeaders;
use App\Models\CollectionPage;
use BackedEnum;
use Filament\Actions\EditAction;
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

class CollectionHeaderResource extends Resource
{
    protected static ?string $model = CollectionPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 30;

    protected static ?string $navigationLabel = 'Collections Header';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $slug = 'collection-header';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Header content')
                    ->tabs([
                        Tab::make('English')->schema(static::localizedFields('en')),
                        Tab::make('Italian')->schema(static::localizedFields('it')),
                        Tab::make('Russian')->schema(static::localizedFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Action')
                    ->schema([
                        TextInput::make('collections_cta_url')->label('CTA URL')->required()->maxLength(255),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('collections_eyebrow.en')->label('Eyebrow')->searchable(),
                TextColumn::make('collections_cta_label.en')->label('CTA label'),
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
            'index' => ManageCollectionHeaders::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("collections_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
            TextInput::make("collections_cta_label.{$locale}")->label('CTA label')->required()->maxLength(120),
        ];
    }
}
