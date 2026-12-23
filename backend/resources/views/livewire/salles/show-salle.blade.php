<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        @can('viewAny', \App\Models\Salle::class)
            <flux:breadcrumbs.item :href="route('salles.index')" wire:navigate>
                Salles
            </flux:breadcrumbs.item>
        @endcan
        <flux:breadcrumbs.item>
            {{ $salle->name }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Hero --}}
    <flux:card class="space-y-6 p-6 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2">
                @if ($salle->code)
                    <flux:badge size="sm" color="zinc" icon="hashtag">{{ $salle->code }}</flux:badge>
                @endif

                <flux:badge
                    size="sm"
                    :color="$salle->type->color()"
                    :icon="$salle->type->icon()"
                >
                    {{ $salle->type->label() }}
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

            @canany(['update', 'delete'], $salle)
                <div class="flex flex-wrap items-center gap-2">
                    @can('update', $salle)
                        <flux:button
                            wire:click="toggleAvailability"
                            :icon="$salle->is_available ? 'no-symbol' : 'check-circle'"
                            class="rounded-full!"
                            wire:loading.attr="disabled"
                            wire:target="toggleAvailability"
                        >
                            {{ $salle->is_available ? 'Marquer indisponible' : 'Marquer disponible' }}
                        </flux:button>
                    @endcan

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
                                    :href="route('salles.edit', $salle)"
                                    icon="pencil-square"
                                    wire:navigate
                                >
                                    Modifier
                                </flux:menu.item>
                            @endcan

                            @can('delete', $salle)
                                <flux:menu.separator />

                                <livewire:salles.delete-salle
                                    :salle="$salle"
                                    redirect-to="salles.index"
                                    :in-menu="true"
                                    :key="'delete-salle-show-'.$salle->id"
                                />
                            @endcan
                        </flux:menu>
                    </flux:dropdown>
                </div>
            @endcanany
        </div>

        <div class="space-y-2">
            <flux:heading size="xl">{{ $salle->name }}</flux:heading>

            <flux:text>
                Consultez les caractéristiques et la disponibilité de cette salle.
            </flux:text>
        </div>

        <flux:separator />

        <dl class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <flux:description>Code</flux:description>
                <flux:text variant="strong">{{ $salle->code ?: '—' }}</flux:text>
            </div>

            <div>
                <flux:description>Type</flux:description>
                <flux:text variant="strong">{{ $salle->type->label() }}</flux:text>
            </div>

            <div>
                <flux:description>Capacité</flux:description>
                <flux:text variant="strong">
                    {{ $salle->capacity ? $salle->capacity.' '.\Illuminate\Support\Str::plural('place', $salle->capacity) : 'Non définie' }}
                </flux:text>
            </div>

            <div>
                <flux:description>Localisation</flux:description>
                <flux:text variant="strong">{{ $salle->location ?: '—' }}</flux:text>
            </div>
        </dl>
    </flux:card>

    {{-- Description --}}
    <flux:card class="space-y-5">
        <flux:heading size="lg">Description</flux:heading>

        @if ($salle->description)
            <flux:text class="whitespace-pre-line leading-7">
                {{ $salle->description }}
            </flux:text>
        @else
            <flux:text variant="subtle">Aucune description renseignée pour le moment.</flux:text>
        @endif

        <flux:separator />

        <div class="flex flex-wrap items-center gap-x-6 gap-y-2">
            <div class="flex items-center gap-2">
                <flux:icon.clock class="size-4 text-zinc-400" />
                <flux:text size="sm">
                    Ajoutée le {{ $salle->created_at?->format('d/m/Y à H:i') ?? '—' }}
                </flux:text>
            </div>
        </div>
    </flux:card>
</div>
