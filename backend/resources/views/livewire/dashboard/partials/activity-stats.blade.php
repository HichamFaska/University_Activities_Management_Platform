<div class="space-y-6">
    {{-- Stat cards --}}
    <div class="grid gap-4 sm:grid-cols-3">
        <flux:card class="space-y-1">
            <flux:text>Utilisateurs</flux:text>
            <flux:heading size="xl">{{ number_format($totalUsers, 0, ',', ' ') }}</flux:heading>
        </flux:card>

        <flux:card class="space-y-1">
            <flux:text>Clubs</flux:text>
            <flux:heading size="xl">{{ number_format($totalClubs, 0, ',', ' ') }}</flux:heading>
        </flux:card>

        <flux:card class="space-y-1">
            <flux:text>Activités organisées en {{ now()->year }}</flux:text>
            <flux:heading size="xl">{{ number_format($activitiesThisYear, 0, ',', ' ') }}</flux:heading>
        </flux:card>
    </div>

    <div class="grid gap-4 lg:grid-cols-2">
        {{-- Top events --}}
        <flux:card class="space-y-4">
            <flux:heading size="lg">Top événements {{ now()->year }}</flux:heading>

            @forelse ($topEvents as $activity)
                <div class="flex items-center justify-between gap-3" wire:key="top-{{ $activity->id }}">
                    <div class="flex min-w-0 items-center gap-3">
                        <flux:badge size="sm" color="zinc">{{ $loop->iteration }}</flux:badge>
                        <div class="min-w-0">
                            <div class="truncate font-medium">{{ $activity->title }}</div>
                            <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                {{ $activity->clubs->pluck('name')->implode(', ') ?: '—' }}
                            </div>
                        </div>
                    </div>

                    <flux:badge size="sm" color="green" icon="users">
                        {{ $activity->registered_users_count }}
                    </flux:badge>
                </div>
            @empty
                <flux:text>Aucun événement pour le moment.</flux:text>
            @endforelse
        </flux:card>

        {{-- Top clubs --}}
        <flux:card class="space-y-4">
            <flux:heading size="lg">Top 3 des clubs {{ now()->year }}</flux:heading>

            @forelse ($topClubs as $club)
                <div class="flex items-center justify-between gap-3" wire:key="club-{{ $club->id }}">
                    <div class="flex min-w-0 items-center gap-3">
                        <flux:badge size="sm" color="zinc">{{ $loop->iteration }}</flux:badge>
                        <a
                            href="{{ route('clubs.show', $club) }}"
                            wire:navigate
                            class="truncate font-medium hover:underline"
                        >
                            {{ $club->name }}
                        </a>
                    </div>

                    <div class="flex items-center gap-1.5">
                        <flux:badge size="sm" icon="calendar-days">
                            {{ $club->activities_count }} {{ \Illuminate\Support\Str::plural('activité', $club->activities_count) }}
                        </flux:badge>

                        <flux:badge size="sm" icon="users">
                            {{ $club->active_members_count }} {{ \Illuminate\Support\Str::plural('adhésion', $club->active_members_count) }}
                        </flux:badge>
                    </div>
                </div>
            @empty
                <flux:text>Aucune activité cette année.</flux:text>
            @endforelse
        </flux:card>

        {{-- Upcoming --}}
        <flux:card class="space-y-4 lg:col-span-2">
            <flux:heading size="lg">Bientôt</flux:heading>

            @forelse ($upcomingEvents as $activity)
                <div class="flex items-center justify-between gap-3" wire:key="next-{{ $activity->id }}">
                    <div class="min-w-0">
                        <a
                            href="{{ route('activities.show', $activity) }}"
                            wire:navigate
                            class="block truncate font-medium hover:underline"
                        >
                            {{ $activity->title }}
                        </a>
                        <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                            {{ $activity->start_at->format('d/m/Y H:i') }}
                            · {{ $activity->clubs->pluck('name')->implode(', ') ?: '—' }}
                        </div>
                    </div>

                    <flux:badge size="sm" icon="users">{{ $activity->registered_users_count }}</flux:badge>
                </div>
            @empty
                <flux:text>Aucune activité à venir.</flux:text>
            @endforelse
        </flux:card>
    </div>
</div>
