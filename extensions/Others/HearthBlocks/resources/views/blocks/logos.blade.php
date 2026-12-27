@php($s = $settings)
@php($items = $settings['items'] ?? [])
@if (count($items) > 0)
<section class="hb-logos">
    <style>
        .hb-logos { padding: 48px 24px; background: hsl(var(--color-background, 40 23% 97%)); border-top: 1px solid hsl(var(--color-neutral, 36 9% 90%)); border-bottom: 1px solid hsl(var(--color-neutral, 36 9% 90%)); }
        .hb-logos-inner { max-width: 1040px; margin: 0 auto; text-align: center; }
        .hb-logos-head { margin-bottom: 24px; }
        .hb-logos-head h2 { margin: 0; font-size: 15px; font-weight: 600; letter-spacing: .04em; text-transform: uppercase; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-logos-strip { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 34px; }
        .hb-logos-item { display: inline-flex; align-items: center; opacity: .72; transition: opacity .15s ease; }
        .hb-logos-item:hover { opacity: 1; }
        .hb-logos-item img { height: 34px; width: auto; display: block; }
        .hb-logos-name { font-size: 15px; font-weight: 600; color: hsl(var(--color-base, 220 6% 10%)); }
    </style>
    <div class="hb-logos-inner">
        @if (!empty($s['heading']))
            <div class="hb-logos-head"><h2>{{ $s['heading'] }}</h2></div>
        @endif
        <div class="hb-logos-strip">
            @foreach ($items as $item)
                @php($tag = empty($item['url']) ? 'span' : 'a')
                <{{ $tag }} class="hb-logos-item" @if (!empty($item['url'])) href="{{ $item['url'] }}" target="_blank" rel="noopener" @endif>
                    @if (!empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['name'] ?? '' }}" loading="lazy">
                    @else
                        <span class="hb-logos-name">{{ $item['name'] ?? '' }}</span>
                    @endif
                </{{ $tag }}>
            @endforeach
        </div>
    </div>
</section>
@endif