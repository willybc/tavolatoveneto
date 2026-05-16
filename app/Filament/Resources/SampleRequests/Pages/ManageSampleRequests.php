<?php

namespace App\Filament\Resources\SampleRequests\Pages;

use App\Filament\Resources\SampleRequests\SampleRequestResource;
use Filament\Resources\Pages\ManageRecords;

class ManageSampleRequests extends ManageRecords
{
    protected static string $resource = SampleRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
