<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        @can('viewAny', \App\Models\Club::class)
            <flux:breadcrumbs.item :href="route('clubs.index')" wire:navigate>
                Clubs
            </flux:breadcrumbs.item>
        @endcan
        @can('view', $club)
            <flux:breadcrumbs.item :href="route('clubs.show', $club)" wire:navigate>
                {{ $club->name }}
            </flux:breadcrumbs.item>
        @else
            <flux:breadcrumbs.item>
                {{ $club->name }}
            </flux:breadcrumbs.item>
        @endcan
        <flux:breadcrumbs.item>
            Historique des mandats
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">{{ $club->name }}</flux:heading>
            <flux:text>Historique des mandats</flux:text>
        </div>

        <flux:badge size="sm" color="zinc">
            {{ $mandates->total() }} {{ \Illuminate\Support\Str::plural('mandat', $mandates->total()) }}
        </flux:badge>
    </div>

    <div class="border-b border-zinc-200 dark:border-zinc-700">
        <nav class="flex gap-8 overflow-x-auto">
            <flux:link
                :href="route('clubs.show', $club)"
                class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                wire:navigate
            >
                Présentation
            </flux:link>
            @can('viewMembers', $club)
                <flux:link
                    :href="route('clubs.members', $club)"
                    class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                    wire:navigate
                >
                    Membres
                </flux:link>
            @endcan
            @can('viewOffice', $club)
                <flux:link
                    :href="route('clubs.office', $club)"
                    class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                    wire:navigate
                >
                    Bureau
                </flux:link>
            @endcan
            @can('viewMandateHistory', $club)
                <span
                    class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                    aria-current="page"
                >
                    Historique
                </span>
            @endcan
            @can('viewMembershipRequests', $club)
                <flux:link
                    :href="route('clubs.requests', $club)"
                    class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                    wire:navigate
                >
                    Demandes
                </flux:link>
            @endcan
        </nav>
    </div>

    <flux:card>
        <div class="grid gap-4 sm:grid-cols-[1fr_12rem]">
            <flux:field>
                <flux:label>Recherche</flux:label>
                <flux:input
                    wire:model.live.debounce.300ms="search"
                    placeholder="Nom, prénom, e-mail ou poste"
                    icon="magnifying-glass"
                    autocomplete="off"
                    clearable
                />
            </flux:field>

            <flux:field>
                <flux:label>Année</flux:label>
                <flux:select wire:model.live="year">
                    <flux:select.option value="">Toutes les années</flux:select.option>
                    @foreach ($years as $availableYear)
                        <flux:select.option :value="$availableYear">
                            {{ $availableYear }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>
        </div>
    </flux:card>

    <flux:card>
        <flux:table
            :paginate="$mandates"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Membre</flux:table.column>
                <flux:table.column>Poste</flux:table.column>
                <flux:table.column align="center">Début du mandat</flux:table.column>
                <flux:table.column align="center">Fin du mandat</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($mandates as $mandate)
                    <flux:table.row :key="$mandate->id">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    :src="$mandate->user?->avatar_url"
                                    :name="$mandate->user?->full_name"
                                    :alt="$mandate->user?->full_name"
                                    size="sm"
                                    circle
                                    class="bg-black! text-white!"
                                />

                                <div class="min-w-0">
                                    <div class="truncate">{{ $mandate->user?->full_name }}</div>
                                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $mandate->user?->email }}
                                    </div>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            @if ($mandate->position)
                                <flux:badge size="sm" color="green">
                                    {{ $mandate->position->name }}
                                </flux:badge>
                            @else
                                —
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $mandate->start_at->format('d/m/Y') }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $mandate->end_at?->format('d/m/Y') ?? '—' }}
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell :colspan="4">
                            <div class="py-10 text-center">
                                <flux:icon.clock class="mx-auto mb-3 size-8 text-zinc-400" />
                                <flux:heading size="lg">Aucun mandat</flux:heading>
                                <flux:text class="mt-1">
                                    Aucun mandat n’est enregistré pour ce club.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
