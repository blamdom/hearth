@if($cartCount > 0)
<div class="w-10 h-10 flex items-center justify-center rounded-[10px] hover:bg-white/5 transition relative" style="color:var(--ink)">
    <x-navigation.link :href="route('cart')" style="color:inherit">
        <x-ri-shopping-bag-4-fill class="size-4" />
          <div class="absolute inline-flex items-center justify-center w-4 h-4 font-bold text-white bg-red-600 rounded-full top-0 end-0">
            {{ $cartCount }}
        </div>
    </x-navigation.link>
</div>
@endif
