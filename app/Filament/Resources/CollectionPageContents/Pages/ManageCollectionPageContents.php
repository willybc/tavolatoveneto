<?php

namespace App\Filament\Resources\CollectionPageContents\Pages;

use App\Filament\Resources\CollectionPageContents\CollectionPageContentResource;
use App\Models\CollectionPage;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionPageContents extends ManageRecords
{
    protected static string $resource = CollectionPageContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => CollectionPage::query()->doesntExist()),
        ];
    }
}
