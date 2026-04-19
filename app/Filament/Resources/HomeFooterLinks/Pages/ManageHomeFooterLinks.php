<?php

namespace App\Filament\Resources\HomeFooterLinks\Pages;

use App\Filament\Resources\HomeFooterLinks\HomeFooterLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageHomeFooterLinks extends ManageRecords
{
    protected static string $resource = HomeFooterLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
