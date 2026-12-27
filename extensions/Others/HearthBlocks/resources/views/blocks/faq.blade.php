@php($s = $settings)
@php($items = $settings['items'] ?? [])
@if (count($items) > 0)
<section class="hb-faq">
    <style>
        .hb-faq { padding: 72px 24px; background: hsl(var(--color-background-secondary, 43 23% 94%)); }
        .hb-faq-inner { max-width: 760px; margin: 0 auto; }
        .hb-faq-head { text-align: center; margin-bottom: 32px; }
        .hb-faq-head h2 { margin: 0; font-size: clamp(26px, 3.4vw, 36px); font-weight: 700; letter-spacing: -.02em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-faq-item {
            background: hsl(var(--color-card, 0 0% 100%)); border: 1px solid hsl(var(--color-neutral, 36 9% 90%));
            border-radius: 12px; margin-bottom: 10px; overflow: hidden;
        }
        .hb-faq-item summary {
            cursor: pointer; list-style: none; padding: 16px 20px; font-size: 15px; font-weight: 600;
            color: hsl(var(--color-base, 220 6% 10%)); display: flex; justify-content: space-between; align-items: center; gap: 12px;
        }
        .hb-faq-item summary::-webkit-details-marker { display: none; }
        .hb-faq-item summary::after { content: '+'; font-size: 20px; font-weight: 400; color: hsl(var(--color-muted, 218 4% 45%)); }
        .hb-faq-item[open] summary::after { content: '−'; }
        .hb-faq-answer { padding: 0 20px 18px; font-size: 14.5px; line-height: 1.65; color: hsl(var(--color-muted, 218 4% 45%)); }
    </style>
    <div class="hb-faq-inner">
        @if (!empty($s['heading']))
            <div class="hb-faq-head"><h2>{{ $s['heading'] }}</h2></div>
        @endif
        @foreach ($items as $item)
            <details class="hb-faq-item">
                <summary>{{ $item['q'] ?? '' }}</summary>
                <div class="hb-faq-answer">{{ $item['a'] ?? '' }}</div>
            </details>
        @endforeach
    </div>
</section>
@endif