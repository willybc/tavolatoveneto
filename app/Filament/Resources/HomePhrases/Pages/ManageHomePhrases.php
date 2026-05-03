<?php

namespace App\Filament\Resources\HomePhrases\Pages;

use App\Filament\Resources\HomePhrases\HomePhraseResource;
use App\Models\HomePhrase;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomePhrases extends ManageRecords
{
    protected static string $resource = HomePhraseResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => HomePhrase::query()->count() < 2),
        ];
    }
}
