<?php

namespace App\Filament\Resources\TradeHowItWorksItems\Pages;

use App\Filament\Resources\TradeHowItWorksItems\TradeHowItWorksItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeHowItWorksItems extends ManageRecords
{
    protected static string $resource = TradeHowItWorksItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
