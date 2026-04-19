<?php

namespace App\Filament\Resources\HomeFinishes\Pages;

use App\Filament\Resources\HomeFinishes\HomeFinishResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeFinishes extends ManageRecords
{
    protected static string $resource = HomeFinishResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
