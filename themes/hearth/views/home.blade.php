@php
    // Catalog tiles cycle through the 8 approved pastel tile pairs (--t1..--t8).
    $tile = fn($i) => ($i % 8) + 1;
@endphp

<div class="flex flex-col w-full">

{{-- hero — approved concept copy, locked 2026-12-27 --}}
<header class="hero">
    <div class="wrap">
        <div>
            <span class="eyebrow">Game server hosting</span>
            <h1>Game servers that just work.</h1>
            <p class="hero-sub">Dedicated hardware <strong>we own and run ourselves</strong>. Plans from $4/month, live in about 90 seconds, and real humans on support around the clock.</p>
            <div class="hero-cta">
                @if(auth()->check())
                <a class="btn btn-primary" href="{{ route('dashboard') }}" wire:navigate>Deploy a server</a>
                @else
                <a class="btn btn-primary" href="{{ route('register') }}" wire:navigate>Deploy a server</a>
                @endif
                <a class="btn btn-ghost" href="#games">See plans</a>
            </div>
            <div class="guarantee">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M8 1.5l5.5 2.2v4.1c0 3.3-2.3 6.1-5.5 6.9-3.2-.8-5.5-3.6-5.5-6.9V3.7L8 1.5z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/><path d="M5.6 8.1l1.7 1.7 3.3-3.4" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                7-day money-back guarantee. No retention scripts.
            </div>
        </div>

        {{-- flat product panel: decorative hero visual (concept-approved), not live data --}}
        <div class="panel" role="img" aria-label="Preview of the Blamdom control panel showing three game servers">
            <div class="panel-head">
                <span class="t">Your servers</span>
                <span class="r">eu-central</span>
            </div>
            <div class="srv">
                <div class="srv-ico" style="background:var(--t1-bg)">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><rect x="4" y="4" width="6.4" height="6.4" rx="1" style="fill:var(--t1-fg)"/><rect x="11.6" y="4" width="6.4" height="6.4" rx="1" style="fill:var(--t1-fg)" opacity=".55"/><rect x="4" y="11.6" width="6.4" height="6.4" rx="1" style="fill:var(--t1-fg)" opacity=".55"/><rect x="11.6" y="11.6" width="6.4" height="6.4" rx="1" style="fill:var(--t1-fg)"/></svg>
                </div>
                <div>
                    <div class="srv-name">Minecraft — Survival</div>
                    <div class="srv-meta">Squad plan · 24 GB RAM · 47 players</div>
                </div>
                <span class="status st-on"><i></i>Online</span>
            </div>
            <div class="srv">
                <div class="srv-ico" style="background:var(--t2-bg)">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><path d="M11 3l5 8H6l5-8z" style="fill:var(--t2-fg)"/><path d="M11 8l6.5 10.5h-13L11 8z" style="fill:var(--t2-fg)" opacity=".6"/><rect x="10" y="18" width="2" height="2.5" style="fill:var(--t2-fg)"/></svg>
                </div>
                <div>
                    <div class="srv-name">Valheim — Dedicated</div>
                    <div class="srv-meta">Starter plan · 8 GB RAM · 10 players</div>
                </div>
                <span class="status st-on"><i></i>Online</span>
            </div>
            <div class="srv">
                <div class="srv-ico" style="background:var(--t3-bg)">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" style="stroke:var(--t3-fg)" stroke-width="2"/><circle cx="11" cy="11" r="2.2" style="fill:var(--t3-fg)"/><path d="M11 2v2.4M11 17.6V20M2 11h2.4M17.6 11H20" style="stroke:var(--t3-fg)" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <div>
                    <div class="srv-name">Rust — Vanilla+</div>
                    <div class="srv-meta">Legion plan · 64 GB RAM</div>
                </div>
                <span class="status st-dep"><i></i>Deploying</span>
            </div>
            <div class="panel-foot">
                <span>Last backup <b>2h ago</b></span>
                <span>Setup time <b>92 seconds</b></span>
            </div>
        </div>
    </div>
</header>

{{-- stats band --}}
<div class="stats">
    <div class="wrap">
        <div class="stat"><div class="n">99.9<em>%</em></div><div class="l">uptime SLA, measured monthly</div></div>
        <div class="stat"><div class="n">~90<em>s</em></div><div class="l">average setup, game to live</div></div>
        <div class="stat"><div class="n">24/7</div><div class="l">real-human support, no chatbots</div></div>
        <div class="stat"><div class="n">7<em>-day</em></div><div class="l">money-back guarantee</div></div>
    </div>
