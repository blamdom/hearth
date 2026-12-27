<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

class Team extends BlockType
{
    public function type(): string
    {
        return 'team';
    }

    public function label(): string
    {
        return 'Team';
    }

    public function icon(): string
    {
        return 'ri-team-line';
    }

    public function view(): string
    {
        return 'team';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            [
                'name' => 'items',
                'label' => 'Members',
                'type' => 'repeater',
                'item_fields' => [
                    ['name' => 'name', 'label' => 'Name', 'type' => 'text'],
                    ['name' => 'role', 'label' => 'Role', 'type' => 'text'],
                    ['name' => 'photo', 'label' => 'Photo URL (optional)', 'type' => 'text'],
                    ['name' => 'bio', 'label' => 'Bio (optional)', 'type' => 'textarea'],
                ],
            ],
        ];
    }
}