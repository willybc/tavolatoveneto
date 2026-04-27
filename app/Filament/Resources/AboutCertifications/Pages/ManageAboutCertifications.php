<?php

namespace App\Filament\Resources\AboutCertifications\Pages;

use App\Filament\Resources\AboutCertifications\AboutCertificationResource;
use App\Models\AboutCertification;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutCertifications extends ManageRecords
{
    protected static string $resource = AboutCertificationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => AboutCertification::query()->doesntExist()),
        ];
    }
}
