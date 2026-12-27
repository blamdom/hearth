@php($s = $settings)
@php($items = $settings['items'] ?? [])
@php($cols = max(1, min(4, (int) ($s['columns'] ?? 3))))
@if (count($items) > 0)
<section class="hb-gallery">
    <style>
        .hb-gallery { padding: 72px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-gallery-inner { max-width: 1080px; margin: 0 auto; }
        .hb-gallery-head { text-align: center; margin-bottom: 36px; }
        .hb-gallery-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-gallery-grid { display: grid; grid-template-columns: repeat({{ $cols }}, 1fr); gap: 14px; }
        @media (max-width: 768px) { .hb-gallery-grid { grid-template-columns: 1fr; } }
        .hb-gallery-item { border-radius: 14px; overflow: hidden; background: hsl(var(--color-card, 0 0% 100%)); border: 1px solid hsl(var(--color-neutral, 36 9% 90%)); }
        .hb-gallery-item img { width: 100%; aspect-ratio: 4 / 3; object-fit: cover; display: block; }
        .hb-gallery-caption { padding: 10px 14px; font-size: 13px; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-gallery-placeholder { aspect-ratio: 4 / 3; display: flex; align-items: center; justify-content: center; color: hsl(var(--color-muted, 218 4% 45%)); background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 6%, transparent); }
    </style>
    <div class="hb-gallery-inner">
        @if (!empty($s['heading']))
            <div class="hb-gallery-head"><h2>{{ $s['heading'] }}</h2></div>
        @endif
        <div class="hb-gallery-grid">
            @foreach ($items as $item)
                <div class="hb-gallery-item">
                    @if (!empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['alt'] ?? '' }}" loading="lazy">
                    @else
                        <div class="hb-gallery-placeholder"><i class="ri-image-line"></i> No image set</div>
                    @endif
                    @if (!empty($item['caption']))
                        <div class="hb-gallery-caption">{{ $item['caption'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif