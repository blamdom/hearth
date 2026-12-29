{{-- Hearth client-area sidebar: dark rail, same geometry the layout expects
     (fixed, w-64, h-screen) so the md:ml-64 content offset keeps working. --}}
<aside id="main-aside"
    class="mt-14 w-64 h-screen md:flex hidden flex-col justify-between fixed top-0 left-0 rtl:right-0 z-10"
    style="background:var(--band-bg);border-inline-end:1px solid var(--line);">
    <x-navigation.sidebar-links />
</aside>
