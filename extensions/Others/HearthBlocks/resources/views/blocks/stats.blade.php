@php($items = $settings['items'] ?? [])
@if (count($items) > 0)
<section class="hb-stats">
    <style>
        .hb-stats { padding: 34px 24px; background: hsl(var(--color-background-secondary, 43 23% 94%)); border-top: 1px solid hsl(var(--color-neutral, 36 9% 90%)); border-bottom: 1px solid hsl(var(--color-neutral, 36 9% 90%)); }
        .hb-stats-inner { max-width: 1040px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 22px; }
        .hb-stat { text-align: center; }
        .hb-stat-value { font-size: 30px; font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-primary, 224 76% 48%)); }
        .hb-stat-label { margin-top: 4px; font-size: 13.5px; color: hsl(var(--color-muted, 218 4% 45%)); }
    </style>
    <div class="hb-stats-inner">
        @foreach ($items as $item)
            <div class="hb-stat">
                <div class="hb-stat-value">{{ $item['value'] ?? '' }}</div>
                <div class="hb-stat-label">{{ $item['label'] ?? '' }}</div>
            </div>
        @endforeach
    </div>
</section>
@endif