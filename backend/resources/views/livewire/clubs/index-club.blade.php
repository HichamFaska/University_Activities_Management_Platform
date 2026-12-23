<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Clubs
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Clubs</flux:heading>
            <flux:text>Gérez les clubs et consultez leurs membres.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="building-office-2">
                {{ $clubs->total() }} {{ \Illuminate\Support\Str::plural('club', $clubs->total()) }}
            </flux:badge>

            @can('create', \App\Models\Club::class)
                <flux:button
                    :href="route('clubs.create')"
                    variant="primary"
                    icon="plus"
                    wire:navigate
                >
                    Créer un club
                </flux:button>
            @endcan
        </div>
    </div>

    {{-- Filters --}}
    <flux:card>
        <flux:field class="w-full">
            <flux:label>Recherche</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Nom, sigle ou identifiant"
                icon="magnifying-glass"
                autocomplete="off"
                clearable
            />
        </flux:field>
    </flux:card>

    {{-- Clubs table --}}
    <flux:card>
        <flux:table
            :paginate="$clubs"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Club</flux:table.column>
                <flux:table.column>Sigle</flux:table.column>
                <flux:table.column align="center">Membres</flux:table.column>
                <flux:table.column align="center">Fondé le</flux:table.column>
                <flux:table.column align="end">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($clubs as $club)
                    <flux:table.row :key="$club->id">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    :src="$club->logo_url"
                                    :name="$club->name"
                                    :alt="$club->name"
                                    size="sm"
                                    circle
                                    class="bg-black! text-white!"
                                />

                                <div class="min-w-0">
                                    <div class="truncate">{{ $club->name }}</div>
                                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $club->slug }}
                                    </div>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $club->acronym ?: '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge size="sm">{{ $club->users_count }}</flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $club->founded_at?->format('d/m/Y') ?: '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            <div class="flex items-center justify-end gap-2">
                                <flux:button
                                    :href="route('clubs.show', $club)"
                                    size="sm"
                                    variant="subtle"
                                    icon="eye"
                                    tooltip="Voir les détails"
                                    wire:navigate
                                />

                                @can('update', $club)
                                    <flux:button
                                        :href="route('clubs.edit', $club)"
                                        size="sm"
                                        variant="subtle"
                                        icon="pencil-square"
                                        tooltip="Modifier le club"
                                        wire:navigate
                                    />
                                @endcan

                                <livewire:clubs.delete-club
                                    :club="$club"
                                    :key="'delete-club-'.$club->id"
                                />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5">
                            <div class="py-10 text-center">
                                <flux:icon.building-office-2 class="mx-auto mb-3 size-8 text-zinc-400" />

                                <flux:heading size="lg">Aucun club</flux:heading>

                                <flux:text class="mt-1">
                                    Commencez par créer votre premier club.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
