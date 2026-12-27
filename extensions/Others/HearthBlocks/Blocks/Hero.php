<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Hero extends BlockType
{
    public function type(): string
    {
        return 'hero';
    }

    public function label(): string
    {
        return 'Hero';
    }

    public function icon(): string
    {
        return 'ri-rocket-line';
    }

    public function view(): string
    {
        return 'hero';
    }

    public function fields(): array
    {
        return [
            ['name' => 'eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            ['name' => 'subheading', 'label' => 'Subheading', 'type' => 'textarea'],
            ['name' => 'primary_label', 'label' => 'Primary button label', 'type' => 'text'],
            ['name' => 'primary_url', 'label' => 'Primary button URL', 'type' => 'text'],
            ['name' => 'secondary_label', 'label' => 'Secondary button label', 'type' => 'text'],
            ['name' => 'secondary_url', 'label' => 'Secondary button URL', 'type' => 'text'],
            ['name' => 'note', 'label' => 'Note under buttons', 'type' => 'text'],
        ];
    }
}