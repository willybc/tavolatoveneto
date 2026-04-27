<?php

namespace App\Filament\Resources\TradeClosings\Pages;

use App\Filament\Resources\TradeClosings\TradeClosingResource;
use App\Models\TradeClosing;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeClosings extends ManageRecords
{
    protected static string $resource = TradeClosingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => TradeClosing::query()->doesntExist()),
        ];
    }
}
