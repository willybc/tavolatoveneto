<?php

namespace App\Filament\Resources\CollectionGalleryItems\Pages;

use App\Filament\Resources\CollectionGalleryItems\CollectionGalleryItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionGalleryItems extends ManageRecords
{
    protected static string $resource = CollectionGalleryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
