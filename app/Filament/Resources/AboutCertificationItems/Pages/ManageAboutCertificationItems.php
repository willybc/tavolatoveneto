<?php

namespace App\Filament\Resources\AboutCertificationItems\Pages;

use App\Filament\Resources\AboutCertificationItems\AboutCertificationItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutCertificationItems extends ManageRecords
{
    protected static string $resource = AboutCertificationItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
