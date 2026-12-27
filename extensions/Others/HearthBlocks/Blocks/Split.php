<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Split extends BlockType
{
    public function type(): string
    {
        return 'split';
    }

    public function label(): string
    {
        return 'Text + image';
    }

    public function icon(): string
    {
        return 'ri-layout-column-line';
    }

    public function view(): string
    {
        return 'split';
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            ['name' => 'text', 'label' => 'Text', 'type' => 'textarea'],
            ['name' => 'image', 'label' => 'Image URL', 'type' => 'text'],
            ['name' => 'image_alt', 'label' => 'Image alt text', 'type' => 'text'],
            ['name' => 'cta_label', 'label' => 'Button label (optional)', 'type' => 'text'],
            ['name' => 'cta_url', 'label' => 'Button URL (optional)', 'type' => 'text'],
            ['name' => 'reverse', 'label' => 'Image on the left', 'type' => 'switch', 'default' => false],
        ];
    }
}