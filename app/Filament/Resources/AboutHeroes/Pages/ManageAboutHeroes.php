<?php

namespace App\Filament\Resources\AboutHeroes\Pages;

use App\Filament\Resources\AboutHeroes\AboutHeroResource;
use App\Models\AboutHero;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAboutHeroes extends ManageRecords
{
    protected static string $resource = AboutHeroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => AboutHero::query()->doesntExist()),
        ];
    }
}
