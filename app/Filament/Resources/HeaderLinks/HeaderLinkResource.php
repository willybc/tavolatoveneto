<?php

namespace App\Filament\Resources\HeaderLinks;

use App\Filament\Resources\HeaderLinks\Pages\ManageHeaderLinks;
use App\Models\HeaderLink;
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

class HeaderLinkResource extends Resource
{
    protected static ?string $model = HeaderLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static string|\UnitEnum|null $navigationGroup = 'Navigation';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Header Links';

    protected static ?string $modelLabel = 'Header Link';

    protected static ?string $pluralModelLabel = 'Header Links';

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
                        Select::make('position')
                            ->label('Position')
                            ->options([
                                'left' => 'Left',
                                'right' => 'Right',
                            ])
                            ->required(),
                        TextInput::make('url')
                            ->label('URL')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->required(),
                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('position')
                    ->label('Position')
                    ->badge()
                    ->sortable(),
                TextColumn::make('label.en')
                    ->label('Label')
                    ->searchable(),
                TextColumn::make('url')
                    ->label('URL'),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->defaultSort('position')
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageHeaderLinks::route('/'),
        ];
    }

    /** @return array<int, TextInput> */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("label.{$locale}")
                ->label('Label')
                ->required()
                ->maxLength(80),
        ];
    }
}
