<?php

namespace App\Filament\Resources\HomeMaterials\Pages;

use App\Filament\Resources\HomeMaterials\HomeMaterialResource;
use App\Models\HomeMaterial;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeMaterials extends ManageRecords
{
    protected static string $resource = HomeMaterialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => HomeMaterial::query()->doesntExist()),
        ];
    }
}
