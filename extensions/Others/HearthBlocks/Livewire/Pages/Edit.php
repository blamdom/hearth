<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthBlock;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthPage;

/**
 * Front-end live editor (WordPress/Kubio style): admins open /pages/<slug>/edit,
 * hover sections, edit fields in a side drawer with live preview, add/move/
 * duplicate/delete blocks — no admin panel round-trip.
 *
 * Security: every render AND every mutation re-checks the HearthPagePolicy
 * `update` permission (raw-HTML blocks make page editing privileged). Block
 * lookups ALWAYS go through $this->page->blocks(), so a tampered block id can
 * never touch another page. Repeater values are never round-tripped through
 * the client — they persist untouched from the DB copy of the settings.
 */
class Edit extends Component
{
    #[Locked]
    public HearthPage $page;

    public ?int $editingId = null;

    /** @var array<string, mixed> scalar field values for the open block */
    public array $form = [];

    #[Locked]
    public array $editingSchema = [];

    public bool $palette = false;

    public ?int $confirmDelete = null;

    public string $savedFlash = '';

    // Page meta (bottom bar)
    public string $title = '';

    public string $description = '';

    public bool $published = false;

    public function mount(): void
    {
        $this->authorizeEditing();
        $this->title = $this->page->title;
        $this->description = (string) ($this->page->description ?? '');
        $this->published = (bool) $this->page->published;
    }

    private function authorizeEditing(): void
    {
        abort_unless(auth()->check() && auth()->user()->can('update', $this->page), 403);
    }

    private function blockFor(int $id): HearthBlock
    {
        return $this->page->blocks()->findOrFail($id);
    }

    public function savePage(): void
    {
        $this->authorizeEditing();
        $data = $this->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $this->page->update([
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'published' => $this->published,
        ]);
        $this->savedFlash = 'page';
    }

    public function startEdit(int $id): void
    {
        $this->authorizeEditing();
        $block = $this->blockFor($id);
        $schema = BlockRegistry::make($block->type)->fields();

        $this->editingSchema = array_values(array_filter(
            $schema, fn ($f) => ($f['type'] ?? '') !== 'repeater'
        ));

        $settings = $block->settings ?? [];
        $this->form = [];
        foreach ($this->editingSchema as $f) {
            $value = $settings[$f['name']] ?? ($f['default'] ?? (($f['type'] ?? '') === 'switch' ? false : ''));
            $this->form[$f['name']] = is_scalar($value) ? $value : '';
        }

        $this->editingId = $id;
        $this->palette = false;
        $this->confirmDelete = null;
        $this->savedFlash = '';
    }

    public function cancelEdit(): void
    {
        $this->editingId = null;
        $this->form = [];
        $this->editingSchema = [];
        $this->savedFlash = '';
    }

    public function saveBlock(): void
    {
        $this->authorizeEditing();
        $block = $this->blockFor($this->editingId ?? 0);

        $rules = [];
        foreach ($this->editingSchema as $f) {
            $key = 'form.' . $f['name'];
            switch ($f['type'] ?? 'text') {
                case 'switch':
                    $rules[$key] = ['nullable', 'boolean'];

                    break;
                case 'select':
                    $rules[$key] = ['nullable', 'string', 'in:' . implode(',', array_keys($f['options'] ?? []))];

                    break;
                case 'textarea':
                case 'markdown':
                    $rules[$key] = ['nullable', 'string', 'max:40000'];

                    break;
                default:
                    $rules[$key] = ['nullable', 'string', 'max:2000'];
            }
        }
        $this->validate($rules);

        // Merge onto the DB copy so repeater (admin-only) keys survive untouched.
        $settings = $block->settings ?? [];
        foreach ($this->editingSchema as $f) {
            $name = $f['name'];
            $value = $this->form[$name] ?? null;
            if (($f['type'] ?? '') === 'switch') {
                $settings[$name] = (bool) $value;
            } elseif ($value === null || $value === '') {
                unset($settings[$name]);
            } else {
                $settings[$name] = (string) $value;
            }
        }
        $block->update(['settings' => $settings]);
        $this->savedFlash = 'block';
    }

    public function addBlock(string $type): void
    {
        $this->authorizeEditing();
        abort_unless(BlockRegistry::has($type), 422);

        $block = HearthBlock::create([
            'page_id' => $this->page->id,
            'type' => $type,
            'settings' => [],
            'sort' => ((int) $this->page->blocks()->max('sort')) + 1,
        ]);

        $this->startEdit($block->id);
    }

    public function moveBlock(int $id, string $dir): void
    {
        $this->authorizeEditing();
        $block = $this->blockFor($id);
        $sibling = $dir === 'up'
            ? $this->page->blocks()->where('sort', '<', $block->sort)->orderByDesc('sort')->first()
            : $this->page->blocks()->where('sort', '>', $block->sort)->orderBy('sort')->first();

        if (! $sibling) {
            return;
        }

        $swap = $block->sort;
        $block->update(['sort' => $sibling->sort]);
        $sibling->update(['sort' => $swap]);
    }

    public function duplicateBlock(int $id): void
    {
        $this->authorizeEditing();
        $block = $this->blockFor($id);

        HearthBlock::create([
            'page_id' => $this->page->id,
            'type' => $block->type,
            'settings' => $block->settings,
            'sort' => ((int) $this->page->blocks()->max('sort')) + 1,
        ]);
    }

    public function askDelete(int $id): void
    {
        $this->authorizeEditing();
        $this->blockFor($id);
        $this->confirmDelete = $this->confirmDelete === $id ? null : $id;
    }

    public function deleteBlock(int $id): void
    {
        $this->authorizeEditing();
        $this->blockFor($id)->delete();

        if ($this->editingId === $id) {
            $this->cancelEdit();
        }
        $this->confirmDelete = null;
    }

    public function togglePalette(): void
    {
        $this->authorizeEditing();
        $this->palette = ! $this->palette;
    }

    public function render()
    {
        $this->authorizeEditing();

        return view('hearthblocks::edit', [
            'blocks' => $this->page->blocks()->orderBy('sort')->get(),
            'registry' => BlockRegistry::all(),
            // Live preview: the block currently open in the drawer renders from
            // the in-flight form values instead of the saved settings.
            'preview' => function (HearthBlock $block): HearthBlock {
                if ($this->editingId === $block->id && $this->form !== []) {
                    $rendered = clone $block;
                    $rendered->settings = array_merge($block->settings ?? [], $this->form);

                    return $rendered;
                }

                return $block;
            },
        ]);
    }
}
