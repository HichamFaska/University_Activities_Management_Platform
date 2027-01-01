<div class="mx-auto max-w-5xl space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Validations</flux:heading>
            <flux:text>Activités en attente de votre décision.</flux:text>
        </div>

        <flux:badge size="sm" color="amber" icon="clock">
            {{ $activities->total() }} {{ \Illuminate\Support\Str::plural('activité', $activities->total()) }}
        </flux:badge>
    </div>

    @if ($activities->isEmpty())
        <flux:card>
            <div class="py-12 text-center">
                <flux:icon.check-badge class="mx-auto mb-3 size-10 text-zinc-400" />
                <flux:heading size="lg">Aucune validation en attente</flux:heading>
                <flux:text class="mt-1">Les activités soumises apparaîtront ici.</flux:text>
            </div>
        </flux:card>
    @else
        <div class="space-y-4">
            @foreach ($activities as $activity)
                <flux:card wire:key="validation-{{ $activity->id }}" class="space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0 space-y-2">
                            <flux:heading size="lg">
                                <flux:link :href="route('activities.show', $activity)" wire:navigate>
                                    {{ $activity->title }}
                                </flux:link>
                            </flux:heading>

                            <flux:badge size="sm" color="amber" icon="clock">
                                En attente de validation
                            </flux:badge>
                        </div>

                        <flux:button
                            :href="route('activities.show', $activity)"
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
                                :src="$activity->user?->avatar_url"
                                :name="$activity->user?->full_name ?? 'Organisation'"
                                size="sm"
                                circle
                            />

                            <div>
                                <flux:description>Créée par</flux:description>
                                <flux:text size="sm" variant="strong">
                                    {{ $activity->user?->full_name ?? 'Organisation' }}
                                </flux:text>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 text-sm text-zinc-500 dark:text-zinc-400">
                            <span class="flex items-center gap-1.5">
                                <flux:icon.calendar-days class="size-4" />
                                Début le {{ $activity->start_at->format('d/m/Y à H:i') }}
                            </span>

                            <span class="flex items-center gap-1.5">
                                <flux:icon.paper-airplane class="size-4" />
                                Soumise le {{ $activity->updated_at->format('d/m/Y à H:i') }}
                            </span>
                        </div>
                    </div>

                    @if ($activity->clubs->isNotEmpty())
                        <div class="flex flex-wrap items-center gap-2">
                            <flux:description>Clubs :</flux:description>

                            @foreach ($activity->clubs as $club)
                                <flux:badge size="sm" color="zinc" icon="building-office-2">
                                    {{ $club->name }}
                                </flux:badge>
                            @endforeach
                        </div>
                    @endif
                </flux:card>
            @endforeach
        </div>
    @endif

    @if ($activities->hasPages())
        <flux:pagination :paginator="$activities" />
    @endif
</div>
