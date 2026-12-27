<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Features extends BlockType
{
    public function type(): string
    {
        return 'features';
    }

    public function label(): string
    {
        return 'Features';
    }

    public function icon(): string
    {
        return 'ri-flashlight-line';
    }

    public function view(): string
    {
        return 'features';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            [
                'name' => 'items',
                'label' => 'Features',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'icon', 'label' => 'Icon (remix class)', 'type' => 'text'],
                    ['name' => 'title', 'label' => 'Title', 'type' => 'text'],
                    ['name' => 'text', 'label' => 'Text', 'type' => 'textarea'],
                ],
            ],
        ];
    }
}