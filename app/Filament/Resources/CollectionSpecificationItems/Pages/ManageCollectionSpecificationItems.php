<?php

namespace App\Filament\Resources\CollectionSpecificationItems\Pages;

use App\Filament\Resources\CollectionSpecificationItems\CollectionSpecificationItemResource;
use App\Models\CollectionPage;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionSpecificationItems extends ManageRecords
{
    protected static string $resource = CollectionSpecificationItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => CollectionPage::query()->exists()),
        ];
    }
}
