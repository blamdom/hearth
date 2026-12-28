@php
    // Games column = first nav group that carries children (the shop categories),
    // so the footer reflects the real catalog instead of hardcoded game names.
    $footerCats = [];
    foreach (\App\Classes\Navigation::getLinks() as $l) {
        if (isset($l['children']) && is_countable($l['children']) && count($l['children']) > 0) {
            $footerCats = $l['children'];
            break;
        }
    }
    $hearthLogo = !config('settings.logo') && !config('settings.logo_dark');
@endphp

<footer>
    <div class="wrap">
        <div class="foot-grid">
            <div class="foot-brand">
                <a class="logo" href="{{ route('home') }}" wire:navigate>
                    @if($hearthLogo)
                    <svg width="26" height="26" viewBox="0 0 30 30" fill="none" aria-hidden="true">
                        <path d="M7.5 2h15L29 15l-6.5 13h-15L1 15 7.5 2z" style="fill:var(--logo-hex)"/>
                        <text x="15" y="19.5" text-anchor="middle" font-family="'Bricolage Grotesque', Inter, sans-serif" font-weight="700" font-size="10.5" style="fill:var(--logo-bd)">BD</text>
                    </svg>
                    @else
                    <x-logo class="h-7" />
                    @endif
                    @if(theme('logo_display', 'logo-and-name') != 'logo-only')
                    {{ config('app.name') }}
                    @endif
                </a>
                <p>Dedicated game server hosting on hardware we own and operate. Built by gamers who got tired of waiting for a console to load.</p>
            </div>
            <div class="foot-col">
                <h4>Games</h4>
                @foreach(array_slice($footerCats, 0, 4) as $cat)
                <a href="{{ $cat['url'] ?? '#' }}" wire:navigate>{{ $cat['name'] }}</a>
                @endforeach
                <a href="{{ route('home') }}#games" wire:navigate>All games</a>
            </div>
            <div class="foot-col">
                <h4>Hosting</h4>
                <a href="{{ route('home') }}#why" wire:navigate>Network</a>
                <a href="{{ route('home') }}" wire:navigate>Store</a>
                @if(theme('status_url'))
                <a href="{{ theme('status_url') }}">Status page</a>
                @endif
            </div>
            <div class="foot-col">
                <h4>Company</h4>
                @if(theme('about_url'))
                <a href="{{ theme('about_url') }}">About</a>
                @endif
                <a href="/blog">Blog</a>
                <a href="{{ route('login') }}" wire:navigate>Client area</a>
            </div>
            <div class="foot-col">
                <h4>Legal</h4>
                <a href="/Terms-Of-Service">Terms</a>
                <a href="/Privacy-Policy">Privacy</a>
                <a href="/Refund-Policy">Refunds</a>
            </div>
        </div>
        <div class="foot-bottom">
            <span>{{ __('general.copyright', ['year' => date('Y'), 'app_name' => config('app.name')]) }}</span>
            <div class="pay"><span>Visa</span><span>Mastercard</span><span>PayPal</span></div>
            {{-- Paymenter is free and opensource — keep the powered-by link (theme convention) --}}
            <a class="powered" href="https://paymenter.org" target="_blank" rel="noopener">{{ __('general.powered_by') }} Paymenter</a>
        </div>
    </div>
</footer>