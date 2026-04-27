<?php

namespace App\Filament\Resources\AboutStories\Pages;

use App\Filament\Resources\AboutStories\AboutStoryResource;
use App\Models\AboutStory;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutStories extends ManageRecords
{
    protected static string $resource = AboutStoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => AboutStory::query()->doesntExist()),
        ];
    }
}
