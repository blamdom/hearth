<?php

namespace Paymenter\Extensions\Others\HearthBlocks\Livewire\Pages;

use Livewire\Component;
use Paymenter\Extensions\Others\HearthBlocks\Models\HearthPage;

class Show extends Component
{
    public HearthPage $page;

    public function mount()
    {
        if (! $this->page->published) {
            return abort(404);
        }
    }

    public function render()
    {
        return view('hearthblocks::page');
    }
}