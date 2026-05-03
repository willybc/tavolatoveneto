<?php

namespace App\Filament\Resources\TradeStories;

use App\Filament\Resources\TradeStories\Pages\ManageTradeStories;
use App\Models\TradeStory;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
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

class TradeStoryResource extends Resource
{
    protected static ?string $model = TradeStory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Trade';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Story';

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
                Section::make('Paragraphs')
                    ->schema([
                        Repeater::make('paragraphs')
                            ->relationship('paragraphs')
                            ->orderColumn('sort_order')
                            ->schema([
                                Tabs::make('Paragraph content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::paragraphFields('en')),
                                        Tab::make('Italian')->schema(static::paragraphFields('it')),
                                        Tab::make('Russian')->schema(static::paragraphFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                                Toggle::make('is_visible')
                                    ->label('Visible')
                                    ->default(true),
                            ])
                            ->itemLabel(fn (array $state): ?string => $state['body']['en'] ?? null)
                            ->columns(1)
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
                TextColumn::make('headline_line_one.en')->label('Line one'),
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
        return TradeStory::query()->doesntExist();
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
            'index' => ManageTradeStories::route('/'),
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
            TextInput::make("headline_line_three.{$locale}")->label('Headline line three')->required()->maxLength(120),
            TextInput::make("headline_line_four.{$locale}")->label('Headline line four')->required()->maxLength(120),
        ];
    }

    /**
     * @return array<int, Textarea>
     */
    private static function paragraphFields(string $locale): array
    {
        return [
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->rows(4)
                ->maxLength(520),
        ];
    }
}
