<?php

namespace App\Filament\Resources\AboutSystems\Pages;

use App\Filament\Resources\AboutSystems\AboutSystemResource;
use App\Models\AboutSystem;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutSystems extends ManageRecords
{
    protected static string $resource = AboutSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => AboutSystem::query()->doesntExist()),
        ];
    }
}
