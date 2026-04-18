<?php

namespace App\Filament\Resources\HomeCollections\Pages;

use App\Filament\Resources\HomeCollections\HomeCollectionResource;
use App\Models\HomeCollection;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeCollections extends ManageRecords
{
    protected static string $resource = HomeCollectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => HomeCollection::query()->doesntExist()),
        ];
    }
}
