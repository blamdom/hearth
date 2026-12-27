<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource;

class ListPages extends ListRecords
{
    protected static string $resource = HearthPageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}