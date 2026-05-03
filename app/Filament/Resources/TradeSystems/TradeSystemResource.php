<?php

namespace App\Filament\Resources\TradeSystems;

use App\Filament\Resources\TradeSystems\Pages\ManageTradeSystems;
use App\Models\TradeSystem;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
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
use Illuminate\Database\Eloquent\Model;

class TradeSystemResource extends Resource
{
    protected static ?string $model = TradeSystem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Trade';

    protected static ?int $navigationSort = 30;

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
                Section::make('System items')
                    ->schema([
                        Repeater::make('items')
                            ->relationship('items')
                            ->orderColumn('sort_order')
                            ->schema([
                                TextInput::make('display_number')
                                    ->label('Display number')
                                    ->required()
                                    ->maxLength(10),
                                Toggle::make('is_visible')
                                    ->label('Visible')
                                    ->default(true),
                                Tabs::make('Item content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::itemFields('en')),
                                        Tab::make('Italian')->schema(static::itemFields('it')),
                                        Tab::make('Russian')->schema(static::itemFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['title']['en'] ?? null)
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
        return TradeSystem::query()->doesntExist();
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
            'index' => ManageTradeSystems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")
                ->label('Eyebrow')
                ->required()
                ->maxLength(120),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea|TagsInput>
     */
    private static function itemFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required()->maxLength(120),
            Textarea::make("body.{$locale}")->label('Body')->required()->rows(4)->maxLength(320),
            TagsInput::make("bullets.{$locale}")->label('Bullets')->required()->columnSpanFull(),
        ];
    }
}
