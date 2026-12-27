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

    {{-- Salles table --}}
    <flux:card>
        <flux:table
            :paginate="$salles"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Salle</flux:table.column>
                <flux:table.column>Type</flux:table.column>
                <flux:table.column align="center">Capacité</flux:table.column>
                <flux:table.column>Localisation</flux:table.column>
                <flux:table.column align="center">Disponibilité</flux:table.column>
                @canany(['salles.update', 'salles.delete'])
                    <flux:table.column align="end">Actions</flux:table.column>
                @endcanany
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($salles as $salle)
                    <flux:table.row :key="$salle->id">
                        <flux:table.cell variant="strong">
                            <div class="min-w-0">
                                <flux:link :href="route('salles.show', $salle)" wire:navigate>
                                    {{ $salle->name }}
                                </flux:link>

                                @if ($salle->code)
                                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $salle->code }}
                                    </div>
                                @endif
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <flux:badge
                                size="sm"
                                :color="$salle->type->color()"
                                :icon="$salle->type->icon()"
                            >
                                {{ $salle->type->label() }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge size="sm" color="zinc" icon="users">
                                {{ $salle->capacity }} {{ \Illuminate\Support\Str::plural('place', $salle->capacity) }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell class="whitespace-normal">
                            {{ $salle->location ?: '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            @if ($salle->is_available)
                                <flux:badge size="sm" color="green" icon="check-circle">
                                    Disponible
                                </flux:badge>
                            @else
                                <flux:badge size="sm" color="red" icon="x-circle">
                                    Indisponible
                                </flux:badge>
                            @endif
                        </flux:table.cell>

                        @canany(['salles.update', 'salles.delete'])
                            <flux:table.cell align="end">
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
                            </flux:table.cell>
                        @endcanany
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">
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
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
