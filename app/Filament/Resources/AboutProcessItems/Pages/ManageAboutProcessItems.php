<?php

namespace App\Filament\Resources\AboutProcessItems\Pages;

use App\Filament\Resources\AboutProcessItems\AboutProcessItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutProcessItems extends ManageRecords
{
    protected static string $resource = AboutProcessItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
