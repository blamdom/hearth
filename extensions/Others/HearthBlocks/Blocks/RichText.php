<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class RichText extends BlockType
{
    public function type(): string
    {
        return 'rich_text';
    }

    public function label(): string
    {
        return 'Rich text';
    }

    public function icon(): string
    {
        return 'ri-text';
    }

    public function view(): string
    {
        return 'rich-text';
    }

    public function fields(): array
    {
        return [
            [
                'name' => 'rich_html',
                'label' => 'Content (rich text)',
                'type' => 'textarea',
                'component' => 'rich_editor',
                'description' => 'Admin-only rich text. Raw HTML is rendered as-is — only trusted administrators should edit this field.',
            ],
        ];
    }
}