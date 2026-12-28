{{-- Hearth storefront: product page. Same data contract as default (category, product). --}}
<div class="pg">
    <div class="wrap">
        <div class="pg-product @if(!$product->image) pg-product-nofeature @endif">
            @if ($product->image)
            <div class="pg-feature">
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}">
            </div>
            @endif
            <div class="pg-info">
                @if ($product->stock === 0)
                <span class="pstock pstock-out">{{ __('product.out_of_stock', ['product' => $product->name]) }}</span>
                @elseif($product->stock > 0)
                <span class="pstock pstock-in">{{ __('product.in_stock') }}</span>
                @endif
                <h1>{{ $product->name }}</h1>
                <div class="pg-price">{{ $product->price()->formatted->price }}</div>
                <article class="pg-body">
                    {!! $product->description !!}
                </article>
                @if ($product->stock !== 0 && $product->price()->available)
                <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                    wire:navigate class="btn btn-primary pg-buy">
                    {{ __('product.add_to_cart') }}
                </a>
                @endif
            </div>
        </div>
    </div>
</div>
