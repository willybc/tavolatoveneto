<?php

namespace App\Filament\Resources\CollectionPageGalleryItems\Pages;

use App\Filament\Resources\CollectionPageGalleryItems\CollectionPageGalleryItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionPageGalleryItems extends ManageRecords
{
    protected static string $resource = CollectionPageGalleryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
