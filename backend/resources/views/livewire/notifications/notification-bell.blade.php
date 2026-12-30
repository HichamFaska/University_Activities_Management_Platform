<div class="relative">
    <flux:dropdown position="bottom" align="end">
        <flux:button
            variant="subtle"
            square
            icon="bell"
            aria-label="Notifications{{ $unreadCount > 0 ? ' ('.$unreadCount.' non lues)' : '' }}"
        />

        @if ($unreadCount > 0)
            <span class="pointer-events-none absolute -top-1 -start-1 flex min-w-4 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] leading-4 font-semibold text-white ring-2 ring-white dark:ring-zinc-900">
                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
            </span>
        @endif

        <flux:menu class="w-96 overflow-hidden !p-0">
            <div class="flex items-center gap-3 border-b border-zinc-200 bg-zinc-50/80 px-4 py-3 dark:border-zinc-700 dark:bg-zinc-800/60">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-600 dark:bg-blue-500/10 dark:text-blue-400">
                    <flux:icon.bell class="size-4" />
                </span>

                <div class="min-w-0 flex-1">
                    <p class="text-sm font-semibold text-zinc-900 dark:text-white">
                        Notifications
                    </p>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400">
                        @if ($unreadCount > 0)
                            {{ $unreadCount }} non lue{{ $unreadCount > 1 ? 's' : '' }}
                        @else
                            Vous êtes à jour
                        @endif
                    </p>
                </div>

                @if ($unreadCount > 0)
                    <flux:button
                        size="xs"
                        variant="ghost"
                        icon="check"
                        wire:click="markAllAsRead"
                    >
                        Tout lire
                    </flux:button>
                @endif
            </div>

            <div class="max-h-96 overflow-y-auto py-1">
                @forelse ($notifications as $notification)
                    @php
                        $isUnread = is_null($notification->read_at);
                    @endphp

                    <button
                        type="button"
                        wire:key="notification-{{ $notification->id }}"
                        wire:click="openNotification('{{ $notification->id }}')"
                        @class([
                            'group flex w-full items-start gap-3 px-4 py-3 text-left transition-colors',
                            'bg-blue-50/60 hover:bg-blue-50 dark:bg-blue-500/5 dark:hover:bg-blue-500/10' => $isUnread,
                            'hover:bg-zinc-50 dark:hover:bg-zinc-800/60' => ! $isUnread,
                        ])
                    >
                        <span @class([
                            'mt-0.5 flex size-8 shrink-0 items-center justify-center rounded-full',
                            'bg-blue-100 text-blue-600 dark:bg-blue-500/15 dark:text-blue-400' => $isUnread,
                            'bg-zinc-100 text-zinc-500 dark:bg-zinc-700 dark:text-zinc-400' => ! $isUnread,
                        ])>
                            <flux:icon.bell class="size-4" />
                        </span>

                        <div class="min-w-0 flex-1 space-y-0.5">
                            <div class="flex items-start justify-between gap-2">
                                <p @class([
                                    'text-sm',
                                    'font-semibold text-zinc-900 dark:text-white' => $isUnread,
                                    'font-medium text-zinc-700 dark:text-zinc-300' => ! $isUnread,
                                ])>
                                    {{ $notification->data['message'] ?? 'Nouvelle notification' }}
                                </p>

                                @if ($isUnread)
                                    <span class="mt-1.5 size-2 shrink-0 rounded-full bg-blue-600"></span>
                                @endif
                            </div>

                            <p class="pt-0.5 text-[11px] text-zinc-400">
                                {{ $notification->created_at?->diffForHumans() }}
                            </p>
                        </div>
                    </button>
                @empty
                    <div class="flex flex-col items-center gap-2 px-4 py-8 text-center">
                        <span class="flex size-10 items-center justify-center rounded-full bg-zinc-100 text-zinc-400 dark:bg-zinc-700 dark:text-zinc-500">
                            <flux:icon.bell-slash class="size-5" />
                        </span>
                        <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Aucune notification
                        </p>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400">
                            Vous serez averti dès qu'il se passera quelque chose.
                        </p>
                    </div>
                @endforelse
            </div>
        </flux:menu>
    </flux:dropdown>
</div>
