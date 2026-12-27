<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Gallery extends BlockType
{
    public function type(): string
    {
        return 'gallery';
    }

    public function label(): string
    {
        return 'Gallery';
    }

    public function icon(): string
    {
        return 'ri-image-line';
    }

    public function view(): string
    {
        return 'gallery';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            [
                'name' => 'columns',
                'label' => 'Columns',
                'type' => 'select',
                'options' => ['2' => '2', '3' => '3', '4' => '4'],
                'default' => '3',
            ],
            [
                'name' => 'items',
                'label' => 'Images',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'image', 'label' => 'Image URL', 'type' => 'text'],
                    ['name' => 'alt', 'label' => 'Alt text', 'type' => 'text'],
                    ['name' => 'caption', 'label' => 'Caption (optional)', 'type' => 'text'],
                ],
            ],
        ];
    }
}