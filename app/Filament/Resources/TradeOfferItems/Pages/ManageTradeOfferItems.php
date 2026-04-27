<?php

namespace App\Filament\Resources\TradeOfferItems\Pages;

use App\Filament\Resources\TradeOfferItems\TradeOfferItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeOfferItems extends ManageRecords
{
    protected static string $resource = TradeOfferItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
