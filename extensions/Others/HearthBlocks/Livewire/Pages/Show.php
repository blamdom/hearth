<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages;

use Livewire\Attributes\Locked;
use Livewire\Component;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthPage;

class Show extends Component
{
    // Defense in depth (audit 2026-12-27): Livewire's payload checksum already
    // prevents client tampering with this model reference, but #[Locked] makes
    // the server-authoritative intent explicit and excludes the property from
    // the client snapshot entirely.
    #[Locked]
    public HearthPage $page;

    public function mount()
    {
        if (! $this->page->published) {
            return abort(404);
        }
    }

    public function render()
    {
        // Re-check on every render so authorization never depends solely on
        // mount() having run (defense in depth).
        abort_unless($this->page->published, 404);

        return view('hearthblocks::page');
    }
}