<?php

namespace App\Filament\Resources\HomeFinishes;

use App\Filament\Resources\HomeFinishes\Pages\ManageHomeFinishes;
use App\Models\HomeFinish;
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

class HomeFinishResource extends Resource
{
    protected static ?string $model = HomeFinish::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?int $navigationSort = 50;

    protected static ?string $navigationLabel = 'Finish Section';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $modelLabel = 'Finish Section';

    protected static ?string $pluralModelLabel = 'Finish Section';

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
                TextColumn::make('eyebrow.en')
                    ->label('Eyebrow')
                    ->placeholder('The Finish'),
                TextColumn::make('headline_first.en')
                    ->label('Headline')
                    ->placeholder('Naturally'),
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
        return HomeFinish::query()->doesntExist();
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
            'index' => ManageHomeFinishes::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")
                ->label('Eyebrow')
                ->required()
                ->maxLength(80),
            TextInput::make("headline_first.{$locale}")
                ->label('Headline first')
                ->required()
                ->maxLength(120),
            TextInput::make("headline_emphasis.{$locale}")
                ->label('Headline emphasis')
                ->required()
                ->maxLength(80),
            TextInput::make("headline_rest.{$locale}")
                ->label('Headline rest')
                ->required()
                ->maxLength(180),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->maxLength(420)
                ->rows(4),
            TextInput::make("process_headline.{$locale}")
                ->label('Process headline')
                ->required()
                ->maxLength(160),
            Textarea::make("process_body.{$locale}")
                ->label('Process body')
                ->required()
                ->rows(7)
                ->maxLength(620)
                ->columnSpanFull(),
        ];
    }
}
