<?php

namespace App\Filament\Resources\CollectionPageFaqItems\Pages;

use App\Filament\Resources\CollectionPageFaqItems\CollectionPageFaqItemResource;
use App\Models\CollectionPage;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCollectionPageFaqItems extends ManageRecords
{
    protected static string $resource = CollectionPageFaqItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => CollectionPage::query()->exists()),
        ];
    }
}
