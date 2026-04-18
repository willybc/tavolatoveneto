<?php

namespace App\Filament\Resources\HomeGalleryItems\Pages;

use App\Filament\Resources\HomeGalleryItems\HomeGalleryItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeGalleryItems extends ManageRecords
{
    protected static string $resource = HomeGalleryItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
