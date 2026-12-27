<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Faq extends BlockType
{
    public function type(): string
    {
        return 'faq';
    }

    public function label(): string
    {
        return 'FAQ';
    }

    public function icon(): string
    {
        return 'ri-question-line';
    }

    public function view(): string
    {
        return 'faq';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            [
                'name' => 'items',
                'label' => 'Questions',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'q', 'label' => 'Question', 'type' => 'text'],
                    ['name' => 'a', 'label' => 'Answer', 'type' => 'textarea'],
                ],
            ],
        ];
    }
}