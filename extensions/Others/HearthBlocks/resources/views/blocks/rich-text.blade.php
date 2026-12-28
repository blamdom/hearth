@php($s = $settings)
@php($body = $s['rich_html'] ?? $s['html'] ?? '') {{-- legacy 'html' key pre-v1.1.1 --}}
@if ($body !== '')
<section class="hb-richtext">
    <style>
        .hb-richtext { padding: 56px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-richtext-inner { max-width: 760px; margin: 0 auto; font-size: 15.5px; line-height: 1.7; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-richtext-inner h1, .hb-richtext-inner h2, .hb-richtext-inner h3 { letter-spacing: -.01em; color: hsl(var(--color-base, 220 6% 10%)); }
        .hb-richtext-inner p { margin: 0 0 14px; }
        .hb-richtext-inner a { color: hsl(var(--color-primary, 224 76% 48%)); text-decoration: underline; }
        .hb-richtext-inner ul, .hb-richtext-inner ol { margin: 0 0 14px; padding-left: 22px; }
        .hb-richtext-inner li { margin-bottom: 6px; }
        .hb-richtext-inner blockquote {
            margin: 0 0 14px; padding: 10px 18px; border-left: 3px solid hsl(var(--color-primary, 224 76% 48%));
            background: color-mix(in srgb, hsl(var(--color-primary, 224 76% 48%)) 6%, transparent); border-radius: 0 10px 10px 0;
            color: hsl(var(--color-muted, 218 4% 45%));
        }
        .hb-richtext-inner img { max-width: 100%; border-radius: 12px; }
    </style>
    <div class="hb-richtext-inner">
        {!! $body !!}
    </div>
</section>
@endif