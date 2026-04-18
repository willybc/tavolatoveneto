<?php

namespace App\Filament\Resources\SiteSettings;

use App\Filament\Resources\SiteSettings\Pages\ManageSiteSettings;
use App\Models\SiteSetting;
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
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SiteSettingResource extends Resource
{
    protected static ?string $model = SiteSetting::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Site Settings';

    protected static ?string $modelLabel = 'Site Settings';

    protected static ?string $pluralModelLabel = 'Site Settings';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Settings')
                    ->tabs([
                        Tab::make('English')
                            ->schema(static::localizedSeoFields('en')),
                        Tab::make('Italian')
                            ->schema(static::localizedSeoFields('it')),
                        Tab::make('Russian')
                            ->schema(static::localizedSeoFields('ru')),
                    ])
                    ->columnSpanFull(),
                Section::make('Contact')
                    ->schema([
                        TextInput::make('contact_phone')
                            ->label('Phone')
                            ->tel()
                            ->maxLength(255),
                        TextInput::make('contact_email')
                            ->label('Email')
                            ->email()
                            ->maxLength(255),
                    ])
                    ->columns(2),
                Section::make('Social sharing')
                    ->schema([
                        TextInput::make('og_image')
                            ->label('Open Graph image path')
                            ->helperText('Example: images/home/hero.png')
                            ->maxLength(255),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('seo_title.en')
                    ->label('Title')
                    ->placeholder('Tavolato Veneto')
                    ->searchable(),
                TextColumn::make('contact_email')
                    ->label('Email')
                    ->placeholder('hello@tavolatoveneto.com'),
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
        return SiteSetting::query()->doesntExist();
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
            'index' => ManageSiteSettings::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function localizedSeoFields(string $locale): array
    {
        return [
            TextInput::make("seo_title.{$locale}")
                ->label('SEO title')
                ->required()
                ->maxLength(80),
            Textarea::make("seo_description.{$locale}")
                ->label('SEO description')
                ->required()
                ->maxLength(180)
                ->rows(3),
        ];
    }
}
