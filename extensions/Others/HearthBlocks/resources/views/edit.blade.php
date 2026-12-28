{{--
    HearthBlocks LIVE EDITOR — single root (Livewire full-page component rule).
    Renders the page itself with per-block toolbars + side drawer.
    Admin-only: the Edit component aborts 403 before this ever renders.
--}}
<div class="hb-edit-root">
    <style>
        .hb-edit-root{width:100%;padding-bottom:86px}
        .hbwb{position:relative;outline:1.5px dashed transparent;outline-offset:-1.5px;transition:outline-color .12s ease}
        .hbwb:hover{outline-color:hsl(224 76% 48% / .5)}
        .hbwb-active{outline:2px solid hsl(224 76% 48%);outline-offset:-2px}
        .hbwb-bar{position:absolute;top:0;right:0;z-index:40;display:flex;gap:2px;align-items:center;background:#17181A;color:#fff;border-radius:0 0 8px 8px;padding:3px 6px;opacity:.35;transition:opacity .12s ease;font-size:12px}
        .hbwb:hover>.hbwb-bar,.hbwb-active>.hbwb-bar{opacity:1}
        .hbwb-name{padding:2px 8px;color:rgba(255,255,255,.65);font-weight:600;letter-spacing:.03em}
        .hbwb-bar button{all:unset;cursor:pointer;color:#fff;padding:4px 7px;border-radius:6px;line-height:1;font-size:13px}
        .hbwb-bar button:hover{background:rgba(255,255,255,.14)}
        .hbwb-bar button.hbwb-danger:hover{background:#B4453F}
        .hbwb-bar button.hbwb-danger-armed{background:#B4453F;font-weight:700}
        .hb-edit-bar{position:fixed;left:50%;transform:translateX(-50%);bottom:14px;z-index:70;display:flex;gap:10px;align-items:center;background:#17181A;color:#fff;border-radius:14px;padding:10px 14px;box-shadow:0 14px 40px rgba(0,0,0,.35);max-width:min(96vw,980px);flex-wrap:wrap}
        .hb-edit-bar input[type=text]{background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.18);border-radius:8px;color:#fff;padding:8px 10px;font-size:14px;min-width:180px;max-width:260px}
        .hb-edit-bar input:focus{outline:2px solid hsl(224 76% 48%)}
        .hb-edit-bar label{display:flex;gap:6px;align-items:center;font-size:13px;cursor:pointer;user-select:none}
        .hb-edit-bar button,.hb-edit-bar a.hb-linkbtn{all:unset;cursor:pointer;background:hsl(224 76% 48%);color:#fff;font-weight:600;font-size:13.5px;padding:9px 15px;border-radius:9px;text-align:center}
        .hb-edit-bar button.hb-ghostbtn{background:rgba(255,255,255,.12)}
        .hb-edit-bar .hb-flash{color:#7DD3A0;font-size:13px;font-weight:600}
        .hb-drawer{position:fixed;top:0;right:0;bottom:0;width:min(420px,94vw);background:#17181A;color:#fff;z-index:80;box-shadow:-18px 0 50px rgba(0,0,0,.4);display:flex;flex-direction:column}
        .hb-drawer-head{display:flex;justify-content:space-between;align-items:center;padding:16px 18px;border-bottom:1px solid rgba(255,255,255,.12)}
        .hb-drawer-head h3{margin:0;font-size:16px}
        .hb-drawer-body{flex:1;overflow-y:auto;padding:16px 18px;display:flex;flex-direction:column;gap:14px}
        .hb-drawer-body label.hb-field{display:block;font-size:13px;font-weight:600;color:rgba(255,255,255,.85);margin-bottom:5px}
        .hb-drawer-body input[type=text],.hb-drawer-body textarea,.hb-drawer-body select{width:100%;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.18);border-radius:9px;color:#fff;padding:9px 11px;font-size:14px;font-family:inherit}
        .hb-drawer-body textarea{min-height:120px;white-space:pre-wrap}
        .hb-drawer-body input:focus,.hb-drawer-body textarea:focus,.hb-drawer-body select:focus{outline:2px solid hsl(224 76% 48%)}
        .hb-drawer-body .hb-hint{font-size:12px;color:rgba(255,255,255,.5);margin-top:4px;line-height:1.5}
        .hb-drawer-foot{padding:14px 18px;border-top:1px solid rgba(255,255,255,.12);display:flex;gap:10px;justify-content:flex-end}
        .hb-drawer-foot button{all:unset;cursor:pointer;font-weight:600;font-size:14px;padding:10px 18px;border-radius:9px;background:hsl(224 76% 48%);color:#fff}
        .hb-drawer-foot button.hb-ghostbtn{background:rgba(255,255,255,.12)}
        .hb-drawer .hb-err{color:#F2A9A3;font-size:12.5px}
        .hb-palette{position:fixed;inset:0;z-index:90;background:rgba(10,10,10,.55);display:flex;align-items:center;justify-content:center;padding:20px}
        .hb-palette-grid{background:#17181A;color:#fff;border-radius:16px;padding:22px;max-width:640px;width:100%;max-height:80vh;overflow-y:auto;display:grid;grid-template-columns:repeat(auto-fill,minmax(170px,1fr));gap:10px}
        .hb-palette-grid h3{grid-column:1/-1;margin:0 0 4px;font-size:16px}
        .hb-palette-grid button{all:unset;cursor:pointer;border:1px solid rgba(255,255,255,.16);border-radius:10px;padding:13px;font-size:14px;font-weight:600;text-align:center}
        .hb-palette-grid button:hover{background:hsl(224 76% 48%);border-color:transparent}
        .hb-palette-close{grid-column:1/-1;text-align:right}
    </style>

    @foreach ($blocks as $block)
        @if (\Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry::has($block->type))
            @php($bt = \Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry::make($block->type))
            <div class="hbwb {{ $editingId === $block->id ? 'hbwb-active' : '' }}" wire:key="wb-{{ $block->id }}">
                <div class="hbwb-bar">
                    <span class="hbwb-name">{{ $bt->label() }}</span>
                    <button type="button" title="Edit" aria-label="Edit {{ $bt->label() }}"
                        wire:click="startEdit({{ $block->id }})">&#9998;</button>
                    <button type="button" title="Move up" aria-label="Move up"
                        wire:click="moveBlock({{ $block->id }}, 'up')">&uarr;</button>
                    <button type="button" title="Move down" aria-label="Move down"
                        wire:click="moveBlock({{ $block->id }}, 'down')">&darr;</button>
                    <button type="button" title="Duplicate" aria-label="Duplicate"
                        wire:click="duplicateBlock({{ $block->id }})">&#10697;</button>
                    @if ($confirmDelete === $block->id)
                        <button type="button" class="hbwb-danger hbwb-danger-armed" wire:click="deleteBlock({{ $block->id }})">Sure?</button>
                        <button type="button" wire:click="askDelete({{ $block->id }})">Keep</button>
                    @else
                        <button type="button" class="hbwb-danger" title="Delete" aria-label="Delete"
                            wire:click="askDelete({{ $block->id }})">&#10005;</button>
                    @endif
                </div>
                <div class="hbwb-content">
                    {!! \Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry::renderView($preview($block)) !!}
                </div>
            </div>
        @else
            <div class="hbwb" wire:key="wb-{{ $block->id }}">
                <div class="hbwb-bar">
                    <span class="hbwb-name">unknown block</span>
                    <button type="button" class="hbwb-danger" wire:click="askDelete({{ $block->id }})">&#10005;</button>
                </div>
            </div>
        @endif
    @endforeach

    @if ($blocks->isEmpty())
        <div style="max-width:600px;margin:64px auto;padding:28px;border:1px dashed rgba(128,128,128,.5);border-radius:12px;text-align:center">
            Empty page — hit <strong>+ Add block</strong> below to build it.
        </div>
    @endif

    {{-- Bottom editor bar --}}
    <div class="hb-edit-bar">
        <input type="text" wire:model.live.debounce.600ms="title" aria-label="Page title" placeholder="Page title">
        <label><input type="checkbox" wire:model.live="published"> Published</label>
        <button type="button" wire:click="savePage">Save page</button>
        <button type="button" class="hb-ghostbtn" wire:click="togglePalette">{{ $palette ? 'Close' : '+ Add block' }}</button>
        <a class="hb-linkbtn" href="{{ route('hearthblocks.page', ['page' => $page->slug]) }}">View page</a>
        <span class="hb-flash">{{ $savedFlash ? 'Saved ✓' : '' }}</span>
    </div>

    {{-- Field drawer --}}
    @if ($editingId !== null)
        <div class="hb-drawer" role="dialog" aria-label="Edit block" wire:key="drawer-{{ $editingId }}">
            <div class="hb-drawer-head">
                <h3>Edit block</h3>
                <button type="button" class="hb-ghostbtn" wire:click="cancelEdit" style="all:unset;cursor:pointer;padding:6px 10px;border-radius:8px;font-size:18px" aria-label="Close">&times;</button>
            </div>
            <div class="hb-drawer-body">
                @foreach ($editingSchema as $field)
                    <div>
                        <label class="hb-field" for="hbf-{{ $field['name'] }}">{{ $field['label'] }}</label>
                        @if (($field['type'] ?? '') === 'textarea' || ($field['type'] ?? '') === 'markdown')
                            <textarea id="hbf-{{ $field['name'] }}" rows="7"
                                wire:model.live.debounce.700ms="form.{{ $field['name'] }}">{{ $form[$field['name']] ?? '' }}</textarea>
                        @elseif(($field['type'] ?? '') === 'select')
                            <select id="hbf-{{ $field['name'] }}" wire:model.live="form.{{ $field['name'] }}">
                                <option value="">—</option>
                                @foreach (($field['options'] ?? []) as $optValue => $optLabel)
                                    <option value="{{ $optValue }}">{{ $optLabel }}</option>
                                @endforeach
                            </select>
                        @elseif(($field['type'] ?? '') === 'switch')
                            <label style="display:flex;gap:8px;align-items:center;font-size:14px">
                                <input type="checkbox" wire:model.live="form.{{ $field['name'] }}"> On
                            </label>
                        @else
                            <input type="text" id="hbf-{{ $field['name'] }}"
                                wire:model.live.debounce.700ms="form.{{ $field['name'] }}">
                        @endif
                        @if (! empty($field['description']))
                            <div class="hb-hint">{{ $field['description'] }}</div>
                        @endif
                        @error('form.' . $field['name'])
                            <div class="hb-err">{{ $message }}</div>
                        @enderror
                    </div>
                @endforeach
            </div>
            <div class="hb-drawer-foot">
                <button type="button" class="hb-ghostbtn" wire:click="cancelEdit">Done</button>
                <button type="button" wire:click="saveBlock">Save</button>
            </div>
        </div>
    @endif

    {{-- Add-block palette --}}
    @if ($palette)
        <div class="hb-palette" wire:click.self="togglePalette">
            <div class="hb-palette-grid">
                <h3>Add a block</h3>
                @foreach ($registry as $type => $blockType)
                    <button type="button" wire:click="addBlock('{{ $type }}')">{{ $blockType->label() }}</button>
                @endforeach
            </div>
        </div>
    @endif
</div>
