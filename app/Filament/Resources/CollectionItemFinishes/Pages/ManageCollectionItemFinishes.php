<?php

namespace App\Filament\Resources\CollectionItemFinishes\Pages;

use App\Filament\Resources\CollectionItemFinishes\CollectionItemFinishResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionItemFinishes extends ManageRecords
{
    protected static string $resource = CollectionItemFinishResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
