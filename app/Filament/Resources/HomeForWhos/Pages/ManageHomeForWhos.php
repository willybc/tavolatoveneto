<?php

namespace App\Filament\Resources\HomeForWhos\Pages;

use App\Filament\Resources\HomeForWhos\HomeForWhoResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeForWhos extends ManageRecords
{
    protected static string $resource = HomeForWhoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
