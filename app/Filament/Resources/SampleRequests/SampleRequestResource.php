<?php

namespace App\Filament\Resources\SampleRequests;

use App\Filament\Resources\SampleRequests\Pages\ManageSampleRequests;
use App\Models\ContactInquiry;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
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
use Illuminate\Database\Eloquent\Builder;

class SampleRequestResource extends Resource
{
    protected static ?string $model = ContactInquiry::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static string|\UnitEnum|null $navigationGroup = 'Contact';

    protected static ?int $navigationSort = 21;

    protected static ?string $navigationLabel = 'Sample Requests';

    protected static ?string $modelLabel = 'Sample Request';

    protected static ?string $pluralModelLabel = 'Sample Requests';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('type', 'samples');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Request')
                    ->tabs([
                        Tab::make('Details')
                            ->schema([
                                Section::make('Contact details')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Name')
                                            ->disabled()
                                            ->required()
                                            ->maxLength(160),
                                        TextInput::make('email')
                                            ->label('Email')
                                            ->email()
                                            ->disabled()
                                            ->required()
                                            ->maxLength(160),
                                        TextInput::make('company')
                                            ->label('Company')
                                            ->disabled()
                                            ->maxLength(160),
                                        TextInput::make('role')
                                            ->label('Role')
                                            ->disabled()
                                            ->maxLength(120),
                                    ])
                                    ->columns(2),
                                Section::make('Project & shipping')
                                    ->schema([
                                        Textarea::make('project_details')
                                            ->label('Project details & shipping address')
                                            ->disabled()
                                            ->required()
                                            ->rows(6)
                                            ->columnSpanFull(),
                                    ]),
                                Section::make('Review')
                                    ->schema([
                                        DateTimePicker::make('reviewed_at')
                                            ->label('Reviewed at')
                                            ->native(false),
                                    ]),
                            ]),
                        Tab::make('Metadata')
                            ->schema([
                                Section::make('Request metadata')
                                    ->schema([
                                        TextInput::make('locale')
                                            ->label('Locale')
                                            ->disabled(),
                                        TextInput::make('ip_address')
                                            ->label('IP address')
                                            ->disabled(),
                                        Textarea::make('user_agent')
                                            ->label('User agent')
                                            ->disabled()
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),
                TextColumn::make('company')
                    ->label('Company')
                    ->searchable()
                    ->placeholder('No company')
                    ->toggleable(),
                TextColumn::make('role')
                    ->label('Role')
                    ->placeholder('No role')
                    ->toggleable(),
                TextColumn::make('reviewed_at')
                    ->label('Reviewed')
                    ->dateTime()
                    ->sortable()
                    ->placeholder('Pending'),
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([])
            ->recordActions([
                Action::make('markReviewed')
                    ->label('Mark reviewed')
                    ->visible(fn (ContactInquiry $record): bool => $record->reviewed_at === null)
                    ->action(fn (ContactInquiry $record): bool => $record->forceFill(['reviewed_at' => now()])->save()),
                EditAction::make()
                    ->label('Review'),
                DeleteAction::make(),
            ])
            ->toolbarActions([]);
    }

    public static function getNavigationBadge(): ?string
    {
        $count = ContactInquiry::query()
            ->where('type', 'samples')
            ->whereNull('reviewed_at')
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSampleRequests::route('/'),
        ];
    }
}
