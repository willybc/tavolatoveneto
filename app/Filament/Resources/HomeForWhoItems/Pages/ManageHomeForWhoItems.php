<?php

namespace App\Filament\Resources\HomeForWhoItems\Pages;

use App\Filament\Resources\HomeForWhoItems\HomeForWhoItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeForWhoItems extends ManageRecords
{
    protected static string $resource = HomeForWhoItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
