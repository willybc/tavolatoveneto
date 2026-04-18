<?php

namespace App\Filament\Resources\HomeTradeAccesses\Pages;

use App\Filament\Resources\HomeTradeAccesses\HomeTradeAccessResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeTradeAccesses extends ManageRecords
{
    protected static string $resource = HomeTradeAccessResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
