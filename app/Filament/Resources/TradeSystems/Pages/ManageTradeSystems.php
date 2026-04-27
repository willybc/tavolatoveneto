<?php

namespace App\Filament\Resources\TradeSystems\Pages;

use App\Filament\Resources\TradeSystems\TradeSystemResource;
use App\Models\TradeSystem;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeSystems extends ManageRecords
{
    protected static string $resource = TradeSystemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => TradeSystem::query()->doesntExist()),
        ];
    }
}
