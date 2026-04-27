<?php

namespace App\Filament\Resources\TradeHowItWorksSections\Pages;

use App\Filament\Resources\TradeHowItWorksSections\TradeHowItWorksResource;
use App\Models\TradeHowItWorks;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeHowItWorks extends ManageRecords
{
    protected static string $resource = TradeHowItWorksResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => TradeHowItWorks::query()->doesntExist()),
        ];
    }
}
