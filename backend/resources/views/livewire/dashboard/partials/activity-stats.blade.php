<div class="space-y-6">
    {{-- Stat cards --}}
    <div class="grid gap-4 sm:grid-cols-2">
        <flux:card class="space-y-1">
            <flux:text>Utilisateurs</flux:text>
            <flux:heading size="xl">{{ number_format($totalUsers, 0, ',', ' ') }}</flux:heading>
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
                        <div class="truncate font-medium">{{ $club->name }}</div>
                    </div>

                    <flux:badge size="sm" icon="calendar-days">
                        {{ $club->activities_count }} {{ \Illuminate\Support\Str::plural('activité', $club->activities_count) }}
                    </flux:badge>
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
                        <div class="truncate font-medium">{{ $activity->title }}</div>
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

    {{-- Search --}}
    <flux:card>
        <flux:field class="w-full">
            <flux:label>Rechercher une activité</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Titre ou description"
                icon="magnifying-glass"
                autocomplete="off"
                clearable
            />
        </flux:field>
    </flux:card>

    {{-- Activities table --}}
    <flux:card>
        <flux:table
            :paginate="$activities"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Activité</flux:table.column>
                <flux:table.column>Début</flux:table.column>
                <flux:table.column>Fin</flux:table.column>
                <flux:table.column>Clubs</flux:table.column>
                <flux:table.column>Salle</flux:table.column>
                <flux:table.column align="center">Participants</flux:table.column>
                <flux:table.column align="center">Statut</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($activities as $activity)
                    @php
                        $salles = $activity->reservations->pluck('salle.name')->filter()->unique()->implode(', ');
                    @endphp

                    <flux:table.row :key="$activity->id">
                        <flux:table.cell variant="strong">{{ $activity->title }}</flux:table.cell>

                        <flux:table.cell>{{ $activity->start_at->format('d/m/Y H:i') }}</flux:table.cell>

                        <flux:table.cell>{{ $activity->end_at?->format('d/m/Y H:i') ?: '—' }}</flux:table.cell>

                        <flux:table.cell>
                            <div class="flex flex-wrap gap-1">
                                @forelse ($activity->clubs as $club)
                                    <flux:badge size="sm" color="zinc">{{ $club->name }}</flux:badge>
                                @empty
                                    —
                                @endforelse
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>{{ $salles ?: '—' }}</flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $activity->registered_users_count }}@if ($activity->capacity) / {{ $activity->capacity }}@endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge
                                size="sm"
                                :color="$activity->status->color()"
                                :icon="$activity->status->icon()"
                            >
                                {{ $activity->status->label() }}
                            </flux:badge>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="7">
                            <div class="py-10 text-center">
                                <flux:icon.calendar-days class="mx-auto mb-3 size-8 text-zinc-400" />
                                <flux:heading size="lg">Aucune activité</flux:heading>
                                <flux:text class="mt-1">Aucune activité ne correspond à votre recherche.</flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>