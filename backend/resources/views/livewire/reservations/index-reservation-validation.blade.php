<div class="mx-auto max-w-5xl space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Validations des réservations
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Validations des réservations</flux:heading>
            <flux:text>Réservations en attente de votre décision.</flux:text>
        </div>

        <flux:badge size="sm" color="amber" icon="clock">
            {{ $reservations->total() }} {{ \Illuminate\Support\Str::plural('réservation', $reservations->total()) }}
        </flux:badge>
    </div>

    @if ($reservations->isEmpty())
        <flux:card>
            <div class="py-12 text-center">
                <flux:icon.check-badge class="mx-auto mb-3 size-10 text-zinc-400" />
                <flux:heading size="lg">Aucune validation en attente</flux:heading>
                <flux:text class="mt-1">Les réservations à valider apparaîtront ici.</flux:text>
            </div>
        </flux:card>
    @else
        <div class="space-y-4">
            @foreach ($reservations as $reservation)
                <flux:card wire:key="reservation-validation-{{ $reservation->id }}" class="space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 space-y-2">
                            <flux:heading size="lg">
                                <flux:link :href="route('activities.show', $reservation->activity)" wire:navigate>
                                    {{ $reservation->salle->name }}
                                </flux:link>
                            </flux:heading>

                            <flux:text class="text-sm">
                                {{ $reservation->activity->title }}
                            </flux:text>

                            <flux:badge size="sm" color="amber" icon="clock">
                                En attente de validation
                            </flux:badge>
                        </div>

                        <flux:button
                            :href="route('activities.show', $reservation->activity)"
                            size="sm"
                            variant="primary"
                            icon="arrow-right"
                            wire:navigate
                        >
                            Traiter
                        </flux:button>
                    </div>

                    <flux:separator />

                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <flux:avatar
                                :src="$reservation->requester?->avatar_url"
                                :name="$reservation->requester?->full_name ?? 'Demandeur'"
                                size="sm"
                                circle
                            />

                            <div>
                                <flux:description>Demandée par</flux:description>
                                <flux:text size="sm" variant="strong">
                                    {{ $reservation->requester?->full_name ?? 'Demandeur' }}
                                </flux:text>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 text-sm text-zinc-500 dark:text-zinc-400">
                            <span class="flex items-center gap-1.5">
                                <flux:icon.calendar-days class="size-4" />
                                Du {{ $reservation->start_at->format('d/m/Y à H:i') }}
                            </span>

                            <span class="flex items-center gap-1.5">
                                <flux:icon.clock class="size-4" />
                                Jusqu'au {{ $reservation->end_at->format('d/m/Y à H:i') }}
                            </span>
                        </div>
                    </div>

                    @if ($reservation->motif)
                        <div class="flex flex-wrap items-center gap-2">
                            <flux:description>Motif :</flux:description>

                            <flux:badge size="sm" color="zinc">
                                {{ $reservation->motif }}
                            </flux:badge>
                        </div>
                    @endif
                </flux:card>
            @endforeach
        </div>
    @endif

    @if ($reservations->hasPages())
        <flux:pagination :paginator="$reservations" />
    @endif
</div>
