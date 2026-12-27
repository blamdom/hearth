@php($s = $settings)
@if (!empty($s['heading']) || !empty($s['text']))
<section class="hb-split{{ !empty($s['reverse']) ? ' hb-split-reverse' : '' }}{{ empty($s['image']) ? ' hb-split-noimg' : '' }}">
    <style>
        .hb-split { padding: 72px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-split-inner { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr; gap: 44px; align-items: center; }
        .hb-split-noimg .hb-split-inner { grid-template-columns: 1fr; max-width: 720px; }
        @media (max-width: 860px) { .hb-split-inner { grid-template-columns: 1fr; } }
        .hb-split-reverse .hb-split-media { order: -1; }
        @media (max-width: 860px) { .hb-split-reverse .hb-split-media { order: 0; } }
        .hb-split-media img { width: 100%; border-radius: 16px; display: block; }
        .hb-split-eyebrow { display: inline-block; padding: 4px 12px; border-radius: 999px; background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 10%, transparent); color: hsl(var(--color-primary, 224 76% 48%)); font-size: 12px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase; }
        .hb-split h2 { margin: 14px 0 0; font-size: clamp(24px, 3.2vw, 34px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-split-text { margin-top: 14px; font-size: 15.5px; line-height: 1.7; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-split-cta { display: inline-flex; align-items: center; gap: 8px; margin-top: 22px; padding: 11px 20px; border-radius: 10px; background: hsl(var(--color-primary, 224 76% 48%)); color: hsl(var(--color-inverted, 0 0% 100%)); font-size: 14.5px; font-weight: 600; text-decoration: none; }
        .hb-split-cta:hover { filter: brightness(1.08); }
    </style>
    <div class="hb-split-inner">
        <div class="hb-split-copy">
            @if (!empty($s['eyebrow']))
                <span class="hb-split-eyebrow">{{ $s['eyebrow'] }}</span>
            @endif
            <h2>{{ $s['heading'] ?? '' }}</h2>
            @if (!empty($s['text']))
                <div class="hb-split-text">{{ $s['text'] }}</div>
            @endif
            @if (!empty($s['cta_label']))
                <a class="hb-split-cta" href="{{ $s['cta_url'] ?? '#' }}" wire:navigate>{{ $s['cta_label'] }}</a>
            @endif
        </div>
        @if (!empty($s['image']))
            <div class="hb-split-media">
                <img src="{{ $s['image'] }}" alt="{{ $s['image_alt'] ?? '' }}" loading="lazy">
            </div>
        @endif
    </div>
</section>
@endif