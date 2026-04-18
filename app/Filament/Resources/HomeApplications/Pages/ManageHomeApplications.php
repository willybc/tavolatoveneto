<?php

namespace App\Filament\Resources\HomeApplications\Pages;

use App\Filament\Resources\HomeApplications\HomeApplicationResource;
use App\Models\HomeApplication;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeApplications extends ManageRecords
{
    protected static string $resource = HomeApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => HomeApplication::query()->doesntExist()),
        ];
    }
}
