<?php

namespace App\Filament\Resources\TradeClosingLinks\Pages;

use App\Filament\Resources\TradeClosingLinks\TradeClosingLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeClosingLinks extends ManageRecords
{
    protected static string $resource = TradeClosingLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
