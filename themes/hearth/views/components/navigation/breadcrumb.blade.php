@php
    $currentRoute = request()->livewireUrl();

    $navigation = [
        \App\Classes\Navigation::getLinks(),
        \App\Classes\Navigation::getAccountDropdownLinks(),
        \App\Classes\Navigation::getDashboardLinks(),
    ];

    // The view can render more than once per process (e.g. Livewire tests).
    if (!function_exists('findBreadcrumb')) {
        function findBreadcrumb($items, $currentRoute) {
            foreach ($items as $item) {
                if (isset($item['url']) && $item['url'] === $currentRoute) {
                    return [$item];
                }

                if (!empty($item['children'])) {
                    $childTrail = findBreadcrumb($item['children'], $currentRoute);
                    if (!empty($childTrail)) {
                        return array_merge([$item], $childTrail);
                    }
                }
            }

            return [];
        }
    }

    $breadcrumbs = [];
    foreach ($navigation as $group) {
        $breadcrumbs = findBreadcrumb($group, $currentRoute);
        if (!empty($breadcrumbs)) {
            break;
        }
    }
@endphp

<div class="flex flex-row items-center pb-4">
    @if (!empty($breadcrumbs))
        @foreach ($breadcrumbs as $index => $breadcrumb)
            @if ($index > 0)
                <x-ri-arrow-right-s-line class="size-4 mx-2" style="color:var(--ink-3)" />
            @endif

            @if (count($breadcrumbs) === 1)
                <span class="display text-[28px] font-bold" style="color:var(--ink)">
                    {{ $breadcrumb['name'] ?? '' }}
                </span>
            @elseif ($index === count($breadcrumbs) - 1)
                <span class="text-base font-semibold" style="color:var(--ink-2)">
                    {{ $breadcrumb['name'] ?? '' }}
                </span>
            @else
                <a href="{{ isset($breadcrumb['route']) ? route($breadcrumb['route'], $breadcrumb['params'] ?? []) : '#' }}"
                   class="text-lg font-bold transition-colors hover:opacity-70" style="color:var(--ink)">
                    {{ $breadcrumb['name'] ?? '' }}
                </a>
            @endif
        @endforeach
    @else
        <span class="display text-lg font-bold" style="color:var(--ink)">{{ __('navigation.home') }}</span>
    @endif
</div>
