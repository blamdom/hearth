<div x-data="{ open: false }">
    <div x-anchor.offset.3="$refs.trigger" x-show="open"
        class="absolute top-0 left-0 text-sm w-max p-[6px] px-2 rounded-[8px] shadow-lg z-10 border"
        style="background:var(--card);border-color:var(--line);color:var(--ink)"
        aria-describedby="tooltip">
        {{ $message }}
        <div
            class="arrow absolute w-2 h-2 rotate-45 -top-1 left-1/2 -translate-x-1/2"
            style="background:var(--card);border-left:1px solid var(--line);border-top:1px solid var(--line)">
        </div>
    </div>
    <div aria-describedby="tooltip" class="underline decoration-dotted cursor-help" x-ref="trigger" @mouseover="open = true"
        @mouseout="open = false">
        {{ $slot }}
    </div>
</div>
