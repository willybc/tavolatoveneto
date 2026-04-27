<?php

namespace App\Filament\Resources\TradeStories\Pages;

use App\Filament\Resources\TradeStories\TradeStoryResource;
use App\Models\TradeStory;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTradeStories extends ManageRecords
{
    protected static string $resource = TradeStoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->visible(fn (): bool => TradeStory::query()->doesntExist()),
        ];
    }
}
