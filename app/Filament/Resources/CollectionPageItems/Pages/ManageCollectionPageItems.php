<?php

namespace App\Filament\Resources\CollectionPageItems\Pages;

use App\Filament\Resources\CollectionPageItems\CollectionPageItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionPageItems extends ManageRecords
{
    protected static string $resource = CollectionPageItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
