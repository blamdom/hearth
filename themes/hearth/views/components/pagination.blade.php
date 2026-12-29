<div class="flex justify-center">
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="flex gap-2 items-center">
            <span>
                @if ($paginator->onFirstPage())
                    <span class="px-4 py-2 rounded-[10px] cursor-not-allowed opacity-40 border"
                        style="background:var(--card);border-color:var(--line);color:var(--ink)">{!! __('pagination.previous') !!}</span>
                @else
                    <button wire:click="previousPage" wire:loading.attr="disabled" rel="prev"
                        class="px-4 py-2 rounded-[10px] border transition-opacity hover:opacity-75"
                        style="background:var(--card);border-color:var(--line);color:var(--ink)">{!! __('pagination.previous') !!}</button>
                @endif
            </span>

            @foreach ($elements as $element)
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if (
                            $page == $paginator->currentPage() ||
                                $page <= 2 ||
                                $page > $paginator->lastPage() - 2 ||
                                abs($paginator->currentPage() - $page) <= 1)
                            <span>
                                <button wire:click="gotoPage({{ $page }})" wire:loading.attr="disabled"
                                    class="px-4 py-2 rounded-[10px] cursor-pointer transition-opacity hover:opacity-75 border {{ $page === $paginator->currentPage() ? 'font-bold' : '' }}"
                                    style="{{ $page === $paginator->currentPage() ? 'background:var(--accent);border-color:var(--accent);color:#fff' : 'background:var(--card);border-color:var(--line);color:var(--ink)' }}">{{ $page }}</button>
                            </span>
                        @elseif($page == 3 || $page == $paginator->lastPage() - 3)
                            <span class="px-2 py-2" style="color:var(--ink-3)">
                                <span>...</span>
                            </span>
                        @endif
                    @endforeach
                @else
                    <span class="px-2 py-2" style="color:var(--ink-3)">
                        <span>...</span>
                    </span>
                @endif
            @endforeach


            <span>
                @if ($paginator->onLastPage())
                    <span class="px-4 py-2 rounded-[10px] cursor-not-allowed opacity-40 border"
                        style="background:var(--card);border-color:var(--line);color:var(--ink)">{!! __('pagination.next') !!}</span>
                @else
                    <button wire:click="nextPage" wire:loading.attr="disabled" rel="next"
                        class="px-4 py-2 rounded-[10px] border transition-opacity hover:opacity-75"
                        style="background:var(--card);border-color:var(--line);color:var(--ink)">{!! __('pagination.next') !!}</button>
                @endif
            </span>
        </nav>
    @endif
</div>
