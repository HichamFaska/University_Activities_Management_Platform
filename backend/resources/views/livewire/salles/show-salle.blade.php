<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('salles.index')" wire:navigate>
            Salles
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            {{ $salle->name }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-2">
            <div class="flex flex-wrap items-center gap-2">
                <flux:heading size="xl">{{ $salle->name }}</flux:heading>

                @if ($salle->code)
                    <flux:badge size="sm" color="zinc">{{ $salle->code }}</flux:badge>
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

            <flux:text>Consultez les caractéristiques et la disponibilité de cette salle.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button
                wire:click="toggleAvailability"
                :icon="$salle->is_available ? 'no-symbol' : 'check-circle'"
                wire:loading.attr="disabled"
                wire:target="toggleAvailability"
            >
                {{ $salle->is_available ? 'Marquer indisponible' : 'Marquer disponible' }}
            </flux:button>

            <flux:button
                :href="route('salles.edit', $salle)"
                variant="primary"
                icon="pencil-square"
                wire:navigate
            >
                Modifier
            </flux:button>

            <livewire:salles.delete-salle
                :salle="$salle"
                redirect-to="salles.index"
                :show-label="true"
                :key="'delete-salle-show-'.$salle->id"
            />

            <flux:button
                :href="route('salles.index')"
                variant="ghost"
                icon="arrow-left"
                wire:navigate
            >
                Retour à la liste
            </flux:button>
        </div>
    </div>

    {{-- Content --}}
    <div class="grid gap-6 lg:grid-cols-5">
        {{-- Description --}}
        <flux:card class="space-y-4 lg:col-span-3">
            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon.document-text class="size-5" />
                </span>
                <flux:heading size="lg">Description et équipements</flux:heading>
            </div>

            @if ($salle->description)
                <flux:text class="whitespace-pre-line leading-7">
                    {{ $salle->description }}
                </flux:text>
            @else
                <flux:text variant="subtle">Aucune description renseignée pour le moment.</flux:text>
            @endif
        </flux:card>

        {{-- Details --}}
        <flux:card class="space-y-5 lg:col-span-2">
            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon.information-circle class="size-5" />
                </span>
                <flux:heading size="lg">Informations</flux:heading>
            </div>

            <dl class="space-y-4">
                <div class="flex items-start gap-3">
                    <flux:icon.building-library class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Code</flux:description>
                        <flux:text variant="strong">{{ $salle->code ?: '—' }}</flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:icon.users class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Capacité</flux:description>
                        <flux:text variant="strong">
                            {{ $salle->capacity }} {{ \Illuminate\Support\Str::plural('place', $salle->capacity) }}
                        </flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:icon.map-pin class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Localisation</flux:description>
                        <flux:text variant="strong">{{ $salle->location ?: '—' }}</flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:icon.clock class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Ajoutée le</flux:description>
                        <flux:text variant="strong">
                            {{ $salle->created_at?->format('d/m/Y à H:i') ?? '—' }}
                        </flux:text>
                    </div>
                </div>
            </dl>
        </flux:card>
    </div>
</div>
