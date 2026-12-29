<div>
    <x-dropdown width="w-84" :showArrow="false">
        <x-slot:trigger>
            <div class="relative w-10 h-10 flex items-center justify-center rounded-[10px] hover:bg-white/5 cursor-pointer transition" x-data="{ hasNew: false }" x-on:new-notification.window="hasNew = true"
                @click="hasNew = false" style="color:var(--ink)">
                <x-ri-notification-3-fill class="size-4" ::class="{'animate-wiggle': hasNew}"/>
                @if($this->notifications->where('read_at', null)->count() > 0)
                <span
                    class="absolute top-0 right-0 w-4 h-4 inline-flex items-center justify-center text-xs font-bold leading-none text-white bg-red-600 rounded-full">
                    {{ $this->notifications->where('read_at', null)->count() }}
                </span>
                @endif
            </div>
        </x-slot:trigger>
        <x-slot:content>
            <div class="w-full max-h-96 overflow-y-auto">
                @if ($this->notifications->isEmpty())
                <div class="p-4 text-center text-sm" style="color:var(--ink-2)">
                    {{ __('account.notifications.no_new_notifications') }}
                </div>
                @else
                @foreach ($this->notifications as $notification)
                <div wire:click="goToNotification({{ $notification->id }})"
                    class="block px-4 py-3 hover:bg-white/5 cursor-pointer rounded-[8px] transition-colors @if (!$loop->last) border-b @endif"
                    style="border-color:var(--line)">
                    <div class="flex items-start gap-3">
                        <x-ri-notification-3-fill
                            class="size-5 mt-1 flex-shrink-0 {{ $notification->read_at ? '' : '' }}"
                            style="color:{{ $notification->read_at ? 'var(--ink-3)' : 'var(--accent)' }}" />
                        <div class="flex flex-col">
                            <span class="font-medium text-sm" style="color:var(--ink)">{{ $notification->title }}</span>
                            <span class="text-sm" style="color:var(--ink-2)">{{ $notification->body }}</span>
                            <div class="flex flex-row justify-between mt-1 text-xs" style="color:var(--ink-3)">
                                <p>
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>

                                <button wire:click.stop="markAsRead({{ $notification->id }})" class="cursor-pointer font-semibold transition-opacity hover:opacity-70"
                                    type="button" style="color:var(--accent)">
                                    {{ __('account.notifications.mark_as_read') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </x-slot:content>
    </x-dropdown>
</div>
