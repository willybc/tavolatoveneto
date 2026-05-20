<?php

namespace App\Filament\Resources\CollectionFaqItems;

use App\Filament\Resources\CollectionFaqItems\Pages\ManageCollectionFaqItems;
use App\Models\Collection;
use App\Models\CollectionFaqItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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

class CollectionFaqItemResource extends Resource
{
    protected static ?string $model = CollectionFaqItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedQuestionMarkCircle;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 38;

    protected static ?string $navigationLabel = 'Collection FAQ Items';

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
                            ->options(fn (): array => Collection::query()
                                ->orderBy('sort_order')
                                ->get()
                                ->mapWithKeys(fn (Collection $collection): array => [
                                    $collection->id => (string) data_get($collection->title, 'en', $collection->slug),
                                ])
                                ->all())
                            ->searchable()
                            ->required(),
                        TextInput::make('sort_order')->label('Sort order')->numeric()->required(),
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
                TextColumn::make('collection.title.en')->label('Collection')->searchable(),
                TextColumn::make('question.en')->label('Question')->searchable()->limit(80),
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
            'index' => ManageCollectionFaqItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("question.{$locale}")->label('Question')->required()->maxLength(255),
            Textarea::make("answer.{$locale}")->label('Answer')->required()->rows(5)->maxLength(1200),
        ];
    }
}
