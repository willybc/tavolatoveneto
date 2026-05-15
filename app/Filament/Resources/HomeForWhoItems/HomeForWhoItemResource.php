<?php

namespace App\Filament\Resources\HomeForWhoItems;

use App\Filament\Resources\HomeForWhoItems\Pages\ManageHomeForWhoItems;
use App\Models\HomeForWhoItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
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

class HomeForWhoItemResource extends Resource
{
    protected static ?string $model = HomeForWhoItem::class;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 110;

    protected static ?string $navigationLabel = 'For Who Items';

    protected static ?string $modelLabel = 'For Who Item';

    protected static ?string $pluralModelLabel = 'For Who Items';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Content')
                    ->tabs([
                        Tab::make('English')
                            ->schema(static::localizedFields('en')),
                        Tab::make('Italian')
                            ->schema(static::localizedFields('it')),
                        Tab::make('Russian')
                            ->schema(static::localizedFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Layout and action')
                    ->schema([
                        TextInput::make('display_number')
                            ->label('Display number')
                            ->required()
                            ->maxLength(10),
                        TextInput::make('cta_url')
                            ->label('CTA URL')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->required(),
                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_number')
                    ->label('Number')
                    ->sortable(),
                TextColumn::make('title.en')
                    ->label('Title')
                    ->searchable(),
                TextColumn::make('sort_order')
                    ->label('Order')
                    ->sortable(),
                IconColumn::make('is_visible')
                    ->label('Visible')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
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
            'index' => ManageHomeForWhoItems::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea|TagsInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")
                ->label('Title')
                ->required()
                ->maxLength(120),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->maxLength(320)
                ->rows(4),
            TagsInput::make("bullets.{$locale}")
                ->label('Bullets')
                ->required()
                ->helperText('Add one dash line per tag; the public page adds the dash automatically.')
                ->columnSpanFull(),
            TextInput::make("cta_label.{$locale}")
                ->label('CTA label')
                ->required()
                ->maxLength(120),
        ];
    }
}
