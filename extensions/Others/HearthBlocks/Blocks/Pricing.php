<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

use App\Models\Plan;
use App\Models\Product;

class Pricing extends BlockType
{
    public function type(): string
    {
        return 'pricing';
    }

    public function label(): string
    {
        return 'Pricing (live plans)';
    }

    public function icon(): string
    {
        return 'ri-price-tag-3-line';
    }

    public function view(): string
    {
        return 'pricing';
    }

    public function fields(): array
    {
        return [
            ['name' => 'heading', 'label' => 'Heading', 'type' => 'text'],
            ['name' => 'subheading', 'label' => 'Subheading', 'type' => 'textarea'],
            [
                'name' => 'product_id',
                'label' => 'Limit to product',
                'type' => 'select',
                'options' => Product::query()->orderBy('name')->pluck('name', 'id')->toArray(),
                'searchable' => true,
            ],
        ];
    }

    /**
     * Live plans + prices. Optionally scoped to one product.
     * Empty state is rendered honestly — this block never invents prices.
     */
    public function data(array $settings): array
    {
        $query = Plan::query()->with(['prices', 'priceable']);

        if (! empty($settings['product_id'])) {
            $query->where('priceable_type', Product::class)
                ->where('priceable_id', $settings['product_id']);
        }

        // Never leak plans of hidden products onto public pages (the catalog
        // block and core Navigation both respect hidden=false).
        $plans = $query->orderBy('sort')->get()
            ->reject(fn (Plan $plan) => $plan->priceable_type === Product::class
                && (!$plan->priceable || $plan->priceable->hidden))
            ->values();

        return ['plans' => $plans];
    }
}