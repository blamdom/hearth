<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HearthBlock extends Model
{
    protected $table = 'ext_hearth_blocks';

    protected $fillable = [
        'page_id',
        'type',
        'settings',
        'sort',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function page(): BelongsTo
    {
        // Explicit FK: Eloquent would infer "hearth_page_id" from the model
        // name, but the migration column is "page_id".
        return $this->belongsTo(HearthPage::class, 'page_id');
    }
}