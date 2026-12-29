<?php

return [

    'name' => 'Hearth',
    'author' => 'Blamdom',
    'url' => 'https://blamdom.com',
    'version' => '1.0.14',
    'paymenter' => '>=1.6',

    /*
     * Admin theme editor — same structure as themes/default (list of setting
     * arrays). Color defaults are the approved Hearth design tokens (light +
     * dark), locked 2026-12-27. Every field renders live in Admin -> Settings;
     * layouts/colors turns them into CSS variables.
     */
    'settings' => [

        // Behavior ---------------------------------------------------------
        [
            'name' => 'direct_checkout',
            'label' => 'Direct Checkout',
            'type' => 'checkbox',
            'default' => false,
            'database_type' => 'boolean',
            'description' => "Don't show the product overview page, go directly to the checkout page",
        ],
        [
            'name' => 'small_images',
            'label' => 'Small Images',
            'type' => 'checkbox',
            'default' => false,
            'database_type' => 'boolean',
            'description' => 'Show small images in the product overview page',
        ],
        [
            'name' => 'show_category_description',
            'label' => 'Show Category Description',
            'type' => 'checkbox',
            'default' => true,
            'database_type' => 'boolean',
            'description' => 'Show the category description on the homepage catalog',
        ],
        [
            'name' => 'logo_display',
            'label' => 'Logo display',
            'type' => 'select',
            'options' => [
                'logo-only' => 'Logo only',
                'logo-and-name' => 'Logo and Name',
            ],
            'default' => 'logo-and-name',
        ],
        // home_page_text intentionally absent: this home is a curated marketing
        // layout and does not render the setting — an editable-but-ignored
        // control is worse than none (v1.0.6 QC).
        // Site links — footer, top bar, support cards. Empty value = link hidden.
        [
            'name' => 'discord_url',
            'label' => 'Discord Invite URL',
            'type' => 'textarea',
            'default' => '',
            'description' => 'Powers the top-bar "Discord support" link and the "Discord community" support card. Empty hides both.',
        ],
        [
            'name' => 'status_url',
            'label' => 'Status Page URL',
            'type' => 'textarea',
            'default' => '',
            'description' => 'Powers "Node status" (top bar), "System status" (support card) and "Status page" (footer). Empty hides them.',
        ],
        [
            'name' => 'kb_url',
            'label' => 'Knowledge Base URL',
            'type' => 'textarea',
            'default' => '',
            'description' => 'Powers the "Knowledge base" links (top bar and support card). Empty hides them.',
        ],
        [
            'name' => 'contact_url',
            'label' => 'Contact / Support URL',
            'type' => 'textarea',
            'default' => '',
            'description' => 'Powers "Talk to support" (home CTA) and "Tell us" (game catalog). Empty hides them.',
        ],
        [
            'name' => 'about_url',
            'label' => 'About Page URL',
            'type' => 'textarea',
            'default' => '',
            'description' => 'Footer "About" link. Empty hides it.',
        ],
        [
            'name' => 'custom_css',
            'label' => 'Custom CSS',
            'type' => 'textarea',
            'default' => '',
            'description' => 'Injected on every page after the theme stylesheet — the escape hatch for one-off overrides.',
        ],

        // Brand colors (Light) — Hearth defaults ---------------------------
        [
            'name' => 'primary',
            'label' => 'Primary — Accent (Light)',
            'type' => 'color',
            'default' => 'hsl(224, 76%, 48%)',
            'description' => 'Hearth deep royal blue (#1D4ED8) — buttons, highlights, featured tier.',
        ],
        [
            'name' => 'accent-deep',
            'label' => 'Accent Deep (Light)',
            'type' => 'color',
            'default' => 'hsl(226, 71%, 40%)',
            'description' => 'Hover states and small accent text (#1E40AF).',
        ],
        [
            'name' => 'secondary',
            'label' => 'Secondary (Light)',
            'type' => 'color',
            'default' => 'hsl(237, 33%, 60%)',
        ],
        [
            'name' => 'neutral',
            'label' => 'Borders (Light)',
            'type' => 'color',
            'default' => 'hsl(36, 9%, 90%)',
            'description' => 'Hearth line (#E7E5E2).',
        ],
        [
            'name' => 'base',
            'label' => 'Text (Light)',
            'type' => 'color',
            'default' => 'hsl(220, 6%, 10%)',
            'description' => 'Hearth ink (#17181A).',
        ],
        [
            'name' => 'muted',
            'label' => 'Muted Text (Light)',
            'type' => 'color',
            'default' => 'hsl(218, 4%, 45%)',
        ],
        [
            'name' => 'inverted',
            'label' => 'Inverted Text (Light)',
            'type' => 'color',
            'default' => 'hsl(100, 100%, 100%)',
        ],
        [
            'name' => 'background',
            'label' => 'Background (Light)',
            'type' => 'color',
            'default' => 'hsl(40, 23%, 97%)',
            'description' => 'Hearth warm off-white (#FAF9F7).',
        ],
        [
            'name' => 'background-secondary',
            'label' => 'Background Secondary (Light)',
            'type' => 'color',
            'default' => 'hsl(43, 23%, 94%)',
            'description' => 'Banded sections and util bar (#F3F1EC).',
        ],
        [
            'name' => 'card',
            'label' => 'Card (Light)',
            'type' => 'color',
            'default' => 'hsl(0, 0%, 100%)',
            'description' => 'Cards, panels, stats band (#FFFFFF).',
        ],

        // Brand colors (Dark) — Hearth defaults ----------------------------
        [
            'name' => 'dark-primary',
            'label' => 'Primary — Accent (Dark)',
            'type' => 'color',
            'default' => 'hsl(224, 76%, 48%)',
        ],
        [
            'name' => 'dark-accent-deep',
            'label' => 'Accent Deep (Dark)',
            'type' => 'color',
            'default' => 'hsl(226, 71%, 40%)',
        ],
        [
            'name' => 'dark-secondary',
            'label' => 'Secondary (Dark)',
            'type' => 'color',
            'default' => 'hsl(229, 100%, 64%)',
        ],
        [
            'name' => 'dark-neutral',
            'label' => 'Borders (Dark)',
            'type' => 'color',
            'default' => 'hsl(34, 8%, 18%)',
            'description' => 'Hearth dark line (#322F2B).',
        ],
        [
            'name' => 'dark-base',
            'label' => 'Text (Dark)',
            'type' => 'color',
            'default' => 'hsl(40, 19%, 94%)',
        ],
        [
            'name' => 'dark-muted',
            'label' => 'Muted Text (Dark)',
            'type' => 'color',
            'default' => 'hsl(38, 7%, 69%)',
        ],
        [
            'name' => 'dark-inverted',
            'label' => 'Inverted Text (Dark)',
            'type' => 'color',
            'default' => 'hsl(220, 14%, 60%)',
        ],
        [
            'name' => 'dark-background',
            'label' => 'Background (Dark)',
            'type' => 'color',
            'default' => 'hsl(30, 6%, 7%)',
            'description' => 'Hearth warm near-black (#131211).',
        ],
        [
            'name' => 'dark-background-secondary',
            'label' => 'Background Secondary (Dark)',
            'type' => 'color',
            'default' => 'hsl(30, 8%, 9%)',
        ],
        [
            'name' => 'dark-card',
            'label' => 'Card (Dark)',
            'type' => 'color',
            'default' => 'hsl(30, 6%, 13%)',
            'description' => 'Hearth dark card (#22201E).',
        ],

    ],

];