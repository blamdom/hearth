@php($s = $settings)
@php($items = $settings['items'] ?? [])
@if (count($items) > 0)
<section class="hb-testimonials">
    <style>
        .hb-testimonials { padding: 72px 24px; background: hsl(var(--color-background-secondary, 43 23% 94%)); }
        .hb-testimonials-inner { max-width: 1080px; margin: 0 auto; }
        .hb-testimonials-head { text-align: center; margin-bottom: 40px; }
        .hb-testimonials-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-testi-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
        .hb-testi-card { padding: 24px; border-radius: 14px; background: hsl(var(--color-card, 0 0% 100%)); border: 1px solid hsl(var(--color-neutral, 36 9% 90%)); display: flex; flex-direction: column; }
        .hb-testi-quote { font-size: 15px; line-height: 1.65; color: hsl(var(--color-base, 220 6% 10%)); flex-grow: 1; }
        .hb-testi-quote::before { content: '\201C'; color: hsl(var(--color-primary, 224 76% 48%)); font-weight: 700; }
        .hb-testi-quote::after { content: '\201D'; color: hsl(var(--color-primary, 224 76% 48%)); font-weight: 700; }
        .hb-testi-who { margin-top: 18px; padding-top: 14px; border-top: 1px solid hsl(var(--color-neutral, 36 9% 90%)); display: flex; align-items: center; gap: 12px; }
        .hb-testi-avatar { width: 40px; height: 40px; border-radius: 999px; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center; background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 12%, transparent); color: hsl(var(--color-primary, 224 76% 48%)); font-weight: 700; font-size: 15px; }
        .hb-testi-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .hb-testi-name { font-size: 14px; font-weight: 600; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-testi-role { font-size: 12.5px; color: hsl(var(--color-muted, 218 4% 45%)); }
    </style>
    <div class="hb-testimonials-inner">
        @if (!empty($s['heading']))
            <div class="hb-testimonials-head"><h2>{{ $s['heading'] }}</h2></div>
        @endif
        <div class="hb-testi-grid">
            @foreach ($items as $item)
                <div class="hb-testi-card">
                    <div class="hb-testi-quote">{{ $item['quote'] ?? '' }}</div>
                    <div class="hb-testi-who">
                        <div class="hb-testi-avatar">
                            @if (!empty($item['avatar']))
                                <img src="{{ $item['avatar'] }}" alt="{{ $item['name'] ?? '' }}" loading="lazy">
                            @else
                                {{ Str::substr($item['name'] ?? '?', 0, 1) }}
                            @endif
                        </div>
                        <div>
                            <div class="hb-testi-name">{{ $item['name'] ?? '' }}</div>
                            @if (!empty($item['role']))
                                <div class="hb-testi-role">{{ $item['role'] }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif