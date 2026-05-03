<?php

namespace App\Filament\Resources\HomeMaterials;

use App\Filament\Resources\HomeMaterials\Pages\ManageHomeMaterials;
use App\Models\HomeMaterial;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HomeMaterialResource extends Resource
{
    protected static ?string $model = HomeMaterial::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?int $navigationSort = 60;

    protected static ?string $navigationLabel = 'Materials Header';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $modelLabel = 'Materials Header';

    protected static ?string $pluralModelLabel = 'Materials Header';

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
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('headline.en')
                    ->label('Headline')
                    ->placeholder('One material. Every surface.'),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                //
            ]);
    }

    public static function canCreate(): bool
    {
        return HomeMaterial::query()->doesntExist();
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
            'index' => ManageHomeMaterials::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("headline.{$locale}")
                ->label('Headline')
                ->required()
                ->maxLength(140),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->maxLength(360)
                ->rows(4),
        ];
    }
}
