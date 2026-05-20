<?php

namespace App\Filament\Resources\CollectionFaqItems\Pages;

use App\Filament\Resources\CollectionFaqItems\CollectionFaqItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionFaqItems extends ManageRecords
{
    protected static string $resource = CollectionFaqItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
