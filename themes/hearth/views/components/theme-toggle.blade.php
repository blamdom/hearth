{{-- Hearth theme toggle — 2-state (light <-> dark). Icons are CSS-driven via
     body.dark (.theme-toggle .sun/.moon rules in hearth.css); the click writes
     to the layout's persisted Alpine store ($persist('theme_mode')). --}}
<button class="theme-toggle" type="button"
    x-on:click="theme = isDark ? 'light' : 'dark'"
    aria-label="Switch between light and dark theme" title="Switch theme">
    <svg class="sun" width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="4" stroke="currentColor" stroke-width="1.6"/><path d="M10 1.5v2M10 16.5v2M1.5 10h2M16.5 10h2M4 4l1.4 1.4M14.6 14.6L16 16M16 4l-1.4 1.4M5.4 14.6L4 16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    <svg class="moon" width="17" height="17" viewBox="0 0 20 20" fill="none" aria-hidden="true"><path d="M16.5 12.5A7 7 0 0 1 7.5 3.5a7 7 0 1 0 9 9z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
</button>