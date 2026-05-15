<?php

namespace App\Filament\Resources\HomeTradeAccesses;

use App\Filament\Resources\HomeTradeAccesses\Pages\ManageHomeTradeAccesses;
use App\Models\HomeTradeAccess;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class HomeTradeAccessResource extends Resource
{
    protected static ?string $model = HomeTradeAccess::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Home Page';

    protected static ?int $navigationSort = 130;

    protected static ?string $navigationLabel = 'Trade Access';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $modelLabel = 'Trade Access';

    protected static ?string $pluralModelLabel = 'Trade Access';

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
                Section::make('Action')
                    ->schema([
                        TextInput::make('cta_url')
                            ->label('CTA URL')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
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
                    ->placeholder('Trade access'),
                TextColumn::make('cta_label.en')
                    ->label('CTA')
                    ->placeholder('Request trade access'),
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
        return HomeTradeAccess::query()->doesntExist();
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
            'index' => ManageHomeTradeAccesses::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea|TagsInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("eyebrow.{$locale}")
                ->label('Eyebrow')
                ->required()
                ->maxLength(80),
            TextInput::make("headline_prefix.{$locale}")
                ->label('Headline prefix')
                ->required()
                ->maxLength(120),
            TextInput::make("headline_emphasis.{$locale}")
                ->label('Headline emphasis')
                ->required()
                ->maxLength(80),
            TextInput::make("headline_suffix.{$locale}")
                ->label('Headline suffix')
                ->required()
                ->maxLength(140),
            Textarea::make("body.{$locale}")
                ->label('Body')
                ->required()
                ->helperText('Line breaks are preserved on the public page.')
                ->maxLength(420)
                ->rows(4),
            TagsInput::make("items.{$locale}")
                ->label('Items')
                ->required()
                ->helperText('Add one item per tag.')
                ->columnSpanFull(),
            TextInput::make("cta_label.{$locale}")
                ->label('CTA label')
                ->required()
                ->maxLength(120),
        ];
    }
}
