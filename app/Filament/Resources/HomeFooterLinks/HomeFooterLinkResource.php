<?php

namespace App\Filament\Resources\HomeFooterLinks;

use App\Filament\Resources\HomeFooterLinks\Pages\ManageHomeFooterLinks;
use App\Models\HomeFooterLink;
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

class HomeFooterLinkResource extends Resource
{
    protected static ?string $model = HomeFooterLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedLink;

    protected static string|\UnitEnum|null $navigationGroup = 'Navigation';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Footer Links';

    protected static ?string $modelLabel = 'Footer Link';

    protected static ?string $pluralModelLabel = 'Footer Links';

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
                        Select::make('section')
                            ->label('Section')
                            ->options([
                                'collections' => 'Collections',
                                'applications' => 'Applications',
                                'trade' => 'Trade',
                                'legal' => 'Legal',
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
                TextColumn::make('section')
                    ->label('Section')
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
            ->defaultSort('section')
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
            'index' => ManageHomeFooterLinks::route('/'),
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
