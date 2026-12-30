
<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Réservations</flux:heading>
            <flux:text>
                Consultez et gérez les demandes de réservation des salles.
            </flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="calendar-days">
                {{ $reservations->total() }}
                {{ \Illuminate\Support\Str::plural('réservation', $reservations->total()) }}
            </flux:badge>

            @can('create', \App\Models\Reservation::class)
                <flux:button
                    :href="route('reservations.create')"
                    variant="primary"
                    icon="plus"
                    wire:navigate
                >
                    Créer une réservation
                </flux:button>
            @endcan
        </div>
    </div>

    {{-- Filters --}}
    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <flux:icon.funnel class="size-4 text-zinc-400" />
                <flux:heading size="sm">Filtres</flux:heading>
            </div>

            <flux:button
                size="sm"
                variant="ghost"
                icon="arrow-path"
                wire:click="resetFilters"
            >
                Réinitialiser
            </flux:button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <flux:field>
                <flux:label>Statut</flux:label>
                <flux:select wire:model.live="status">
                    <flux:select.option value="">
                        Tous les statuts
                    </flux:select.option>

                    @foreach ($statuses as $reservationStatus)
                        <flux:select.option value="{{ $reservationStatus->value }}">
                            {{ $reservationStatus->label() }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Salle</flux:label>
                <flux:select wire:model.live="salleId">
                    <flux:select.option value="">
                        Toutes les salles
                    </flux:select.option>

                    @foreach ($salles as $salle)
                        <flux:select.option value="{{ $salle->id }}">
                            {{ $salle->name }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>
        </div>
    </flux:card>

    {{-- Reservations table --}}
    <flux:card>
        <flux:table
            :paginate="$reservations"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Réservation</flux:table.column>
                <flux:table.column>Salle</flux:table.column>
                <flux:table.column>Demandeur</flux:table.column>
                <flux:table.column>Période</flux:table.column>
                <flux:table.column align="center">Statut</flux:table.column>
                <flux:table.column align="center">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($reservations as $reservation)
                    <flux:table.row :key="$reservation->id">
                        <flux:table.cell variant="strong">
                            <div class="min-w-0">
                                {{ $reservation->title }}

                                @if ($reservation->description)
                                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $reservation->description }}
                                    </div>
                                @endif
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $reservation->salle->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $reservation->user->name }}
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="text-sm">
                                <div>
                                    {{ $reservation->start_time->format('d/m/Y H:i') }}
                                </div>
                                <div class="text-xs text-zinc-500 dark:text-zinc-400">
                                    au {{ $reservation->end_time->format('d/m/Y H:i') }}
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge
                                size="sm"
                                :color="$reservation->status->color()"
                                :icon="$reservation->status->icon()"
                            >
                                {{ $reservation->status->label() }}
                            </flux:badge>
                        </flux:table.cell>

                        {{-- Actions --}}
                        <flux:table.cell>
                            @if ($reservation->status === \App\Enums\ReservationStatus::PENDING)
                                <div class="flex flex-wrap items-center justify-center gap-2">

                                    @can('approve', $reservation)
                                        <flux:button
                                            size="sm"
                                            variant="primary"
                                            color="green"
                                            icon="check"
                                            wire:click="approve({{ $reservation->id }})"
                                            wire:confirm="Voulez-vous vraiment approuver cette réservation ?"
                                            wire:loading.attr="disabled"
                                        >
                                            Approuver
                                        </flux:button>
                                    @endcan

                                    @can('reject', $reservation)
                                        <flux:button
                                            size="sm"
                                            variant="danger"
                                            icon="x-mark"
                                            wire:click="reject({{ $reservation->id }})"
                                            wire:confirm="Voulez-vous vraiment refuser cette réservation ?"
                                            wire:loading.attr="disabled"
                                        >
                                            Refuser
                                        </flux:button>
                                    @endcan

                                </div>
                            @else
                                <div class="text-center text-xs text-zinc-400">
                                    Aucune action
                                </div>
                            @endif
                        </flux:table.cell>
                    </flux:table.row>

                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">
                            <div class="py-10 text-center">
                                <flux:icon.calendar-days class="mx-auto mb-3 size-8 text-zinc-400" />

                                <flux:heading size="lg">
                                    Aucune réservation
                                </flux:heading>

                                <flux:text class="mt-1">
                                    @if ($status !== '' || $salleId !== '')
                                        Aucune réservation ne correspond à vos critères.
                                    @else
                                        Aucune réservation n'a encore été enregistrée.
                                    @endif
                                </flux:text>

                                @if ($status !== '' || $salleId !== '')
                                    <flux:button
                                        wire:click="resetFilters"
                                        variant="subtle"
                                        size="sm"
                                        class="mt-4"
                                    >
                                        Réinitialiser les filtres
                                    </flux:button>
                                @endif
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>


