@if(session()->has('impersonating'))
    <div class="fixed bottom-0 right-0 z-50 flex gap-2 justify-center items-center shadow-lg p-4 w-full border-t"
        style="background:var(--band-bg);border-color:var(--line);color:var(--plan-pop, #fff)">
        <p class="text-sm">
            {{ __('common.impersonating') }}:
            <strong>{{  auth()->user()->name }}</strong>
        </p>
        <a href="/admin/users/{{  auth()->user()->id }}/edit">
            <x-button.primary>
                {{ __('common.leave') }}
            </x-button.primary>
        </a>
    </div>
@endif
