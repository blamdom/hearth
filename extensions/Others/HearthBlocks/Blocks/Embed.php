<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Embed extends BlockType
{
    public function type(): string
    {
        return 'embed';
    }

    public function label(): string
    {
        return 'Embed';
    }

    public function icon(): string
    {
        return 'ri-code-box-line';
    }

    public function view(): string
    {
        return 'embed';
    }

    public function fields(): array
    {
        return [
            [
                'name' => 'embed_html',
                'label' => 'Embed code',
                'type' => 'textarea',
                'description' => 'iframe / script snippet (admin-only). Rendered as-is — only trusted administrators should edit this field.',
            ],
        ];
    }
}