<?php

namespace App\Filament\Resources\HomePhrases;

use App\Filament\Resources\HomePhrases\Pages\ManageHomePhrases;
use App\Models\HomePhrase;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HomePhraseResource extends Resource
{
    protected static ?string $model = HomePhrase::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?int $navigationSort = 20;

    protected static ?string $navigationLabel = 'Phrase Sections';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $modelLabel = 'Phrase Section';

    protected static ?string $pluralModelLabel = 'Phrase Sections';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Settings')
                    ->schema([
                        Select::make('placement')
                            ->label('Placement')
                            ->options([
                                'intro' => 'Intro phrase',
                                'closing' => 'Closing phrase',
                            ])
                            ->helperText('This is fixed after creation because each placement maps to a specific home page block.')
                            ->live()
                            ->disabled(fn (?HomePhrase $record): bool => $record !== null)
                            ->required()
                            ->unique(ignoreRecord: true),
                        TextInput::make('sort_order')
                            ->label('Sort order')
                            ->numeric()
                            ->required(),
                        Toggle::make('is_visible')
                            ->label('Visible')
                            ->default(true),
                    ])
                    ->columns(3),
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
                TextColumn::make('placement')
                    ->label('Placement')
                    ->badge()
                    ->sortable(),
                TextColumn::make('eyebrow.en')
                    ->label('Eyebrow')
                    ->placeholder('Intro phrase'),
                TextColumn::make('highlight_text.en')
                    ->label('Highlight')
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
            ])
            ->toolbarActions([
                //
            ]);
    }

    public static function canCreate(): bool
    {
        return HomePhrase::query()->count() < 2;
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
            'index' => ManageHomePhrases::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Section>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("highlight_text.{$locale}")
                ->label('Highlight text')
                ->required()
                ->maxLength(140),
            Section::make('Intro phrase')
                ->description('This text is printed in the first phrase block after the hero.')
                ->schema([
                    TextInput::make("start_text.{$locale}")
                        ->label('Start text')
                        ->maxLength(220),
                    TextInput::make("end_text.{$locale}")
                        ->label('End text')
                        ->maxLength(220),
                ])
                ->columns(2)
                ->visible(fn (Get $get): bool => $get('placement') === 'intro'),
            Section::make('Closing phrase')
                ->description('This text is printed in the final phrase block near the bottom of the home page.')
                ->schema([
                    TextInput::make("eyebrow.{$locale}")
                        ->label('Eyebrow')
                        ->maxLength(120),
                    TextInput::make("headline_first.{$locale}")
                        ->label('Headline first line')
                        ->maxLength(120),
                    TextInput::make("headline_second.{$locale}")
                        ->label('Headline second line')
                        ->maxLength(120),
                    TextInput::make("headline_third_prefix.{$locale}")
                        ->label('Headline third line prefix')
                        ->maxLength(120),
                    TextInput::make("note_first.{$locale}")
                        ->label('Note first line')
                        ->maxLength(120),
                    TextInput::make("note_second.{$locale}")
                        ->label('Note second line')
                        ->maxLength(120),
                    TextInput::make("note_third.{$locale}")
                        ->label('Note third line')
                        ->maxLength(120),
                ])
                ->columns(2)
                ->visible(fn (Get $get): bool => $get('placement') === 'closing'),
        ];
    }
}
