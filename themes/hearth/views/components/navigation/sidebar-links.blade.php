@php
    // Defensive icon sanitization: core Navigation appends -fill/-line at
    // runtime, so data that already carries a suffix would double it and
    // reference a nonexistent icon (500). Strip duplicated suffixes here so
    // bad nav data can never take the client area down.
    $hbIcon = function ($nav) {
        $icon = $nav['icon'] ?? null;
        if ($icon) {
            while (preg_match('/-(line|fill)-(line|fill)$/', $icon)) {
                $icon = preg_replace('/-(line|fill)$/', '', $icon);
            }
        }

        return $icon;
    };
@endphp

<div class="lg:px-4 lg:py-6 flex flex-col gap-2">
    <div class="flex flex-col gap-2 md:hidden">
        @foreach (\App\Classes\Navigation::getLinks() as $nav)
        @if (!empty($nav['children']))
        <div x-data="{ activeAccordion: {{ $nav['active'] ? 'true' : 'false' }} }"
            class="relative w-full mx-auto overflow-hidden text-sm font-normal">
            <div class="cursor-pointer">
                <button @click="activeAccordion = !activeAccordion"
                    class="flex items-center justify-between w-full p-3 text-sm font-semibold whitespace-nowrap rounded-[10px] transition-colors hover:bg-white/5"
                    style="color:var(--plan-pop, #fff)">
                    <div class="flex flex-row gap-2 items-center">
                        @php($hbIc = $hbIcon($nav))
        @if($hbIc)
                            <x-dynamic-component :component="$hbIc"
                                class="size-5 {{ $nav['active'] ? '' : 'opacity-60' }}"
                                style="color:{{ $nav['active'] ? 'var(--accent-text, #7BA4F7)' : 'inherit' }}" />
                        @endif
                        <span>{{ $nav['name'] }}</span>
                    </div>
                    <x-ri-arrow-down-s-line x-bind:class="{ 'rotate-180': activeAccordion }"
                        class="size-4 ease-out duration-300 opacity-60" />
                </button>
                <div x-show="activeAccordion" x-collapse x-cloak>
                    <div class="p-4 pt-0 opacity-70">
                        @foreach ($nav['children'] as $child)
                        <div class="flex items-center space-x-2">
                            <x-navigation.link :href="$child['url']"
                                :spa="$child['spa'] ?? true"
                                class="{{ $child['active'] ? 'font-bold' : '' }}"
                                style="color:var(--plan-pop, #fff)">
                                {{ $child['name'] }}
                            </x-navigation.link>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="flex items-center rounded-[10px] {{ $nav['active'] ? 'bg-white/10' : 'hover:bg-white/5' }} transition-colors">
            <x-navigation.link :href="$nav['url']"
                :spa="$nav['spa'] ?? true" class="w-full"
                style="color:{{ $nav['active'] ? 'var(--accent-text, #7BA4F7)' : 'var(--plan-pop, #fff)' }}">
                @php($hbIc = $hbIcon($nav))
        @if($hbIc)
                    <x-dynamic-component :component="$hbIc" class="size-5" />
                @endif
                {{ $nav['name'] }}
            </x-navigation.link>
        </div>
        @endif
        @isset($nav['separator'])
        <div class="h-px w-full" style="background:rgba(255,255,255,.08)"></div>
        @endisset
        @endforeach
    </div>

    <div class="flex flex-col gap-2">
        @foreach (\App\Classes\Navigation::getDashboardLinks() as $nav)
        @if (!empty($nav['children']))
        <div x-data="{ activeAccordion: {{ $nav['active'] ? 'true' : 'false' }} }"
            class="relative w-full mx-auto overflow-hidden text-sm font-normal">
            <div class="cursor-pointer">
                <button @click="activeAccordion = !activeAccordion"
                    class="flex items-center justify-between w-full p-3 text-sm font-semibold whitespace-nowrap rounded-[10px] transition-colors hover:bg-white/5"
                    style="color:var(--plan-pop, #fff)">
                    <div class="flex flex-row gap-2 items-center">
                        @php($hbIc = $hbIcon($nav))
        @if($hbIc)
                            <x-dynamic-component :component="$hbIc"
                                class="size-5 {{ $nav['active'] ? '' : 'opacity-60' }}"
                                style="color:{{ $nav['active'] ? 'var(--accent-text, #7BA4F7)' : 'inherit' }}" />
                        @endif
                        <span>{{ $nav['name'] }}</span>
                    </div>
                    <x-ri-arrow-down-s-line x-bind:class="{ 'rotate-180': activeAccordion }"
                        class="size-4 ease-out duration-300 opacity-60" />
                </button>
                <div x-show="activeAccordion" x-collapse x-cloak>
                    <div class="p-4 pt-0 opacity-70">
                        @foreach ($nav['children'] as $child)
                            @if ($child['condition'] ?? true)
                            <div class="flex items-center space-x-2">
                                <x-navigation.link :href="$child['url']"
                                    :spa="$child['spa'] ?? true"
                                    class="{{ $child['active'] ? 'font-bold' : '' }}"
                                    style="color:var(--plan-pop, #fff)">
                                    {{ $child['name'] }}
                                </x-navigation.link>
                            </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="flex items-center rounded-[10px] {{ $nav['active'] ? 'bg-white/10' : 'hover:bg-white/5' }} transition-colors">
            <x-navigation.link :href="$nav['url']"
                :spa="$nav['spa'] ?? true"
                class="w-full"
                style="color:{{ $nav['active'] ? 'var(--accent-text, #7BA4F7)' : 'var(--plan-pop, #fff)' }}">
                @php($hbIc = $hbIcon($nav))
        @if($hbIc)
                    <x-dynamic-component :component="$hbIc" class="size-5" />
                @endif
                {{ $nav['name'] }}
            </x-navigation.link>
        </div>
        @endif
        @isset($nav['separator'])
        <div class="h-px w-full" style="background:rgba(255,255,255,.08)"></div>
        @endisset
        @endforeach
        <div class="flex flex-row items-center mt-4 justify-between md:hidden">
            <livewire:components.locale-switch />

            <x-theme-toggle />

        </div>
    </div>
</div>
