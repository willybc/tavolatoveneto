<?php

namespace App\Filament\Resources\CollectionDetailSpecifications\Pages;

use App\Filament\Resources\CollectionDetailSpecifications\CollectionDetailSpecificationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionDetailSpecifications extends ManageRecords
{
    protected static string $resource = CollectionDetailSpecificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
