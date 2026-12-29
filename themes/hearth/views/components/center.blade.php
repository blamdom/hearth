{{-- Hearth auth-page wrapper: centered dark-band card (Bricolage-ready). --}}
<div class="flex min-h-[100vh]">
    <div class="justify-center flex flex-1 min-h-full flex-col mx-4">
        <div class="mx-auto container">
            <div
                class="mx-auto flex flex-col gap-2 mt-4 shadow-lg px-6 sm:px-14 pb-10 rounded-[16px] xl:max-w-[700px] w-full"
                style="background:var(--band-bg);color:var(--plan-pop, #fff)">
                    {{ $slot }}
            </div>
        </div>
    </div>
</div>
