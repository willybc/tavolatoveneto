<?php

namespace App\Filament\Resources\HomeMaterialItems\Pages;

use App\Filament\Resources\HomeMaterialItems\HomeMaterialItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeMaterialItems extends ManageRecords
{
    protected static string $resource = HomeMaterialItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
