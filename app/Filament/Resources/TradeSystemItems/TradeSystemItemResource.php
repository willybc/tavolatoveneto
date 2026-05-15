<?php

namespace App\Filament\Resources\TradeSystemItems;

use App\Filament\Resources\TradeSystemItems\Pages\ManageTradeSystemItems;
use App\Models\TradeSystem;
use App\Models\TradeSystemItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TagsInput;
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

class TradeSystemItemResource extends Resource
{
    protected static ?string $model = TradeSystemItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Trade';

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'System Items';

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
                        Hidden::make('trade_system_id')
                            ->default(fn (): ?int => TradeSystem::query()->value('id'))
                            ->required(),
                        TextInput::make('display_number')->label('Display number')->required()->maxLength(10),
                        TextInput::make('sort_order')->label('Sort order')->numeric()->required(),
                        Toggle::make('is_visible')->label('Visible')->default(true),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_number')->label('Number')->sortable(),
                TextColumn::make('title.en')->label('Title')->searchable(),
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
            'index' => ManageTradeSystemItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea|TagsInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required()->maxLength(120),
            Textarea::make("body.{$locale}")->label('Body')->required()->rows(4)->maxLength(320),
            TagsInput::make("bullets.{$locale}")->label('Bullets')->required()->columnSpanFull(),
        ];
    }
}
