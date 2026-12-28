@php($s = $settings)
@php($body = $s['html_code'] ?? $s['html'] ?? '') {{-- legacy 'html' key pre-v1.1.1 --}}
@if ($body !== '')
    @php($container = in_array($s['container'] ?? '', ['content', 'wide', 'full'], true) ? $s['container'] : 'wide')
    <section class="hb-html hb-html-{{ $container }}">
        <style>
            .hb-html { padding: 40px 24px; background: hsl(var(--color-background, 40 23% 97%)); }
            .hb-html-inner { margin: 0 auto; }
            .hb-html-content .hb-html-inner { max-width: 760px; }
            .hb-html-wide .hb-html-inner { max-width: 1040px; }
            .hb-html-full .hb-html-inner { max-width: none; }
            /* Sensible prose defaults inside raw HTML, token-driven. */
            .hb-html-inner img { max-width: 100%; height: auto; border-radius: 12px; }
            .hb-html-inner h1, .hb-html-inner h2, .hb-html-inner h3 { color: hsl(var(--color-base, 220 6% 10%)); letter-spacing: -.01em; }
            .hb-html-inner a { color: hsl(var(--color-primary, 224 76% 48%)); }
            .hb-html-inner table { max-width: 100%; }
        </style>
        <div class="hb-html-inner">
            {{-- Admin-only raw HTML, rendered as-is (see Blocks\Html::fields() warning). --}}
            {!! $body !!}
        </div>
    </section>
@endif
