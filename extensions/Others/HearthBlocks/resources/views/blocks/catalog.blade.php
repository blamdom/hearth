@php($s = $settings)
@php($categories = $data['categories'] ?? collect())
<section class="hb-catalog">
    <style>
        .hb-catalog { padding: 72px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-catalog-inner { max-width: 1080px; margin: 0 auto; }
        .hb-catalog-head { text-align: center; margin-bottom: 40px; }
        .hb-catalog-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-catalog-head p { margin: 12px auto 0; max-width: 560px; font-size: 15.5px; line-height: 1.6; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-catalog-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
        .hb-game {
            display: block; padding: 20px; border-radius: 14px; text-decoration: none;
            background: hsl(var(--color-card, 0 0% 100%)); border: 1px solid hsl(var(--color-neutral, 36 9% 90%));
            transition: border-color .15s ease, transform .15s ease;
        }
        .hb-game:hover { border-color: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 45%, hsl(var(--color-neutral, 36 9% 90%))); transform: translateY(-2px); }
        .hb-game-tile {
            width: 44px; height: 44px; border-radius: 10px; overflow: hidden;
            display: flex; align-items: center; justify-content: center;
            background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 12%, transparent);
            color: hsl(var(--color-primary, 224 76% 48%)); font-weight: 700; font-size: 18px;
        }
        .hb-game-tile img { width: 100%; height: 100%; object-fit: cover; }
        .hb-game-name { margin-top: 14px; font-size: 16px; font-weight: 600; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-game-desc { margin-top: 5px; font-size: 13.5px; line-height: 1.5; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-game-cta { margin-top: 14px; font-size: 13.5px; font-weight: 600; color: hsl(var(--color-primary, 224 76% 48%)); }
        .hb-catalog-empty { text-align: center; padding: 36px; border: 1px dashed hsl(var(--color-neutral, 36 9% 90%)); border-radius: 14px; color: hsl(var(--color-muted, 218 4% 45%)); font-size: 14.5px; }
    </style>
    <div class="hb-catalog-inner">
        <div class="hb-catalog-head">
            <h2>{{ $s['heading'] ?? 'Pick your game.' }}</h2>
            @if (!empty($s['subheading']))
                <p>{{ $s['subheading'] }}</p>
            @endif
        </div>
        @if ($categories->count() > 0)
            <div class="hb-catalog-grid">
                @foreach ($categories as $category)
                    <a class="hb-game" href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate>
                        <div class="hb-game-tile">
                            @if ($category->image)
                                <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                            @else
                                {{ Str::substr($category->name, 0, 1) }}
                            @endif
                        </div>
                        <div class="hb-game-name">{{ $category->name }}</div>
                        @if ($category->description)
                            <div class="hb-game-desc">{{ Str::limit(strip_tags($category->description), 90) }}</div>
                        @endif
                        <div class="hb-game-cta">{{ $s['cta_label'] ?? 'View plans' }} →</div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="hb-catalog-empty">The catalog is being stocked — check back soon.</div>
        @endif
    </div>
</section>