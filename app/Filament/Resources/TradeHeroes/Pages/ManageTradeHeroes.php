<?php

namespace App\Filament\Resources\TradeHeroes\Pages;

use App\Filament\Resources\TradeHeroes\TradeHeroResource;
use App\Models\TradeHero;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeHeroes extends ManageRecords
{
    protected static string $resource = TradeHeroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => TradeHero::query()->doesntExist()),
        ];
    }
}
