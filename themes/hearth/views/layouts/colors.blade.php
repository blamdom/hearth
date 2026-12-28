@php
    // Normalize admin color values ("hsl(H, S%, L%)" or "H S% L%") to bare "H S% L%"
    // — same pipeline as themes/default, so the admin color picker format just works.
    $norm = fn($v) => str_replace(',', '', preg_replace('/^hsl\((.+)\)$/', '$1', (string)$v));
    $t = fn($key, $default) => $norm(theme($key, $default));
@endphp
<style>
    :root {
        color-scheme:light;

        /* Branding Colors (Light) — Hearth tokens; these same keys drive the
           inherited Tailwind views via @theme inline in css/app.css */
        --color-primary: {{ $t('primary', 'hsl(224, 76%, 48%)') }};
        --color-secondary: {{ $t('secondary', 'hsl(237, 33%, 60%)') }};

        /* Neutral Colors - Borders, Accents... (Light) */
        --color-neutral: {{ $t('neutral', 'hsl(36, 9%, 90%)') }};

        /* Text Colors (Light) */
        --color-base: {{ $t('base', 'hsl(220, 6%, 10%)') }};
        --color-muted: {{ $t('muted', 'hsl(218, 4%, 45%)') }};
        --color-inverted: {{ $t('inverted', 'hsl(100, 100%, 100%)') }};

        /* State Colors */
        --color-success: 142 71% 45%;
        --color-error: 0 75% 60%;
        --color-warning: 25 95% 53%;
        --color-inactive: 0 0% 63%;
        --color-info: 210 100% 60%;

        /* Background Colors (Light) */
        --color-background: {{ $t('background', 'hsl(40, 23%, 97%)') }};
        --color-background-secondary: {{ $t('background-secondary', 'hsl(43, 23%, 94%)') }};
        /* bare triplet for block views' hsl(var(--color-card, …)) cards */
        --color-card: {{ $t('card', 'hsl(0, 0%, 100%)') }};

        /* Hearth design tokens (full colors) — consumed by css/hearth.css */
        --bg: hsl({{ $t('background', 'hsl(40, 23%, 97%)') }});
        --tint: hsl({{ $t('background-secondary', 'hsl(43, 23%, 94%)') }});
        --card: hsl({{ $t('card', 'hsl(0, 0%, 100%)') }});
        --ink: hsl({{ $t('base', 'hsl(220, 6%, 10%)') }});
        --ink-2: hsl({{ $t('muted', 'hsl(218, 4%, 45%)') }});
        --ink-3: #6E7176; /* ≥4.5:1 on white/paper/tint (was #9A9DA3 at ~2.5:1) */
        --line: hsl({{ $t('neutral', 'hsl(36, 9%, 90%)') }});
        --line-2: #DAD7D2;
        --accent: hsl({{ $t('primary', 'hsl(224, 76%, 48%)') }});
        --accent-deep: hsl({{ $t('accent-deep', 'hsl(226, 71%, 40%)') }});
        --accent-text: #1E40AF;
        --accent-soft: #E3EAFB;
        --ok: #2F9E44; --ok-soft: #E7F4EA; --ok-text: #257A34;
        --warn: #D97706; --warn-soft: #FBF0DC; --warn-text: #9A5B04;
        --icon: #17181A; --icon-accent: #1D4ED8;
        --logo-hex: #17181A; --logo-bd: #FAF9F7;
        --ghost: #DAD7D2; --plan-pop: #FFFFFF; --nav-bg: rgba(250,249,247,.92);
        --band-bg: #17181A; --footer-bg: #17181A;

        /* Catalog tiles (8, cycling) */
        --t1-bg:#E4F3E4; --t1-fg:#3E8E41;
        --t2-bg:#E3EEF7; --t2-fg:#3D6E9E;
        --t3-bg:#F7E9DF; --t3-fg:#B55A2B;
        --t4-bg:#EAF2E0; --t4-fg:#5C7A3D; --t4-eye:#EAF2E0;
        --t5-bg:#EFE7DA; --t5-fg:#A8842C;
        --t6-bg:#ECE9E4; --t6-fg:#57534E;
        --t7-bg:#F6E3E1; --t7-fg:#A33B32;
        --t8-bg:#EDE4F5; --t8-fg:#7A4FA3;

        --r-sm:8px; --r-md:12px; --r-lg:16px; --r-pill:999px;
    }

    .dark {
        color-scheme:dark;

        /* Branding Colors (Dark) */
        --color-primary: {{ $t('dark-primary', 'hsl(224, 76%, 48%)') }};
        --color-secondary: {{ $t('dark-secondary', 'hsl(229, 100%, 64%)') }};

        /* Neutral Colors (Dark) */
        --color-neutral: {{ $t('dark-neutral', 'hsl(34, 8%, 18%)') }};

        /* Text Colors (Dark) */
        --color-base: {{ $t('dark-base', 'hsl(40, 19%, 94%)') }};
        --color-muted: {{ $t('dark-muted', 'hsl(38, 7%, 69%)') }};
        --color-inverted: {{ $t('dark-inverted', 'hsl(220, 14%, 60%)') }};

        /* Background Colors (Dark) */
        --color-background: {{ $t('dark-background', 'hsl(30, 6%, 7%)') }};
        --color-background-secondary: {{ $t('dark-background-secondary', 'hsl(30, 8%, 9%)') }};
        --color-card: {{ $t('dark-card', 'hsl(30, 6%, 13%)') }};

        /* Hearth design tokens (Dark) */
        --bg: hsl({{ $t('dark-background', 'hsl(30, 6%, 7%)') }});
        --tint: hsl({{ $t('dark-background-secondary', 'hsl(30, 8%, 9%)') }});
        --card: hsl({{ $t('dark-card', 'hsl(30, 6%, 13%)') }});
        --ink: hsl({{ $t('dark-base', 'hsl(40, 19%, 94%)') }});
        --ink-2: hsl({{ $t('dark-muted', 'hsl(38, 7%, 69%)') }});
        --ink-3: #8D8981;
        --line: hsl({{ $t('dark-neutral', 'hsl(34, 8%, 18%)') }});
        --line-2: #403C37;
        --accent: hsl({{ $t('dark-primary', 'hsl(224, 76%, 48%)') }});
        --accent-deep: hsl({{ $t('dark-accent-deep', 'hsl(226, 71%, 40%)') }});
        --accent-text: #7BA4F7;
        --accent-soft: rgba(29,78,216,.16);
        --ok: #6FC97E; --ok-soft: rgba(111,201,126,.14); --ok-text: #82D492;
        --warn: #E0A458; --warn-soft: rgba(224,164,88,.13); --warn-text: #E8B36A;
        --icon: #C9C5BD; --icon-accent: #5C8DEF;
        --logo-hex: #F2F0EC; --logo-bd: #131211;
        --ghost: #767066; --plan-pop: #2A2724; --nav-bg: rgba(19,18,17,.9);
        --band-bg: #1A1816; --footer-bg: #0E0D0C;

        /* Catalog tiles (Dark) */
        --t1-bg:rgba(126,217,140,.13); --t1-fg:#7ED98C;
        --t2-bg:rgba(127,179,224,.13); --t2-fg:#7FB3E0;
        --t3-bg:rgba(224,138,84,.13); --t3-fg:#E08A54;
        --t4-bg:rgba(157,190,119,.13); --t4-fg:#9DBE77; --t4-eye:#131211;
        --t5-bg:rgba(217,179,106,.13); --t5-fg:#D9B36A;
        --t6-bg:rgba(169,162,154,.13); --t6-fg:#A9A29A;
        --t7-bg:rgba(224,133,120,.13); --t7-fg:#E08578;
        --t8-bg:rgba(180,147,217,.13); --t8-fg:#B493D9;
    }
</style>