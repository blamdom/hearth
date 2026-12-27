@php($s = $settings)
@php($items = $settings['items'] ?? [])
@if (count($items) > 0)
<section class="hb-features">
    <style>
        .hb-features { padding: 72px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-features-inner { max-width: 1080px; margin: 0 auto; }
        .hb-features-head { text-align: center; margin-bottom: 40px; }
        .hb-features-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-features-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px; }
        .hb-feature { padding: 22px; border-radius: 14px; background: hsl(var(--color-card, 0 0% 100%)); border: 1px solid hsl(var(--color-neutral, 36 9% 90%)); }
        .hb-feature-icon {
            width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;
            background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 12%, transparent);
            color: hsl(var(--color-primary, 224 76% 48%)); font-size: 19px;
        }
        .hb-feature-title { margin-top: 14px; font-size: 15.5px; font-weight: 600; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-feature-text { margin-top: 6px; font-size: 13.5px; line-height: 1.55; color: hsl(var(--color-muted, 218 4% 45%)); }
    </style>
    <div class="hb-features-inner">
        @if (!empty($s['heading']))
            <div class="hb-features-head"><h2>{{ $s['heading'] }}</h2></div>
        @endif
        <div class="hb-features-grid">
            @foreach ($items as $item)
                <div class="hb-feature">
                    <div class="hb-feature-icon">
                        @if (!empty($item['icon']))
                            <i class="{{ $item['icon'] }}"></i>
                        @else
                            <i class="ri-star-line"></i>
                        @endif
                    </div>
                    <div class="hb-feature-title">{{ $item['title'] ?? '' }}</div>
                    @if (!empty($item['text']))
                        <div class="hb-feature-text">{{ $item['text'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif