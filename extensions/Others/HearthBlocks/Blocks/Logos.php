<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Logos extends BlockType
{
    public function type(): string
    {
        return 'logos';
    }

    public function label(): string
    {
        return 'Logo strip';
    }

    public function icon(): string
    {
        return 'ri-award-line';
    }

    public function view(): string
    {
        return 'logos';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading (optional)', 'type' => 'text'],
            [
                'name' => 'items',
                'label' => 'Logos',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                    ['name' => 'image', 'label' => 'Logo image URL', 'type' => 'text'],
                    ['name' => 'url', 'label' => 'Link URL (optional)', 'type' => 'text'],
                ],
            ],
        ];
    }
}