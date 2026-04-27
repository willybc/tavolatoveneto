<?php

namespace App\Filament\Resources\AboutQuotes\Pages;

use App\Filament\Resources\AboutQuotes\AboutQuoteResource;
use App\Models\AboutQuote;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutQuotes extends ManageRecords
{
    protected static string $resource = AboutQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => AboutQuote::query()->doesntExist()),
        ];
    }
}
