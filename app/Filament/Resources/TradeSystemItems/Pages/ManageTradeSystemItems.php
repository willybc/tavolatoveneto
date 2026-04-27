<?php

namespace App\Filament\Resources\TradeSystemItems\Pages;

use App\Filament\Resources\TradeSystemItems\TradeSystemItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeSystemItems extends ManageRecords
{
    protected static string $resource = TradeSystemItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
