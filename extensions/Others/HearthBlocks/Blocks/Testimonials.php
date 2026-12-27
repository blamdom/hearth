<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Testimonials extends BlockType
{
    public function type(): string
    {
        return 'testimonials';
    }

    public function label(): string
    {
        return 'Testimonials';
    }

    public function icon(): string
    {
        return 'ri-chat-quote-line';
    }

    public function view(): string
    {
        return 'testimonials';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            [
                'name' => 'items',
                'label' => 'Testimonials',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'quote', 'label' => 'Quote', 'type' => 'textarea'],
                    ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                    ['name' => 'role', 'label' => 'Role / company', 'type' => 'text'],
                    ['name' => 'avatar', 'label' => 'Avatar image URL (optional)', 'type' => 'text'],
                ],
            ],
        ];
    }
}