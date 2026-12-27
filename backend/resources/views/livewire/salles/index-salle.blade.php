<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Salles</flux:heading>
            <flux:text>Gérez les salles et espaces disponibles pour les activités et réservations.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="building-library">
                {{ $salles->total() }} {{ \Illuminate\Support\Str::plural('salle', $salles->total()) }}
            </flux:badge>

            @can('create', \App\Models\Salle::class)
                <flux:button
                    :href="route('salles.create')"
                    variant="primary"
                    icon="plus"
                    wire:navigate
                >
                    Créer une salle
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

        <div class="grid gap-4 sm:grid-cols-3">
            <flux:field>
                <flux:label>Recherche</flux:label>
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Nom, code, localisation ou description"
                    icon="magnifying-glass"
                    autocomplete="off"
                    clearable
                />
            </flux:field>

            <flux:field>
                <flux:label>Type</flux:label>
                <flux:select wire:model.live="type">
                    <flux:select.option value="">Tous les types</flux:select.option>

                    @foreach ($types as $salleType)
                        <flux:select.option value="{{ $salleType->value }}">
                            {{ $salleType->label() }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Disponibilité</flux:label>
                <flux:select wire:model.live="isAvailable">
                    <flux:select.option value="">Toutes</flux:select.option>
                    <flux:select.option value="1">Disponible</flux:select.option>
                    <flux:select.option value="0">Indisponible</flux:select.option>
                </flux:select>
            </flux:field>
        </div>
    </flux:card>

    {{-- Salles list --}}
    <div class="space-y-3">
        @forelse ($salles as $salle)
            <flux:card
                wire:key="salle-{{ $salle->id }}"
                class="overflow-hidden p-0 transition-colors hover:border-zinc-300 dark:hover:border-zinc-600"
            >
                <div class="flex items-start gap-4 p-4">
                    <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                        <flux:icon.home-modern class="size-5" />
                    </span>

                    <div class="min-w-0 flex-1 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <flux:heading size="lg" class="truncate">
                                    <flux:link
                                        :href="route('salles.show', $salle)"
                                        wire:navigate
                                        class="underline! underline-offset-4!"
                                    >
                                        {{ $salle->name }}
                                    </flux:link>
                                </flux:heading>

                                @if ($salle->code)
                                    <flux:text class="truncate text-xs">
                                        {{ $salle->code }}
                                    </flux:text>
                                @endif
                            </div>

                            @canany(['salles.update', 'salles.delete'])
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button
                                        size="sm"
                                        variant="subtle"
                                        icon="ellipsis-horizontal"
                                        square
                                        tooltip="Actions"
                                    />

                                    <flux:menu>
                                        @can('update', $salle)
                                            <flux:menu.item
                                                wire:click="toggleAvailability({{ $salle->id }})"
                                                :icon="$salle->is_available ? 'no-symbol' : 'check-circle'"
                                            >
                                                {{ $salle->is_available ? 'Marquer indisponible' : 'Marquer disponible' }}
                                            </flux:menu.item>

                                            <flux:menu.item
                                                :href="route('salles.edit', $salle)"
                                                icon="pencil-square"
                                                wire:navigate
                                            >
                                                Modifier la salle
                                            </flux:menu.item>
                                        @endcan

                                        <livewire:salles.delete-salle
                                            :salle="$salle"
                                            :in-menu="true"
                                            :key="'delete-salle-'.$salle->id"
                                        />
                                    </flux:menu>
                                </flux:dropdown>
                            @endcanany
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <flux:badge
                                size="sm"
                                :color="$salle->type->color()"
                                :icon="$salle->type->icon()"
                            >
                                {{ $salle->type->label() }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="users">
                                {{ $salle->capacity }} {{ \Illuminate\Support\Str::plural('place', $salle->capacity) }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="map-pin">
                                {{ $salle->location ?: '—' }}
                            </flux:badge>

                            @if ($salle->is_available)
                                <flux:badge size="sm" color="green" icon="check-circle">
                                    Disponible
                                </flux:badge>
                            @else
                                <flux:badge size="sm" color="red" icon="x-circle">
                                    Indisponible
                                </flux:badge>
                            @endif
                        </div>
                    </div>
                </div>
            </flux:card>
        @empty
            <flux:card>
                <div class="py-10 text-center">
                    <flux:icon.building-library class="mx-auto mb-3 size-8 text-zinc-400" />

                    <flux:heading size="lg">Aucune salle</flux:heading>

                    <flux:text class="mt-1">
                        @if ($search !== '' || $type !== '' || $isAvailable !== '')
                            Aucune salle ne correspond à vos critères de recherche.
                        @else
                            Commencez par créer votre première salle.
                        @endif
                    </flux:text>

                    @if ($search !== '' || $type !== '' || $isAvailable !== '')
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

    @if ($salles->hasPages())
        <flux:pagination
            :paginator="$salles"
            class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_button_[data-flux-icon]]:size-4 [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        />
    @endif
</div>
