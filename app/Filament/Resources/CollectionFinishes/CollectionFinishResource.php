<?php

namespace App\Filament\Resources\CollectionFinishes;

use App\Filament\Resources\CollectionFinishes\Pages\ManageCollectionFinishes;
use App\Models\CollectionPage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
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

class CollectionFinishResource extends Resource
{
    protected static ?string $model = CollectionPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'Collections';

    protected static ?int $navigationSort = 40;

    protected static ?string $navigationLabel = 'Finish Section';

    protected static ?string $navigationParentItem = 'Page Content';

    protected static ?string $slug = 'collection-finish';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Finish content')
                    ->tabs([
                        Tab::make('English')->schema(static::localizedFields('en')),
                        Tab::make('Italian')->schema(static::localizedFields('it')),
                        Tab::make('Russian')->schema(static::localizedFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Action')
                    ->schema([
                        TextInput::make('finish_cta_url')->label('CTA URL')->required()->maxLength(255),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('finish_eyebrow.en')->label('Eyebrow')->searchable(),
                TextColumn::make('finish_headline_first.en')->label('Headline'),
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
        return false;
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
            'index' => ManageCollectionFinishes::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("finish_eyebrow.{$locale}")->label('Eyebrow')->required()->maxLength(80),
            TextInput::make("finish_headline_first.{$locale}")->label('Headline first line')->required()->maxLength(120),
            TextInput::make("finish_headline_emphasis.{$locale}")->label('Headline emphasis')->required()->maxLength(120),
            Textarea::make("finish_headline_rest.{$locale}")->label('Headline rest')->required()->rows(2)->maxLength(160),
            Textarea::make("finish_body.{$locale}")->label('Body')->required()->rows(4)->maxLength(520),
            TextInput::make("finish_cta_label.{$locale}")->label('CTA label')->required()->maxLength(120),
        ];
    }
}
