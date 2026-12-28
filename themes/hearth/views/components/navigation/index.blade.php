@php
    $navLinks = \App\Classes\Navigation::getLinks();
    // Hearth hex logo is the default identity; an uploaded logo (admin) wins.
    $hearthLogo = !config('settings.logo') && !config('settings.logo_dark');
@endphp

{{-- utility bar — quiet status strip (concept copy; wire real URLs in Phase 2 blocks) --}}
<div class="util">
    <div class="wrap">
        <span>
            @if(theme('status_url'))
            <a href="{{ theme('status_url') }}"><span class="dot"></span>Live server status</a>
            @else
            Hosting by {{ config('app.name') }}
            @endif
        </span>
        <div class="util-right">
            @if(theme('status_url'))
            <a href="{{ theme('status_url') }}">Node status</a>
            @endif
            @if(theme('kb_url'))
            <a href="{{ theme('kb_url') }}">Knowledge base</a>
            @endif
            @if(theme('discord_url'))
            <a href="{{ theme('discord_url') }}">Discord support</a>
            @endif
        </div>
    </div>
</div>

<nav x-data="{ drawerOpen: false }">
    <div class="wrap">
        <a class="logo" href="{{ route('home') }}" wire:navigate>
            @if($hearthLogo)
            <svg width="30" height="30" viewBox="0 0 30 30" fill="none" aria-hidden="true">
                <path d="M7.5 2h15L29 15l-6.5 13h-15L1 15 7.5 2z" style="fill:var(--logo-hex)"/>
                <text x="15" y="19.5" text-anchor="middle" font-family="'Bricolage Grotesque', Inter, sans-serif" font-weight="700" font-size="10.5" style="fill:var(--logo-bd)">BD</text>
            </svg>
            @else
            <x-logo class="h-8" />
            @endif
            @if(theme('logo_display', 'logo-and-name') != 'logo-only')
            <span>{{ config('app.name') }}</span>
            @endif
        </a>

        <div class="navlinks">
            @foreach ($navLinks as $nav)
                @if (isset($nav['children']) && count($nav['children']) > 0)
                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keyup.escape.window="open = false">
                    <button type="button" class="nav-drop-trigger" @click="open = !open" aria-haspopup="true" :aria-expanded="open">
                        {{ $nav['name'] }}
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="none" aria-hidden="true"><path d="M2 3.5L5 6.5L8 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <div class="nav-dropdown" x-show="open" x-cloak x-transition.origin.top.left>
                        @foreach ($nav['children'] as $child)
                        <a href="{{ $child['url'] ?? '#' }}" wire:navigate>{{ $child['name'] }}</a>
                        @endforeach
                    </div>
                </div>
                @else
                <a href="{{ $nav['url'] ?? '#' }}" wire:navigate>{{ $nav['name'] }}</a>
                @endif
            @endforeach
        </div>

        <div class="nav-cta">
            <livewire:components.cart />

            <div class="hidden md:flex items-center gap-1">
                <livewire:components.locale-switch />
                <x-theme-toggle />
            </div>

            @if(auth()->check())
            <div class="relative hidden lg:block" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="auth-trigger" @click="open = !open" aria-label="Account menu">
                    <img src="{{ auth()->user()->avatar }}" class="auth-avatar" alt="" />
                </button>
                <div class="nav-dropdown auth-dropdown" x-show="open" x-cloak x-transition.origin.top.left>
                    <div class="auth-id">
                        <span class="auth-name">{{ auth()->user()->name }}</span>
                        <span class="auth-email">{{ auth()->user()->email }}</span>
                    </div>
                    @foreach (\App\Classes\Navigation::getAccountDropdownLinks() as $nav)
                    <a href="{{ $nav['url'] }}" wire:navigate>{{ $nav['name'] }}</a>
                    @endforeach
                    <livewire:auth.logout />
                </div>
            </div>
            @else
            <a class="signin hidden md:inline-flex" href="{{ route('login') }}" wire:navigate>{{ __('navigation.login') }}</a>
            @if(!config('settings.registration_disabled', false))
            <a class="btn btn-primary nav-deploy" href="{{ route('register') }}" wire:navigate>Deploy a server</a>
            @else
            <a class="btn btn-primary nav-deploy" href="{{ route('login') }}" wire:navigate>Log in</a>
            @endif
            @endif

            <button type="button" class="burger" @click="drawerOpen = !drawerOpen" aria-label="Toggle menu" :aria-expanded="drawerOpen">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3 5.5h14M3 10h14M3 14.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
            </button>
        </div>
    </div>

    {{-- mobile drawer --}}
    <div class="drawer" x-show="drawerOpen" x-cloak x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="drawer-links">
            @foreach ($navLinks as $nav)
                @if (isset($nav['children']) && count($nav['children']) > 0)
                <span class="drawer-group">{{ $nav['name'] }}</span>
                @foreach ($nav['children'] as $child)
                <a class="drawer-child" href="{{ $child['url'] ?? '#' }}" wire:navigate @click="drawerOpen = false">{{ $child['name'] }}</a>
                @endforeach
                @else
                <a href="{{ $nav['url'] ?? '#' }}" wire:navigate @click="drawerOpen = false">{{ $nav['name'] }}</a>
                @endif
            @endforeach
        </div>
        <div class="drawer-actions">
            @if(auth()->check())
            <div class="auth-id">
                <span class="auth-name">{{ auth()->user()->name }}</span>
                <span class="auth-email">{{ auth()->user()->email }}</span>
            </div>
            {{-- desktop auth menu is hidden below lg; drawer carries account links --}}
            <div class="drawer-links">
                @foreach (\App\Classes\Navigation::getAccountDropdownLinks() as $nav)
                <a href="{{ $nav['url'] ?? '#' }}" wire:navigate @click="drawerOpen = false">{{ $nav['name'] }}</a>
                @endforeach
            </div>
            <livewire:auth.logout />
            @else
            <div class="flex items-center gap-2">
                <livewire:components.locale-switch />
                <x-theme-toggle />
            </div>
            <a class="btn btn-ghost" href="{{ route('login') }}" wire:navigate @click="drawerOpen = false">{{ __('navigation.login') }}</a>
            @if(!config('settings.registration_disabled', false))
            <a class="btn btn-primary" href="{{ route('register') }}" wire:navigate @click="drawerOpen = false">Deploy a server</a>
            @endif
            @endif
        </div>
    </div>
</nav>