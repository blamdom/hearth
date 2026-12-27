<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Admin;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Str;
use Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry;

/**
 * Builds the block Repeater schema straight from the registry.
 *
 * Every registered block type contributes its fields(); each field is gated
 * by `type === <block type>` so one form serves all blocks (WordPress-style:
 * pick a block type, only its fields show). Register a new BlockType and its
 * editor UI appears automatically — no form code to maintain twice.
 */
class BlockForm
{
    /**
     * @return array<int, \Filament\Schemas\Components\Component>
     */
    public static function schema(): array
    {
        $components = [
            Select::make('type')
                ->label('Block type')
                ->options(fn () => collect(BlockRegistry::all())
                    ->map(fn ($blockType) => $blockType->label())
                    ->toArray())
                ->placeholder('Choose a block type')
                ->required()
                ->live()
                ->columnSpanFull(),
        ];

        foreach (BlockRegistry::all() as $type => $blockType) {
            foreach ($blockType->fields() as $field) {
                $components[] = self::component($type, $field);
            }
        }

        return $components;
    }

    /**
     * @param array<string, mixed> $field
     */
    protected static function component(string $type, array $field)
    {
        $visible = fn (Get $get) => $get('type') === $type;
        $name = (string) $field['name'];
        $label = $field['label'] ?? Str::headline($name);
        $path = 'settings.' . $name;
        $fieldType = (string) ($field['type'] ?? 'text');
        $componentHint = $field['component'] ?? null;

        if ($fieldType === 'repeater') {
            return self::nestedRepeater($path, $label, $field, $visible);
        }

        $base = match ($componentHint ?? $fieldType) {
            'rich_editor' => RichEditor::make($path)->label($label)->columnSpanFull(),
            'select' => Select::make($path)
                ->label($label)
                ->options($field['options'] ?? [])
                ->searchable($field['searchable'] ?? false),
            'textarea', 'markdown' => Textarea::make($path)->label($label)->columnSpanFull(),
            'switch' => Toggle::make($path)->label($label),
            default => TextInput::make($path)->label($label)->maxLength(2048),
        };

        return $base->visible($visible);
    }

    /**
     * @param array<string, mixed> $field
     */
    protected static function nestedRepeater(string $path, string $label, array $field, callable $visible): Repeater
    {
        $inner = [];

        foreach ($field['item_fields'] ?? [] as $itemField) {
            $itemName = (string) $itemField['name'];
            $itemLabel = $itemField['label'] ?? Str::headline($itemName);

            $inner[] = match ((string) ($itemField['type'] ?? 'text')) {
                'textarea' => Textarea::make($itemName)->label($itemLabel),
                default => TextInput::make($itemName)->label($itemLabel)->maxLength(512),
            };
        }

        return Repeater::make($path)
            ->label($label)
            ->schema($inner)
            ->visible($visible)
            ->collapsible()
            ->reorderable()
            ->default([])
            ->columnSpanFull();
    }
}