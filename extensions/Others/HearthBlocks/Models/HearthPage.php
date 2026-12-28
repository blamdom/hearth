<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry;

class HearthPage extends Model
{
    protected $table = 'ext_hearth_pages';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'published',
        'sort',
        'blocks', // virtual — intercepted by setBlocksAttribute(), never a column
    ];

    protected $casts = [
        'published' => 'boolean',
    ];

    /**
     * Pending repeater state from the admin form, synced to block rows on save().
     *
     * @var array<int, array<string, mixed>>|null
     */
    protected $pendingBlocks = null;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function blocks(): HasMany
    {
        // Explicit FK: Eloquent would infer "hearth_page_id" from the model
        // name, but the migration column is "page_id".
        return $this->hasMany(HearthBlock::class, 'page_id')->orderBy('sort');
    }

    /**
     * Blocks as repeater state for the admin form:
     * [{ 'type' => 'hero', 'settings' => [...] }, ...] in sort order.
     */
    public function getBlocksAttribute(): array
    {
        $rows = $this->relationLoaded('blocks') ? $this->getRelation('blocks') : $this->blocks()->get();

        return $rows
            ->map(fn (HearthBlock $block) => [
                'type' => $block->type,
                'settings' => $block->settings ?? [],
            ])
            ->values()
            ->all();
    }

    public function setBlocksAttribute($value): void
    {
        $this->pendingBlocks = is_array($value) ? $value : [];
    }

    public function save($options = [])
    {
        $saved = parent::save($options);

        if ($saved && $this->pendingBlocks !== null) {
            // Full-replace must be atomic: a mid-loop failure otherwise leaves
            // a published page with zero/partial blocks live on the site.
            DB::transaction(fn () => $this->syncBlocks($this->pendingBlocks));
            $this->pendingBlocks = null;
            $this->unsetRelation('blocks');
        }

        return $saved;
    }

    /**
     * Full-replace sync (v1): block rows are recreated in sort order on every
     * save. Block ids are not referenced by anything external, so regenerating
     * them is safe. Unknown types are skipped defensively.
     *
     * @param array<int, array<string, mixed>> $items
     */
    private function syncBlocks(array $items): void
    {
        $this->blocks()->delete();

        foreach (array_values($items) as $index => $item) {
            $type = $item['type'] ?? null;

            if (! $type || ! BlockRegistry::has($type)) {
                continue;
            }

            $this->blocks()->create([
                'type' => $type,
                'settings' => $item['settings'] ?? [],
                'sort' => $index,
            ]);
        }
    }
}