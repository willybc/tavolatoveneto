<?php

namespace App\Filament\Resources\AboutProcesses\Pages;

use App\Filament\Resources\AboutProcesses\AboutProcessResource;
use App\Models\AboutProcess;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutProcesses extends ManageRecords
{
    protected static string $resource = AboutProcessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => AboutProcess::query()->doesntExist()),
        ];
    }
}
