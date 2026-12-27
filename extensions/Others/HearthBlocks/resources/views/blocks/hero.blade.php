@php($s = $settings)
<section class="hb-hero">
    <style>
        .hb-hero { padding: 76px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-hero-inner { max-width: 880px; margin: 0 auto; text-align: center; }
        .hb-hero-eyebrow {
            display: inline-block; padding: 5px 14px; border-radius: 999px;
            background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 10%, transparent);
            color: hsl(var(--color-primary, 224 76% 48%));
            font-size: 12.5px; font-weight: 600; letter-spacing: .05em; text-transform: uppercase;
        }
        .hb-hero h1 {
            margin: 18px 0 0; font-size: clamp(34px, 5vw, 54px); line-height: 1.08;
            font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%));
        }
        .hb-hero-sub { margin: 18px auto 0; max-width: 640px; font-size: 17px; line-height: 1.65; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-hero-actions { margin-top: 30px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .hb-btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 10px;
            font-size: 15px; font-weight: 600; text-decoration: none; transition: filter .15s ease, background .15s ease;
        }
        .hb-btn-primary { background: hsl(var(--color-primary, 224 76% 48%)); color: hsl(var(--color-inverted, 0 0% 100%)); }
        .hb-btn-primary:hover { filter: brightness(1.08); }
        .hb-btn-ghost { border: 1px solid hsl(var(--color-neutral, 36 9% 90%)); color: hsl(var(--color-base, 220 6% 10%)); background: transparent; }
        .hb-btn-ghost:hover { background: color-mix(in srgb, hsl(var(--color-base, 220 6% 10%)) 5%, transparent); }
        .hb-hero-note { margin-top: 16px; font-size: 13.5px; color: hsl(var(--color-muted, 218 4% 45%)); }
    </style>
    <div class="hb-hero-inner">
        @if (!empty($s['eyebrow']))
            <span class="hb-hero-eyebrow">{{ $s['eyebrow'] }}</span>
        @endif
        <h1>{{ $s['heading'] ?? '' }}</h1>
        @if (!empty($s['subheading']))
            <p class="hb-hero-sub">{{ $s['subheading'] }}</p>
        @endif
        <div class="hb-hero-actions">
            @if (!empty($s['primary_label']))
                <a class="hb-btn hb-btn-primary" href="{{ $s['primary_url'] ?? '#' }}" wire:navigate>{{ $s['primary_label'] }}</a>
            @endif
            @if (!empty($s['secondary_label']))
                <a class="hb-btn hb-btn-ghost" href="{{ $s['secondary_url'] ?? '#' }}" wire:navigate>{{ $s['secondary_label'] }}</a>
            @endif
        </div>
        @if (!empty($s['note']))
            <p class="hb-hero-note">{{ $s['note'] }}</p>
        @endif
    </div>
</section>