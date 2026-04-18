<?php

namespace App\Filament\Resources\HomeApplicationItems\Pages;

use App\Filament\Resources\HomeApplicationItems\HomeApplicationItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeApplicationItems extends ManageRecords
{
    protected static string $resource = HomeApplicationItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
