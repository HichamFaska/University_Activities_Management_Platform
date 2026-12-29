<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Mes activités</flux:heading>
            <flux:text>Retrouvez les activités que vous avez créées.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="calendar-days">
                {{ $activities->total() }} {{ \Illuminate\Support\Str::plural('activité', $activities->total()) }}
            </flux:badge>

            @can('create', \App\Models\Activity::class)
                <flux:button
                    :href="route('activities.create')"
                    variant="primary"
                    icon="plus"
                    wire:navigate
                >
                    Créer une activité
                </flux:button>
            @endcan
        </div>
    </div>

    {{-- Filters --}}
    <flux:card>
        <div class="grid gap-4 sm:grid-cols-2">
            <flux:field class="w-full">
                <flux:label>Recherche</flux:label>
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Titre, slug ou description"
                    icon="magnifying-glass"
                    autocomplete="off"
                    clearable
                />
            </flux:field>

            <flux:field class="w-full">
                <flux:label>Statut</flux:label>
                <flux:select wire:model.live="status">
                    <flux:select.option value="">Tous les statuts</flux:select.option>
                    @foreach ($statuses as $statusOption)
                        <flux:select.option value="{{ $statusOption->value }}">
                            {{ $statusOption->label() }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>
        </div>
    </flux:card>

    {{-- Activities grid --}}
    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($activities as $activity)
            <flux:card
                class="flex flex-col overflow-hidden p-0!"
                wire:key="activity-{{ $activity->id }}"
            >
                {{-- Cover --}}
                @if ($activity->cover_url)
                    <a
                        href="{{ route('activities.show', $activity) }}"
                        wire:navigate
                        class="block overflow-hidden border-b border-zinc-200 dark:border-zinc-700"
                    >
                        <img
                            src="{{ $activity->cover_url }}"
                            alt="Couverture de {{ $activity->title }}"
                            class="h-44 w-full object-cover"
                        >
                    </a>
                @else
                    <div class="flex h-28 items-center justify-center border-b border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-800/50">
                        <flux:icon.calendar-days class="size-10 text-zinc-300 dark:text-zinc-600" />
                    </div>
                @endif

                <div class="flex flex-1 flex-col gap-4 p-5">
                    {{-- Card header --}}
                    <div class="flex items-center gap-3">
                        @if ($activity->clubs->isNotEmpty())
                            <div class="shrink-0">
                                <flux:avatar.group>
                                    @foreach ($activity->clubs as $club)
                                        <flux:avatar
                                            :src="$club->logo_url"
                                            :name="$club->name"
                                            :alt="$club->name"
                                            :tooltip="$club->name"
                                            :href="route('clubs.show', $club)"
                                            wire:navigate
                                            size="sm"
                                            circle
                                        />
                                    @endforeach
                                </flux:avatar.group>
                            </div>
                        @endif

                        <div class="min-w-0 flex-1 space-y-0.5">
                            <flux:heading size="lg" class="truncate">
                                <flux:link :href="route('activities.show', $activity)" wire:navigate>
                                    {{ $activity->title }}
                                </flux:link>
                            </flux:heading>

                            <flux:text class="flex items-center gap-1 text-xs">
                                <flux:icon.clock class="size-3.5" />
                                Il y a {{ $activity->created_at->diffForHumans(now(), true) }}
                            </flux:text>
                        </div>

                        <flux:badge
                            size="sm"
                            :color="$activity->status->color()"
                            :icon="$activity->status->icon()"
                        >
                            {{ $activity->status->label() }}
                        </flux:badge>
                    </div>

                    {{-- Description --}}
                    @if ($activity->description)
                        <flux:text class="line-clamp-3">
                            {{ $activity->description }}
                        </flux:text>
                    @else
                        <flux:text variant="subtle">Aucune description renseignée.</flux:text>
                    @endif

                    <flux:spacer />

                    <flux:separator />

                    {{-- Meta --}}
                    <dl class="grid grid-cols-2 gap-3">
                        <div>
                            <flux:description>Début</flux:description>
                            <flux:text size="sm">{{ $activity->start_at->format('d/m/Y H:i') }}</flux:text>
                        </div>

                        <div>
                            <flux:description>Capacité</flux:description>
                            <flux:text size="sm">
                                {{ $activity->capacity ? $activity->capacity.' places' : 'Illimitée' }}
                            </flux:text>
                        </div>
                    </dl>
                </div>
            </flux:card>
        @empty
            <flux:card class="md:col-span-2 xl:col-span-3">
                <div class="py-10 text-center">
                    <flux:icon.calendar-days class="mx-auto mb-3 size-8 text-zinc-400" />

                    <flux:heading size="lg">Aucune activité</flux:heading>

                    <flux:text class="mt-1">
                        @if ($search !== '' || $status !== '')
                            Aucune activité ne correspond à vos filtres.
                        @else
                            Vous n'avez encore créé aucune activité.
                        @endif
                    </flux:text>

                    @if ($search !== '' || $status !== '')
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
            </flux:card>
        @endforelse
    </div>

    @if ($activities->hasPages())
        <flux:pagination :paginator="$activities" />
    @endif
</div>
