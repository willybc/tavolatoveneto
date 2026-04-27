<?php

namespace App\Filament\Resources\TradeAccesses\Pages;

use App\Filament\Resources\TradeAccesses\TradeAccessResource;
use App\Models\TradeAccess;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeAccesses extends ManageRecords
{
    protected static string $resource = TradeAccessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => TradeAccess::query()->doesntExist()),
        ];
    }
}
