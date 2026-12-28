<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Html extends BlockType
{
    public function type(): string
    {
        return 'html';
    }

    public function label(): string
    {
        return 'HTML';
    }

    public function icon(): string
    {
        return 'ri-code-s-slash-line';
    }

    public function view(): string
    {
        return 'html';
    }

    public function fields(): array
    {
        return [
            [
                'name' => 'html_code',
                'label' => 'HTML content',
                'type' => 'textarea',
                'description' => 'Raw HTML for this section (admin-only). Rendered as-is — only trusted administrators should edit this field. Use the container option below to control width.',
            ],
            [
                'name' => 'container',
                'label' => 'Container width',
                'type' => 'select',
                'options' => [
                    'content' => 'Content (760px) — articles & text',
                    'wide' => 'Wide (1040px) — matches other blocks',
                    'full' => 'Full width — your markup controls layout',
                ],
                'description' => 'How much page width the HTML gets before your own markup takes over.',
            ],
        ];
    }
}