</div>

{{-- game catalog — REAL categories from Paymenter (tile fallback when no image) --}}
<section class="games" id="games">
    <div class="wrap">
        <div class="sec-head center">
            <span class="eyebrow">The catalog</span>
            <h2>Pick your game.</h2>
            <p>Every title runs on dedicated hardware with one-click mod support and pre-installed panels. No key art collages — just the games, the price, and a deploy button.</p>
        </div>
        <div class="game-grid">
            @forelse ($categories as $i => $category)
            <div class="game">
                @if ($category->image)
                <div class="game-ico" style="background:var(--t{{ $tile($i) }}-bg)">
                    <img src="{{ Storage::url($category->image) }}" alt="{{ $category->name }}" loading="lazy">
                </div>
                @else
                <div class="game-ico" style="background:var(--t{{ $tile($i) }}-bg)">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="4" y="4" width="7" height="7" rx="1" style="fill:var(--t{{ $tile($i) }}-fg)"/><rect x="13" y="4" width="7" height="7" rx="1" style="fill:var(--t{{ $tile($i) }}-fg)" opacity=".55"/><rect x="4" y="13" width="7" height="7" rx="1" style="fill:var(--t{{ $tile($i) }}-fg)" opacity=".55"/><rect x="13" y="13" width="7" height="7" rx="1" style="fill:var(--t{{ $tile($i) }}-fg)"/></svg>
                </div>
                @endif
                <h3>{{ $category->name }}</h3>
                @if(theme('show_category_description', true) && $category->description)
                <div class="genre">{{ Str::limit(strip_tags($category->description), 64) }}</div>
                @endif
                <div class="game-foot">
                    <a class="view" href="{{ route('category.show', ['category' => $category->slug]) }}" wire:navigate>View plans
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </a>
                </div>
            </div>
            @empty
            <p class="games-note">The catalog is being stocked — check back shortly.</p>
            @endforelse
        </div>
        @if(theme('contact_url'))
        <p class="games-note">Don't see your game? <a href="{{ theme('contact_url') }}">Tell us</a> — popular titles get added every month.</p>
        @else
        <p class="games-note">Don't see your game? Popular titles get added every month.</p>
        @endif
    </div>
</section>

{{-- steps --}}
<section class="steps">
    <div class="wrap">
        <div class="step">
            <div class="num">1</div>
            <h3>Pick your game</h3>
            <p>Choose a title and a region. We handle the install, the config, and the updates.</p>
        </div>
        <div class="step">
            <div class="num">2</div>
            <h3>Pick your plan</h3>
            <p>Real specs at real prices. Upgrade or downgrade anytime — your data stays.</p>
        </div>
        <div class="step">
            <div class="num">3</div>
            <h3>You're live</h3>
            <p>Average setup is 90 seconds. Go invite everyone; we'll be here if anything breaks.</p>
        </div>
    </div>
</section>

{{-- pricing: intentionally omitted in v1 — the home view has no verified plan/price
     data, and invented prices are non-negotiable-out. Phase 2 (blocks) wires real
     packages/plans here with the approved plan-grid design (Starter/Squad/Legion). --}}

{{-- why: owned hardware --}}
<section class="why" id="why">
    <div class="wrap">
        <div>
            <span class="eyebrow">Why Blamdom</span>
            <h2>We own the hardware. That's the whole trick.</h2>
            <p class="lead">Most hosts resell capacity three layers up and disappear when it breaks. We buy the Ryzen CPUs, rack the NVMe storage, and answer the phone when your players log on at 2 AM.</p>
            <div class="note">No reseller panels. No mystery "shared vCPU" throttling. If something breaks in the middle of a raid, there's someone awake who owns the fix.</div>
        </div>
        <div class="facts">
            <div class="fact">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><rect x="3" y="4" width="16" height="5.5" rx="1.5" stroke="currentColor" stroke-width="1.6"/><rect x="3" y="12.5" width="16" height="5.5" rx="1.5" stroke="currentColor" stroke-width="1.6"/><circle cx="6.5" cy="6.75" r="1.1" style="fill:var(--icon-accent)"/><circle cx="6.5" cy="15.25" r="1.1" style="fill:var(--icon-accent)"/></svg>
                <div><h3>Owned, racked, maintained by us</h3><p>Every server runs on hardware we purchased and operate. Nothing resold, nothing virtualized into oblivion.</p></div>
            </div>
            <div class="fact">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><rect x="4" y="6" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M7 9.5h5M7 12.5h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><circle cx="15.5" cy="9.5" r="1" style="fill:var(--icon-accent)"/></svg>
                <div><h3>Ryzen CPUs, DDR5, NVMe storage</h3><p>Current-generation hardware, specified per plan and published — not a mystery box.</p></div>
            </div>
            <div class="fact">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><path d="M11 2.5l7 3v5.2c0 4.4-3 8.2-7 9.3-4-1.1-7-4.9-7-9.3V5.5l7-3z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8.2 11l2 2 3.8-4" style="stroke:var(--icon-accent)" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                <div><h3>DDoS filtering on every packet</h3><p>Always-on mitigation before traffic ever reaches your server. You'll never know it happened.</p></div>
            </div>
            <div class="fact">
                <svg width="22" height="22" viewBox="0 0 22 22" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="8" stroke="currentColor" stroke-width="1.6"/><path d="M11 6.5V11l3.2 3.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                <div><h3>Daily encrypted backups</h3><p>Automatic every day, one-click restore. Your world doesn't disappear because someone typo'd a command.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- support --}}
<section class="support" id="support" style="background:var(--tint);border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
    <div class="wrap">
        <div>
            <span class="eyebrow">Support</span>
            <h2>Real humans, around the clock.</h2>
            <p>Not a ticket void. Not a chatbot loop. When your server dies mid-raid, there's a person on the other end who can actually fix it — day or night, weekends included.</p>
        </div>
        <div class="sup-links">
            @if(theme('discord_url'))
            <a class="sup-link" href="{{ theme('discord_url') }}">
                <div class="ico"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M4 5h12a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H8l-4 3v-3H4a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/></svg></div>
                <div><h3>Discord community</h3><p>Where most fixes happen, fast</p></div>
                <span class="go"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </a>
            @endif
            @if(theme('kb_url'))
            <a class="sup-link" href="{{ theme('kb_url') }}">
                <div class="ico"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M3.5 4.5h13v11h-13z" stroke="currentColor" stroke-width="1.5"/><path d="M3.5 7.5h13M7 4.5v3" stroke="currentColor" stroke-width="1.5"/></svg></div>
                <div><h3>Knowledge base</h3><p>Guides for every game we host</p></div>
                <span class="go"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </a>
            @endif
            @if(theme('status_url'))
            <a class="sup-link" href="{{ theme('status_url') }}">
                <div class="ico"><svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="7" stroke="currentColor" stroke-width="1.5"/><path d="M3.5 10h13M10 3.2c-2 2-3 4.3-3 6.8s1 4.8 3 6.8c2-2 3-4.3 3-6.8s-1-4.8-3-6.8z" stroke="currentColor" stroke-width="1.5"/></svg></div>
                <div><h3>System status</h3><p>Live uptime, incidents, maintenance</p></div>
                <span class="go"><svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true"><path d="M6 3.5L10.5 8 6 12.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            </a>
            @endif
        </div>
    </div>
</section>

{{-- closing CTA --}}
<section class="cta">
    <div class="wrap">
        <h2>Spin up your server tonight.</h2>
        <p>Pick a game, pick a plan, and be online before your friends finish downloading the launcher.</p>
        <div class="cta-btns">
            @if(auth()->check())
            <a class="btn btn-primary" href="{{ route('dashboard') }}" wire:navigate>Deploy a server</a>
            @else
            <a class="btn btn-primary" href="{{ route('register') }}" wire:navigate>Deploy a server</a>
            @endif
            @if(theme('contact_url'))
            <a class="btn btn-outline-light" href="{{ theme('contact_url') }}">Talk to support</a>
            @endif
        </div>
        {{-- honest status row: no fabricated uptime numbers (BlockType::data()
             rule applies to theme copy too); only a live link when configured --}}
        @if(theme('status_url'))
        <div class="statusline"><i></i><a href="{{ theme('status_url') }}" style="color:inherit">Live server status</a></div>
        @endif
    </div>
</section>

{!! hook('pages.home') !!}

</div>