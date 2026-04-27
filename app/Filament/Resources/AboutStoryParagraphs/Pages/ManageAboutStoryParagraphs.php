<?php

namespace App\Filament\Resources\AboutStoryParagraphs\Pages;

use App\Filament\Resources\AboutStoryParagraphs\AboutStoryParagraphResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutStoryParagraphs extends ManageRecords
{
    protected static string $resource = AboutStoryParagraphResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
