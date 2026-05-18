<?php

namespace App\Filament\Resources\ContactPages;

use App\Filament\Resources\ContactPages\Pages\ManageContactPages;
use App\Models\ContactPage;
use App\Support\PublicImage;
use BackedEnum;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TagsInput;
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
use Illuminate\Support\HtmlString;

class ContactPageResource extends Resource
{
    protected static ?string $model = ContactPage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static string|\UnitEnum|null $navigationGroup = 'Contact';

    protected static ?int $navigationSort = 10;

    protected static ?string $navigationLabel = 'Contact Page';

    protected static ?string $modelLabel = 'Contact Page';

    protected static ?string $pluralModelLabel = 'Contact Page';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Contact page')
                    ->tabs([
                        Tab::make('Content')
                            ->schema([
                                Section::make('Hero image')
                                    ->schema([
                                        Placeholder::make('current_image')
                                            ->label('Current image')
                                            ->content(fn (?ContactPage $record): HtmlString => static::imagePreview($record?->image_path, 'images/contact/1600x500_contact_form_luxury-residential-flooring-miami.webp'))
                                            ->columnSpanFull(),
                                        FileUpload::make('image_path')
                                            ->label('Image')
                                            ->disk('public')
                                            ->directory('contact')
                                            ->visibility('public')
                                            ->image()
                                            ->imagePreviewHeight('260')
                                            ->previewable()
                                            ->openable()
                                            ->downloadable()
                                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                            ->maxSize(8192)
                                            ->required(fn (?ContactPage $record): bool => blank($record?->image_path))
                                            ->dehydrated(fn ($state): bool => filled($state))
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                                Tabs::make('Page content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::localizedFields('en')),
                                        Tab::make('Italian')->schema(static::localizedFields('it')),
                                        Tab::make('Russian')->schema(static::localizedFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                                Section::make('Summary items')
                                    ->schema([
                                        Repeater::make('summaryItems')
                                            ->relationship('summaryItems')
                                            ->orderColumn('sort_order')
                                            ->schema([
                                                Toggle::make('is_visible')
                                                    ->label('Visible')
                                                    ->default(true),
                                                Tabs::make('Summary content')
                                                    ->tabs([
                                                        Tab::make('English')->schema(static::summaryFields('en')),
                                                        Tab::make('Italian')->schema(static::summaryFields('it')),
                                                        Tab::make('Russian')->schema(static::summaryFields('ru')),
                                                    ])
                                                    ->columnSpanFull(),
                                            ])
                                            ->itemLabel(fn (array $state): ?string => $state['title']['en'] ?? null)
                                            ->columns(1)
                                            ->columnSpanFull(),
                                    ])
                                    ->columnSpanFull(),
                                Section::make('Settings')
                                    ->schema([
                                        Toggle::make('is_visible')->label('Visible')->default(true),
                                    ]),
                            ])
                            ->columns(1),
                        Tab::make('SEO')
                            ->schema([
                                Tabs::make('SEO content')
                                    ->tabs([
                                        Tab::make('English')->schema(static::seoFields('en')),
                                        Tab::make('Italian')->schema(static::seoFields('it')),
                                        Tab::make('Russian')->schema(static::seoFields('ru')),
                                    ])
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('info_headline.en')->label('Headline')->searchable(),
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
        return ContactPage::query()->doesntExist();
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
            'index' => ManageContactPages::route('/'),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function seoFields(string $locale): array
    {
        return [
            TextInput::make("meta_title.{$locale}")->label('Meta title')->required()->maxLength(120),
            Textarea::make("meta_description.{$locale}")->label('Meta description')->required()->rows(3)->maxLength(220),
            TextInput::make("image_alt.{$locale}")->label('Image alt text')->required()->maxLength(160),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea|TagsInput>
     */
    private static function localizedFields(string $locale): array
    {
        return [
            TextInput::make("info_eyebrow.{$locale}")->label('Info eyebrow')->required()->maxLength(120),
            TextInput::make("info_headline.{$locale}")->label('Info headline')->required()->maxLength(160),
            Textarea::make("info_paragraph_one.{$locale}")->label('Info paragraph one')->required()->rows(4)->maxLength(420),
            Textarea::make("info_paragraph_two.{$locale}")->label('Info paragraph two')->required()->rows(4)->maxLength(420),
            TextInput::make("form_eyebrow.{$locale}")->label('Form eyebrow')->required()->maxLength(120),
            TextInput::make("form_full_name_placeholder.{$locale}")->label('Full name placeholder')->required()->maxLength(120),
            TextInput::make("form_email_placeholder.{$locale}")->label('Email placeholder')->required()->maxLength(120),
            TextInput::make("form_company_placeholder.{$locale}")->label('Company placeholder')->required()->maxLength(140),
            TextInput::make("form_role_placeholder.{$locale}")->label('Role placeholder')->required()->maxLength(120),
            TagsInput::make("form_profile_options.{$locale}")->label('Role options')->required()->columnSpanFull(),
            Textarea::make("form_project_details_placeholder.{$locale}")->label('Project details placeholder')->required()->rows(3)->maxLength(220),
            Textarea::make("form_note.{$locale}")->label('Form note')->required()->rows(3)->maxLength(220),
        ];
    }

    /**
     * @return array<int, TextInput|Textarea>
     */
    private static function summaryFields(string $locale): array
    {
        return [
            TextInput::make("title.{$locale}")->label('Title')->required()->maxLength(120),
            Textarea::make("body.{$locale}")->label('Body')->required()->rows(3)->maxLength(220),
        ];
    }

    private static function imagePreview(?string $path, string $fallback): HtmlString
    {
        $url = PublicImage::url($path, $fallback);

        return new HtmlString(
            '<img src="'.e($url).'" alt="" style="max-width: 100%; max-height: 260px; object-fit: cover; border-radius: 8px;">',
        );
    }
}
