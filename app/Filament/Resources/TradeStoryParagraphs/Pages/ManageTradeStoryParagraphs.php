<?php

namespace App\Filament\Resources\TradeStoryParagraphs\Pages;

use App\Filament\Resources\TradeStoryParagraphs\TradeStoryParagraphResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeStoryParagraphs extends ManageRecords
{
    protected static string $resource = TradeStoryParagraphResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
