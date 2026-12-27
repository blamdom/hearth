<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

use Paymenter\Extensions\Others\HearthBlocks\Models\HearthBlock;

abstract class BlockType
{
    /** Block type key stored in ext_hearth_blocks.type */
    abstract public function type(): string;

    /** Admin-facing label */
    abstract public function label(): string;

    /** Remix icon name */
    abstract public function icon(): string;

    /** Blade view name under hearthblocks::blocks.* */
    abstract public function view(): string;

    /**
     * Field schema consumed by the admin editor (Filament forms, Phase 3).
     *
     * Supported field types: text, textarea, markdown, color, select, switch,
     * repeater (with `item_fields`). Keep this machine-readable — the editor
     * UI renders forms from it, so admins never touch code to add content.
     *
     * @return array<int, array<string, mixed>>
     */
    public function fields(): array
    {
        return [];
    }

    /**
     * Live data the view needs beyond block settings (catalog, pricing…).
     * Blocks that render store data MUST query real models — never invent
     * numbers, names or prices.
     *
     * @return array<string, mixed>
     */
    public function data(array $settings): array
    {
        return [];
    }

    /**
     * Full view payload: settings + live data + the block model itself.
     *
     * @return array<string, mixed>
     */
    public function viewData(HearthBlock $block): array
    {
        $settings = $block->settings ?? [];

        return [
            'settings' => $settings,
            'data' => $this->data($settings),
            'block' => $block,
        ];
    }
}