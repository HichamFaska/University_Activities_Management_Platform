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

    {{-- Clubs list — version 3 (mobile-first, badges) --}}
    <div class="space-y-3">
        @forelse ($clubs as $club)
            <flux:card
                wire:key="club-{{ $club->id }}"
                class="group overflow-hidden p-0 transition-colors hover:border-zinc-300 dark:hover:border-zinc-600"
            >
                <div class="flex items-start gap-4 p-4">
                    <flux:avatar
                        :src="$club->logo_url"
                        :name="$club->name"
                        :alt="$club->name"
                        :href="route('clubs.show', $club)"
                        wire:navigate
                        size="lg"
                        class="shrink-0 bg-black! text-white!"
                    />

                    <div class="min-w-0 flex-1 space-y-2.5">
                        <div class="flex items-start justify-between gap-2">
                            <div class="min-w-0">
                                <flux:heading size="lg" class="truncate">
                                    <flux:link
                                        :href="route('clubs.show', $club)"
                                        wire:navigate
                                        class="underline! underline-offset-4!"
                                    >
                                        {{ $club->name }}
                                    </flux:link>
                                </flux:heading>

                                <flux:text class="truncate text-xs">
                                    {{ $club->slug }}
                                </flux:text>
                            </div>

                            @canany(['update', 'delete'], $club)
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button
                                        size="sm"
                                        variant="subtle"
                                        icon="ellipsis-horizontal"
                                        square
                                        tooltip="Actions"
                                    />

                                    <flux:menu>
                                        @can('update', $club)
                                            <flux:menu.item
                                                :href="route('clubs.edit', $club)"
                                                icon="pencil-square"
                                                wire:navigate
                                            >
                                                Modifier le club
                                            </flux:menu.item>
                                        @endcan

                                        <livewire:clubs.delete-club
                                            :club="$club"
                                            :key="'delete-club-'.$club->id"
                                        />
                                    </flux:menu>
                                </flux:dropdown>
                            @endcanany
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <flux:badge size="sm" color="zinc">
                                Sigle : {{ $club->acronym ?: '—' }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="users">
                                {{ $club->users_count }} {{ \Illuminate\Support\Str::plural('membre', $club->users_count) }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="calendar-days">
                                Fondé le {{ $club->founded_at?->format('d/m/Y') ?: '—' }}
                            </flux:badge>
                        </div>
                    </div>
                </div>
            </flux:card>
        @empty
            <flux:card>
                <div class="py-10 text-center">
                    <flux:icon.building-office-2 class="mx-auto mb-3 size-8 text-zinc-400" />

                    <flux:heading size="lg">Aucun club</flux:heading>

                    <flux:text class="mt-1">
                        Commencez par créer votre premier club.
                    </flux:text>
                </div>
            </flux:card>
        @endforelse
    </div>

    @if ($clubs->hasPages())
        <flux:pagination
            :paginator="$clubs"
            class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_button_[data-flux-icon]]:size-4 [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        />
    @endif
</div>
