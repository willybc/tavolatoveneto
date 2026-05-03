<?php

namespace App\Filament\Resources\TradeAccesses;

use App\Filament\Resources\TradeAccesses\Pages\ManageTradeAccesses;
use App\Models\TradeAccess;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TradeAccessResource extends Resource
{
    protected static ?string $model = TradeAccess::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Trade';

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'Trade Access';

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
        return TradeAccess::query()->doesntExist();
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
            'index' => ManageTradeAccesses::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
            TextInput::make("headline_prefix.{$locale}")->label('Headline prefix')->required()->maxLength(180),
            TextInput::make("headline_emphasis.{$locale}")->label('Headline emphasis')->required()->maxLength(120),
            TextInput::make("headline_suffix.{$locale}")->label('Headline suffix')->required()->maxLength(180),
            Textarea::make("paragraph_one.{$locale}")->label('Paragraph one')->required()->rows(3)->maxLength(220),
            Textarea::make("paragraph_two.{$locale}")->label('Paragraph two')->required()->rows(4)->maxLength(280),
            TextInput::make("offer_eyebrow.{$locale}")->label('Offer eyebrow')->required()->maxLength(120),
        ];
    }
}
