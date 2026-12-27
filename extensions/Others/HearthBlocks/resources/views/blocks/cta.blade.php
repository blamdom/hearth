@php($s = $settings)
<section class="hb-cta">
    <style>
        .hb-cta { padding: 76px 24px; background: hsl(var(--color-base, 220 6% 10%)); }
        .hb-cta-inner { max-width: 760px; margin: 0 auto; text-align: center; }
        .hb-cta h2 { margin: 0; font-size: clamp(28px, 3.8vw, 40px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-background, 40 23% 97%)); }
        .hb-cta-sub { margin: 14px auto 0; max-width: 560px; font-size: 16px; line-height: 1.6; color: color-mix(in srgb, hsl(var(--color-background, 40 23% 97%)) 72%, transparent); }
        .hb-cta-actions { margin-top: 28px; display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }
        .hb-btn {
            display: inline-flex; align-items: center; gap: 8px; padding: 12px 22px; border-radius: 10px;
            font-size: 15px; font-weight: 600; text-decoration: none; transition: filter .15s ease, background .15s ease;
        }
        .hb-btn-primary { background: hsl(var(--color-primary, 224 76% 48%)); color: hsl(var(--color-inverted, 0 0% 100%)); }
        .hb-btn-primary:hover { filter: brightness(1.1); }
        .hb-btn-ghost { border: 1px solid color-mix(in srgb, hsl(var(--color-background, 40 23% 97%)) 30%, transparent); color: hsl(var(--color-background, 40 23% 97%)); }
        .hb-btn-ghost:hover { background: color-mix(in srgb, hsl(var(--color-background, 40 23% 97%)) 10%, transparent); }
        .hb-cta-note { margin-top: 16px; font-size: 13.5px; color: color-mix(in srgb, hsl(var(--color-background, 40 23% 97%)) 60%, transparent); }
    </style>
    <div class="hb-cta-inner">
        <h2>{{ $s['heading'] ?? '' }}</h2>
        @if (!empty($s['subheading']))
            <p class="hb-cta-sub">{{ $s['subheading'] }}</p>
        @endif
        <div class="hb-cta-actions">
            @if (!empty($s['primary_label']))
                <a class="hb-btn hb-btn-primary" href="{{ $s['primary_url'] ?? '#' }}" wire:navigate>{{ $s['primary_label'] }}</a>
            @endif
            @if (!empty($s['secondary_label']))
                <a class="hb-btn hb-btn-ghost" href="{{ $s['secondary_url'] ?? '#' }}" wire:navigate>{{ $s['secondary_label'] }}</a>
            @endif
        </div>
        @if (!empty($s['note']))
            <p class="hb-cta-note">{{ $s['note'] }}</p>
        @endif
    </div>
</section>