<?php

namespace App\Filament\Resources\AboutCertificationItems;

use App\Filament\Resources\AboutCertificationItems\Pages\ManageAboutCertificationItems;
use App\Models\AboutCertificationItem;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class AboutCertificationItemResource extends Resource
{
    protected static ?string $model = AboutCertificationItem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static string|\UnitEnum|null $navigationGroup = 'About Us';

    protected static ?int $navigationSort = 50;

    protected static ?string $navigationLabel = 'Certification Items';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title.en')->label('Title (EN)')->required()->maxLength(120),
                TextInput::make('title.it')->label('Title (IT)')->required()->maxLength(120),
                TextInput::make('title.ru')->label('Title (RU)')->required()->maxLength(120),
                Textarea::make('body.en')->label('Body (EN)')->required()->rows(3)->maxLength(220),
                Textarea::make('body.it')->label('Body (IT)')->required()->rows(3)->maxLength(220),
                Textarea::make('body.ru')->label('Body (RU)')->required()->rows(3)->maxLength(220),
                Section::make('Settings')
                    ->schema([
                        TextInput::make('sort_order')->label('Sort order')->numeric()->required(),
                        Toggle::make('is_visible')->label('Visible')->default(true),
                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
                IconColumn::make('is_visible')->label('Visible')->boolean(),
            ])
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
            'index' => ManageAboutCertificationItems::route('/'),
        ];
    }
}
