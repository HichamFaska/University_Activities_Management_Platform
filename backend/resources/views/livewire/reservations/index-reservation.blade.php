<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Réservations
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Réservations approuvées</flux:heading>
            <flux:text>Consultez les réservations de salles approuvées.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="calendar-days">
                {{ $reservations->total() }} {{ \Illuminate\Support\Str::plural('réservation', $reservations->total()) }}
            </flux:badge>
        </div>
    </div>

    {{-- Filters --}}
    <flux:card>
        <flux:field class="w-full">
            <flux:label>Recherche</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Salle, activité, demandeur ou motif"
                icon="magnifying-glass"
                autocomplete="off"
                clearable
            />
        </flux:field>
    </flux:card>

    {{-- Reservations list --}}
    <div class="space-y-3">
        @forelse ($reservations as $reservation)
            <flux:card
                wire:key="reservation-{{ $reservation->id }}"
                class="group overflow-hidden p-0 transition-colors hover:border-zinc-300 dark:hover:border-zinc-600"
            >
                <div class="flex items-start gap-4 p-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                        <flux:icon.calendar class="size-5" />
                    </span>

                    <div class="min-w-0 flex-1 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <flux:heading size="lg" class="truncate">
                                    <flux:link
                                        :href="route('activities.show', $reservation->activity)"
                                        wire:navigate
                                        class="underline! underline-offset-4!"
                                    >
                                        {{ $reservation->salle->name }}
                                    </flux:link>
                                </flux:heading>

                                <flux:text class="truncate text-xs">
                                    {{ $reservation->activity->title }}
                                </flux:text>
                            </div>

                            <flux:badge
                                size="sm"
                                :color="$reservation->status->color()"
                                :icon="$reservation->status->icon()"
                            >
                                {{ $reservation->status->label() }}
                            </flux:badge>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <flux:badge size="sm" color="zinc" icon="calendar-days">
                                {{ $reservation->start_at->format('d/m/Y à H:i') }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="clock">
                                Jusqu’au {{ $reservation->end_at->format('d/m/Y à H:i') }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="user">
                                {{ $reservation->requester->name }}
                            </flux:badge>

                            @if ($reservation->motif)
                                <flux:badge size="sm" color="zinc">
                                    {{ $reservation->motif }}
                                </flux:badge>
                            @endif
                        </div>
                    </div>
                </div>
            </flux:card>
        @empty
            <flux:card>
                <div class="py-10 text-center">
                    <flux:icon.check-circle class="mx-auto mb-3 size-8 text-zinc-400" />

                    <flux:heading size="lg">Aucune réservation approuvée</flux:heading>

                    <flux:text class="mt-1">
                        @if ($search !== '')
                            Aucune réservation approuvée ne correspond à votre recherche.
                        @else
                            Il n’y a aucune réservation approuvée pour le moment.
                        @endif
                    </flux:text>
                </div>
            </flux:card>
        @endforelse
    </div>

    @if ($reservations->hasPages())
        <flux:pagination
            :paginator="$reservations"
            class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_button_[data-flux-icon]]:size-4 [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        />
    @endif
</div>
