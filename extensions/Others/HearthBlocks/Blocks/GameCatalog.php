<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

use App\Models\Category;

class GameCatalog extends BlockType
{
    public function type(): string
    {
        return 'catalog';
    }

    public function label(): string
    {
        return 'Game catalog (live)';
    }

    public function icon(): string
    {
        return 'ri-gamepad-line';
    }

    public function view(): string
    {
        return 'catalog';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            ['name' => 'subheading', 'label' => 'Subheading', 'type' => 'textarea'],
            ['name' => 'cta_label', 'label' => 'Card link label', 'type' => 'text'],
        ];
    }

    /**
     * Live catalog — same visibility rules as the theme homepage:
     * top-level categories with children or non-hidden products.
     */
    public function data(array $settings): array
    {
        $categories = Category::whereNull('parent_id')
            ->where(function ($query) {
                $query->whereHas('children')
                    ->orWhereHas('products', function ($q) {
                        $q->where('hidden', false);
                    });
            })
            ->with('products')
            ->orderBy('sort')
            ->get();

        return ['categories' => $categories];
    }
}