<?php

namespace App\Filament\Resources\HomeCollectionItems\Pages;

use App\Filament\Resources\HomeCollectionItems\HomeCollectionItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeCollectionItems extends ManageRecords
{
    protected static string $resource = HomeCollectionItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
