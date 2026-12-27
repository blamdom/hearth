<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Cta extends BlockType
{
    public function type(): string
    {
        return 'cta';
    }

    public function label(): string
    {
        return 'Call to action';
    }

    public function icon(): string
    {
        return 'ri-megaphone-line';
    }

    public function view(): string
    {
        return 'cta';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            ['name' => 'subheading', 'label' => 'Subheading', 'type' => 'textarea'],
            ['name' => 'primary_label', 'label' => 'Primary button label', 'type' => 'text'],
            ['name' => 'primary_url', 'label' => 'Primary button URL', 'type' => 'text'],
            ['name' => 'secondary_label', 'label' => 'Secondary button label', 'type' => 'text'],
            ['name' => 'secondary_url', 'label' => 'Secondary button URL', 'type' => 'text'],
            ['name' => 'note', 'label' => 'Note', 'type' => 'text'],
        ];
    }
}