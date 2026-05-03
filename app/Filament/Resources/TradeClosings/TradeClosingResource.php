<?php

namespace App\Filament\Resources\TradeClosings;

use App\Filament\Resources\TradeClosings\Pages\ManageTradeClosings;
use App\Models\TradeClosing;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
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

class TradeClosingResource extends Resource
{
    protected static ?string $model = TradeClosing::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Trade';

    protected static ?int $navigationSort = 70;

    protected static ?string $navigationLabel = 'Closing';

    protected static ?string $navigationParentItem = 'Page Content';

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
                Section::make('Links')
                    ->schema([
                        Repeater::make('links')
                            ->relationship('links')
                            ->orderColumn('sort_order')
                            ->schema([
                                TextInput::make('url')
                                    ->label('URL')
                                    ->required()
                                    ->maxLength(255),
                                Toggle::make('is_visible')
                                    ->label('Visible')
                                    ->default(true),
                                Tabs::make('Link content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::linkFields('en')),
                                        Tab::make('Italian')->schema(static::linkFields('it')),
                                        Tab::make('Russian')->schema(static::linkFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['label']['en'] ?? null)
                            ->columns(2)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('eyebrow.en')->label('Eyebrow'),
                TextColumn::make('headline_emphasis.en')->label('Emphasis')->searchable(),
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
        return TradeClosing::query()->doesntExist();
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
            'index' => ManageTradeClosings::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
            TextInput::make("headline_line_one.{$locale}")->label('Headline line one')->required()->maxLength(120),
            TextInput::make("headline_line_two.{$locale}")->label('Headline line two')->required()->maxLength(120),
            TextInput::make("headline_prefix.{$locale}")->label('Headline prefix')->required()->maxLength(120),
            TextInput::make("headline_emphasis.{$locale}")->label('Headline emphasis')->required()->maxLength(120),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function linkFields(string $locale): array
    {
        return [
            TextInput::make("label.{$locale}")->label('Label')->required()->maxLength(120),
        ];
    }
}
