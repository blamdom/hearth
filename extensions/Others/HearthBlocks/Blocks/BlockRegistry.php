<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Blocks;

use Paymenter\Extensions\Others\HearthBlocks\Models\HearthBlock;
use RuntimeException;

class BlockRegistry
{
    /**
     * Registered block types. Add a class here (and its Blade view) to make
     * a new block available in the editor.
     *
     * @return array<int, class-string<BlockType>>
     */
    public static function types(): array
    {
        return [
            Hero::class,
            StatsBlock::class,
            GameCatalog::class,
            Pricing::class,
            Features::class,
            Faq::class,
            Cta::class,
            RichText::class,
            Html::class,
            Embed::class,
            Testimonials::class,
            Gallery::class,
            Team::class,
            Split::class,
            Logos::class,
        ];
    }

    /**
     * @return array<string, BlockType> keyed by type()
     */
    public static function all(): array
    {
        $out = [];

        foreach (self::types() as $class) {
            $instance = new $class;
            $out[$instance->type()] = $instance;
        }

        return $out;
    }

    public static function has(string $type): bool
    {
        return isset(self::all()[$type]);
    }

    public static function make(string $type): BlockType
    {
        $all = self::all();

        if (! isset($all[$type])) {
            throw new RuntimeException("Unknown HearthBlocks block type: {$type}");
        }

        return $all[$type];
    }

    /**
     * Render one block to HTML through its registered view.
     */
    public static function renderView(HearthBlock $block): string
    {
        $type = self::make($block->type);

        return view('hearthblocks::blocks.' . $type->view(), $type->viewData($block))->render();
    }
}