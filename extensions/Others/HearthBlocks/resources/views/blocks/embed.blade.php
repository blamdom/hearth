@php($s = $settings)
@php($body = $s['embed_html'] ?? $s['html'] ?? '') {{-- legacy 'html' key pre-v1.1.1 --}}
@if ($body !== '')
<section class="hb-embed">
    <style>
        .hb-embed { padding: 40px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
        .hb-embed-inner { max-width: 900px; margin: 0 auto; }
        .hb-embed-inner iframe { width: 100%; border: 0; border-radius: 12px; }
    </style>
    <div class="hb-embed-inner">
        {{-- Admin-only snippet, rendered as-is (see Blocks\Embed::fields() warning). --}}
        {!! $body !!}
    </div>
</section>
@endif