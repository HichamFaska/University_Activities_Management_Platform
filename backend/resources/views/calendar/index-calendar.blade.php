<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Calendrier</flux:heading>
            <flux:text>Consultez les activités planifiées.</flux:text>
        </div>

        <flux:switch wire:model.live="showPending" label="Afficher les activités en attente" />
    </div>

    {{-- Navigation --}}
    <flux:card>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <flux:button wire:click="previousMonth" icon="chevron-left" size="sm" variant="subtle" />
                <flux:button wire:click="nextMonth" icon="chevron-right" size="sm" variant="subtle" />
                <flux:button wire:click="today" size="sm">Aujourd'hui</flux:button>
            </div>

            <flux:heading size="lg" class="capitalize">
                {{ $month->locale('fr')->translatedFormat('F Y') }}
            </flux:heading>

            <div class="flex items-center gap-2">
                <flux:badge size="sm" color="green">Validée</flux:badge>

                @if ($showPending)
                    <flux:badge size="sm" color="amber">En attente</flux:badge>
                @endif
            </div>
        </div>
    </flux:card>

    {{-- Month grid --}}
    <flux:card class="overflow-x-auto p-0!">
        <div class="min-w-[44rem]">
            <div class="grid grid-cols-7 border-b border-zinc-200 dark:border-zinc-700">
                @foreach (['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'] as $weekday)
                    <div class="px-2 py-2 text-center text-xs font-medium text-zinc-500 dark:text-zinc-400">
                        {{ $weekday }}
                    </div>
                @endforeach
            </div>

            @foreach ($weeks as $week)
                <div class="grid grid-cols-7" wire:key="week-{{ $loop->index }}">
                    @foreach ($week as $day)
                        <div
                            wire:key="day-{{ $day['date']->toDateString() }}"
                            class="min-h-28 space-y-1 border-b border-r border-zinc-200 p-1.5 dark:border-zinc-700 {{ $day['in_month'] ? '' : 'bg-zinc-50 dark:bg-zinc-900/40' }}"
                        >
                            <button
                                type="button"
                                wire:click="selectDate('{{ $day['date']->toDateString() }}')"
                                class="flex size-7 items-center justify-center rounded-full text-sm
                                    {{ $day['is_today'] ? 'bg-black font-semibold text-white' : '' }}
                                    {{ ! $day['is_today'] && $selectedDay && $selectedDay['date']->isSameDay($day['date']) ? 'ring-2 ring-zinc-400' : '' }}
                                    {{ ! $day['in_month'] ? 'text-zinc-400' : '' }}"
                            >
                                {{ $day['date']->day }}
                            </button>

                            @foreach ($day['activities']->take(3) as $activity)
                                <a
                                    href="{{ route('activities.show', $activity) }}"
                                    wire:navigate
                                    wire:key="chip-{{ $day['date']->toDateString() }}-{{ $activity->id }}"
                                    class="block"
                                >
                                    <flux:badge
                                        size="sm"
                                        :color="$activity->status->color()"
                                        class="w-full justify-start"
                                    >
                                        <span class="truncate">
                                            {{ $activity->start_at->format('H:i') }} {{ $activity->title }}
                                        </span>
                                    </flux:badge>
                                </a>
                            @endforeach

                            @if ($day['activities']->count() > 3)
                                <button
                                    type="button"
                                    wire:click="selectDate('{{ $day['date']->toDateString() }}')"
                                    class="text-xs text-zinc-500 hover:underline dark:text-zinc-400"
                                >
                                    +{{ $day['activities']->count() - 3 }} autres
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    </flux:card>

    {{-- Selected day details --}}
    <flux:card class="space-y-4">
        @if ($selectedDay)
            <flux:heading size="lg" class="capitalize">
                {{ $selectedDay['date']->locale('fr')->translatedFormat('l j F Y') }}
            </flux:heading>

            @forelse ($selectedDay['activities'] as $activity)
                @php
                    $sameDay = $activity->end_at === null || $activity->end_at->isSameDay($activity->start_at);
                    $salles = $activity->reservations->pluck('salle.name')->filter()->unique()->implode(', ');
                @endphp

                <div class="space-y-2 border-t border-zinc-200 pt-4 first:border-0 first:pt-0 dark:border-zinc-700" wire:key="detail-{{ $activity->id }}">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <a
                            href="{{ route('activities.show', $activity) }}"
                            wire:navigate
                            class="font-medium hover:underline"
                        >
                            {{ $activity->title }}
                        </a>

                        <flux:badge
                            size="sm"
                            :color="$activity->status->color()"
                            :icon="$activity->status->icon()"
                        >
                            {{ $activity->status->label() }}
                        </flux:badge>
                    </div>

                    <flux:text>
                        @if ($sameDay)
                            {{ $activity->start_at->format('d/m/Y H:i') }}
                            @if ($activity->end_at)
                                – {{ $activity->end_at->format('H:i') }}
                            @endif
                        @else
                            Du {{ $activity->start_at->format('d/m/Y H:i') }}
                            au {{ $activity->end_at->format('d/m/Y H:i') }}
                        @endif
                    </flux:text>

                    <div class="flex flex-wrap items-center gap-2">
                        @forelse ($activity->clubs as $club)
                            <flux:badge size="sm" color="zinc" icon="building-office-2" wire:key="club-{{ $activity->id }}-{{ $club->id }}">
                                {{ $club->name }}
                            </flux:badge>
                        @empty
                            <flux:text size="sm">Aucun club associé</flux:text>
                        @endforelse

                        @if ($salles !== '')
                            <flux:badge size="sm" color="blue" icon="map-pin">{{ $salles }}</flux:badge>
                        @endif
                    </div>

                    <flux:button
                        :href="route('activities.show', $activity)"
                        size="sm"
                        variant="subtle"
                        icon="eye"
                        wire:navigate
                    >
                        Voir la fiche
                    </flux:button>
                </div>
            @empty
                <div class="py-6 text-center">
                    <flux:icon.calendar class="mx-auto mb-3 size-8 text-zinc-400" />
                    <flux:text>Aucune activité ce jour-là.</flux:text>
                </div>
            @endforelse
        @else
            <flux:text>Sélectionnez un jour pour voir le détail des activités.</flux:text>
        @endif
    </flux:card>
</div>