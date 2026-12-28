{{-- Hearth storefront: category page. Same data contract as default (category, categories, childCategories, products). --}}
<div class="pg">
    <div class="wrap">
        <header class="pg-head">
            <h1>{{ $category->name }}</h1>
            @if (trim(strip_tags((string) $category->description)) !== '')
            <article class="pg-desc">{!! $category->description !!}</article>
            @endif
            @if (count($categories) > 1)
            <nav class="pg-chips" aria-label="Categories">
                @foreach ($categories as $ccategory)
                <a href="{{ route('category.show', ['category' => $ccategory->slug]) }}" wire:navigate
                    @if ($category->id == $ccategory->id) class="active" aria-current="page" @endif>
                    {{ $ccategory->name }}
                </a>
                @endforeach
            </nav>
            @endif
        </header>

        @if (count($childCategories) >= 1)
        <div class="pcard-grid">
            @foreach ($childCategories as $childCategory)
            <div class="pcard">
                @if ($childCategory->image)
                <img src="{{ Storage::url($childCategory->image) }}" alt="{{ $childCategory->name }}" loading="lazy">
                @endif
                <div class="pcard-body">
                    <h2>{{ $childCategory->name }}</h2>
                    @if (theme('show_category_description', true) && trim(strip_tags((string) $childCategory->description)) !== '')
                    <div class="pcard-desc">{!! $childCategory->description !!}</div>
                    @endif
                    <a href="{{ route('category.show', ['category' => $childCategory->slug]) }}" wire:navigate class="btn btn-primary">
                        {{ __('common.button.view') }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        <div class="pcard-grid">
            @foreach ($products as $product)
            <div class="pcard">
                @if ($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" loading="lazy">
                @endif
                <div class="pcard-body">
                    <h2>{{ $product->name }}</h2>
                    <div class="pcard-price">
                        <span class="pcard-price-label">from</span>
                        {{ $product->price()->formatted->price }}
                    </div>
                    @if (theme('direct_checkout', false) && trim(strip_tags((string) $product->description)) !== '')
                    <div class="pcard-desc">{!! $product->description !!}</div>
                    @endif
                    <div class="pcard-actions">
                        @if ($product->stock !== 0 && $product->price()->available && theme('direct_checkout', false))
                        <a href="{{ route('products.checkout', ['category' => $product->category, 'product' => $product->slug]) }}"
                            wire:navigate class="btn btn-primary" style="flex:1">
                            {{ __('product.add_to_cart') }}
                        </a>
                        @else
                        <a href="{{ route('products.show', ['category' => $product->category, 'product' => $product->slug]) }}"
                            wire:navigate class="btn btn-primary" style="flex:1">
                            {{ __('common.button.view') }}
                        </a>
                        @if ($product->stock !== 0 && $product->price()->available)
                        <a href="{{ route('products.checkout', ['category' => $category, 'product' => $product->slug]) }}"
                            wire:navigate class="btn btn-ghost btn-cart" aria-label="{{ __('product.add_to_cart') }}">
                            <x-ri-shopping-bag-4-fill class="size-5" />
                        </a>
                        @endif
                        @endif
                    </div>
                    @if ($product->stock === 0)
                    <span class="psoldout">Sold out</span>
                    @endif
                </div>
            </div>
            @endforeach

            @if (count($products) < 1 && count($childCategories) < 1)
            <div class="pg-empty">
                <p>Nothing here yet — check back soon.</p>
                <a href="{{ route('home') }}" wire:navigate class="btn btn-ghost">Back to home</a>
            </div>
            @endif
        </div>
    </div>
</div>
