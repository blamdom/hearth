{{--
    HearthBlocks page wrapper.
    IMPORTANT: Livewire full-page components allow exactly ONE root element —
    keep this <div> as the single root (see themes/hearth/views/home.blade.php).
--}}
<div class="hb-page">
    <style>
        .hb-page {
            width: 100%;
        }

        .hb-page-intro {
            max-width: 760px;
            margin: 0 auto;
            padding: 4px 24px 0;
            color: hsl(var(--color-muted, 218 4% 45%));
            font-size: 15px;
            line-height: 1.6;
        }

        .hb-empty {
            max-width: 760px;
            margin: 48px auto;
            padding: 28px 24px;
            border: 1px dashed hsl(var(--color-neutral, 36 9% 90%));
            border-radius: 12px;
            text-align: center;
            color: hsl(var(--color-muted, 218 4% 45%));
            font-size: 14.5px;
        }
    </style>

    @php($blocks = $page->blocks()->get())

    @if ($page->description)
        <div class="hb-page-intro">{{ $page->description }}</div>
    @endif

    @foreach ($blocks as $block)
        {{-- stale/unknown type (removed block, restored backup) renders nothing
             instead of 500ing the whole page (make() throws) --}}
        @if (\Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry::has($block->type))
            {!! \Paymenter\Extensions\Others\HearthBlocks\Blocks\BlockRegistry::renderView($block) !!}
        @endif
    @endforeach

    @if ($blocks->isEmpty())
        <div class="hb-empty">This page has no blocks yet — add some in the admin editor.</div>
    @endif

    {{-- Live editor entry point: only visible to users allowed to edit pages --}}
    @auth
        @if (auth()->user()->can('update', $page))
            <a class="hb-edit-open" href="{{ route('hearthblocks.edit', ['page' => $page->slug]) }}">&#9998; Edit page</a>
            <style>
                .hb-edit-open{position:fixed;right:18px;bottom:18px;z-index:50;background:#17181A;color:#fff;font-size:13.5px;font-weight:600;padding:10px 16px;border-radius:999px;box-shadow:0 10px 28px rgba(0,0,0,.28);opacity:.85}
                .hb-edit-open:hover{opacity:1}
            </style>
        @endif
    @endauth
</div>