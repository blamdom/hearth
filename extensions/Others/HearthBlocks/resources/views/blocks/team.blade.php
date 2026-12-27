@php($s = $settings)
@php($items = $settings['items'] ?? [])
@if (count($items) > 0)
<section class="hb-team">
    <style>
        .hb-team { padding: 72px 24px; background: hsl(var(--color-background-secondary, 43 23% 94%)); }
        .hb-team-inner { max-width: 1080px; margin: 0 auto; }
        .hb-team-head { text-align: center; margin-bottom: 40px; }
        .hb-team-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-team-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
        .hb-team-card { padding: 26px 22px; border-radius: 14px; background: hsl(var(--color-card, 0 0% 100%)); border: 1px solid hsl(var(--color-neutral, 36 9% 90%)); text-align: center; }
        .hb-team-photo { width: 76px; height: 76px; border-radius: 999px; overflow: hidden; margin: 0 auto; display: flex; align-items: center; justify-content: center; background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 12%, transparent); color: hsl(var(--color-primary, 224 76% 48%)); font-weight: 700; font-size: 26px; }
        .hb-team-photo img { width: 100%; height: 100%; object-fit: cover; }
        .hb-team-name { margin-top: 14px; font-size: 16px; font-weight: 600; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-team-role { margin-top: 3px; font-size: 13px; font-weight: 600; color: hsl(var(--color-primary, 224 76% 48%)); }
        .hb-team-bio { margin-top: 10px; font-size: 13px; line-height: 1.55; color: hsl(var(--color-muted, 218 4% 45%)); }
    </style>
    <div class="hb-team-inner">
        @if (!empty($s['heading']))
            <div class="hb-team-head"><h2>{{ $s['heading'] }}</h2></div>
        @endif
        <div class="hb-team-grid">
            @foreach ($items as $item)
                <div class="hb-team-card">
                    <div class="hb-team-photo">
                        @if (!empty($item['photo']))
                            <img src="{{ $item['photo'] }}" alt="{{ $item['name'] ?? '' }}" loading="lazy">
                        @else
                            {{ Str::substr($item['name'] ?? '?', 0, 1) }}
                        @endif
                    </div>
                    <div class="hb-team-name">{{ $item['name'] ?? '' }}</div>
                    @if (!empty($item['role']))
                        <div class="hb-team-role">{{ $item['role'] }}</div>
                    @endif
                    @if (!empty($item['bio']))
                        <div class="hb-team-bio">{{ $item['bio'] }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif