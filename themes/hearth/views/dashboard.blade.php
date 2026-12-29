<div class="wrap" style="padding-top:56px;padding-bottom:56px">
    <x-navigation.breadcrumb />
    <p class="text-sm font-medium mt-2 mb-8" style="color:var(--ink-2)">
        {{ __('dashboard.dashboard_description') }}
    </p>

    @php
        $hbStats = [
            ['label' => __('dashboard.active_services'), 'count' => Auth::user()->services()->where('status', 'active')->count(), 'icon' => 'ri-archive-stack-fill', 'tile' => 1, 'href' => route('services')],
        ];
        if (!config('settings.tickets_disabled', false)) {
            $hbStats[] = ['label' => __('dashboard.open_tickets'), 'count' => Auth::user()->tickets()->where('status', '!=', 'closed')->count(), 'icon' => 'ri-customer-service-fill', 'tile' => 2, 'href' => route('tickets'), 'add' => route('tickets.create')];
        }
        $hbStats[] = ['label' => __('dashboard.unpaid_invoices'), 'count' => Auth::user()->invoices()->where('status', 'pending')->count(), 'icon' => 'ri-receipt-fill', 'tile' => 5, 'href' => route('invoices')];
    @endphp

    <div class="grid gap-4 mb-10" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr))">
        @foreach ($hbStats as $st)
        <a href="{{ $st['href'] }}" wire:navigate
            class="flex items-center gap-4 p-5 rounded-[16px] border transition-transform hover:-translate-y-0.5"
            style="background:var(--card);border-color:var(--line)">
            <span class="flex items-center justify-center shrink-0 rounded-[12px]"
                style="width:44px;height:44px;background:var(--t{{ $st['tile'] }}-bg);color:var(--t{{ $st['tile'] }}-fg)">
                <x-dynamic-component :component="$st['icon']" class="size-5" />
            </span>
            <span class="flex flex-col min-w-0">
                <span class="display text-[26px] font-bold leading-none" style="color:var(--ink)">{{ $st['count'] }}</span>
                <span class="text-xs font-semibold uppercase tracking-wide mt-1" style="color:var(--ink-3)">{{ $st['label'] }}</span>
            </span>
        </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
        <div class="flex flex-col gap-8">
            {{-- Active Services --}}
            <section class="p-5 rounded-[16px] border" style="background:var(--card);border-color:var(--line)">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="display text-lg font-bold" style="color:var(--ink)">{{ __('dashboard.active_services') }}</h2>
                    <a href="{{ route('services') }}" wire:navigate
                        class="text-sm font-semibold transition-opacity hover:opacity-70" style="color:var(--accent)">
                        {{ __('dashboard.view_all') }} →
                    </a>
                </div>
                <div class="space-y-4">
                    <livewire:services.widget status="active" />
                </div>
            </section>

            {{-- Open Tickets --}}
            @if(!config('settings.tickets_disabled', false))
            <section class="p-5 rounded-[16px] border" style="background:var(--card);border-color:var(--line)">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-2">
                        <h2 class="display text-lg font-bold" style="color:var(--ink)">{{ __('dashboard.open_tickets') }}</h2>
                        <a href="{{ route('tickets.create') }}" wire:navigate title="New ticket"
                            class="flex items-center justify-center rounded-[8px] transition-opacity hover:opacity-75"
                            style="width:26px;height:26px;background:var(--t2-bg);color:var(--t2-fg)">
                            <x-ri-add-fill class="size-4" />
                        </a>
                    </div>
                    <a href="{{ route('tickets') }}" wire:navigate
                        class="text-sm font-semibold transition-opacity hover:opacity-70" style="color:var(--accent)">
                        {{ __('dashboard.view_all') }} →
                    </a>
                </div>
                <div class="space-y-4">
                    <livewire:tickets.widget />
                </div>
            </section>
            @endif
        </div>

        <div class="flex flex-col gap-8">
            {{-- Unpaid Invoices --}}
            <section class="p-5 rounded-[16px] border" style="background:var(--card);border-color:var(--line)">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="display text-lg font-bold" style="color:var(--ink)">{{ __('dashboard.unpaid_invoices') }}</h2>
                    <a href="{{ route('invoices') }}" wire:navigate
                        class="text-sm font-semibold transition-opacity hover:opacity-70" style="color:var(--accent)">
                        {{ __('dashboard.view_all') }} →
                    </a>
                </div>
                <div class="space-y-4">
                    <livewire:invoices.widget :limit="3" />
                </div>
            </section>
            {!! hook('pages.dashboard') !!}
        </div>
    </div>
</div>
