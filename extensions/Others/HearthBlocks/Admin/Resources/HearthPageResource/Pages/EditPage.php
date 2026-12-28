<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource\Pages;

use Filament\Resources\Pages\EditRecord;
use Paymenter\Extensions\Others\HearthBlocks\Admin\Resources\HearthPageResource;

class EditPage extends EditRecord
{
    protected static string $resource = HearthPageResource::class;

    /**
     * 'blocks' is a virtual attribute (accessor over the block rows), not a DB
     * column — Filament fills forms from attributesToArray(), which never
     * carries it, so the Repeater would render empty. Inject it here.
     */
    protected function mutateFormDataBeforeFill(array $data): array
    {
        $data['blocks'] = $this->getRecord()->blocks;

        return $data;
    }
}