<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class StatsBlock extends BlockType
{
    public function type(): string
    {
        return 'stats';
    }

    public function label(): string
    {
        return 'Stats band';
    }

    public function icon(): string
    {
        return 'ri-bar-chart-line';
    }

    public function view(): string
    {
        return 'stats';
    }

    public function fields(): array
    {
        return [
            [
                'name' => 'items',
                'label' => 'Stats',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'value', 'label' => 'Value', 'type' => 'text'],
                    ['name' => 'label', 'label' => 'Label', 'type' => 'text'],
                ],
            ],
        ];
    }
}