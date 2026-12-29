@props(['href', 'spa' => true])
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'flex flex-row items-center p-3 gap-2 text-sm font-semibold text-wrap rounded-[10px] transition-colors ' . ($href === request()->url() ? '' : 'hover:opacity-80')]) }} @if($spa) wire:navigate @endif>
    {{ $slot }}
</a>
