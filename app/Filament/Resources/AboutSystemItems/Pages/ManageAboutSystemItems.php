<?php

namespace App\Filament\Resources\AboutSystemItems\Pages;

use App\Filament\Resources\AboutSystemItems\AboutSystemItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutSystemItems extends ManageRecords
{
    protected static string $resource = AboutSystemItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
