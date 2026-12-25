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
            Bureau
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">{{ $club->name }}</flux:heading>
            <flux:text>Membres du bureau</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <flux:badge size="sm" color="zinc">
                {{ $members->count() }} {{ \Illuminate\Support\Str::plural('membre', $members->count()) }}
            </flux:badge>

            @can('createMandate', $club)
                <livewire:clubs.add-office-member
                    :club="$club"
                    :key="'add-office-member-'.$club->id"
                />
            @endcan
        </div>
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
            <span
                class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                aria-current="page"
            >
                Bureau
            </span>
            @can('viewMandateHistory', $club)
                <flux:link
                    :href="route('clubs.mandates.history', $club)"
                    class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                    wire:navigate
                >
                    Historique
                </flux:link>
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
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Membre</flux:table.column>
                <flux:table.column>Position</flux:table.column>
                <flux:table.column align="center">Début du mandat</flux:table.column>
                <flux:table.column align="center">Fin du mandat</flux:table.column>
                @canany(['updateMandate', 'deleteMandate'], $club)
                    <flux:table.column align="end">Actions</flux:table.column>
                @endcanany
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($members as $member)
                    @php($mandate = $member->mandates->first())
                    <flux:table.row :key="$member->id">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    :src="$member->avatar_url"
                                    :name="$member->full_name"
                                    :alt="$member->full_name"
                                    size="sm"
                                    circle
                                    class="bg-black! text-white!"
                                />

                                <div class="min-w-0">
                                    <div class="truncate">{{ $member->full_name }}</div>
                                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $member->email }}
                                    </div>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            @php($position = $mandate?->position?->name)
                            @if ($position)
                                <flux:badge size="sm" color="green">
                                    {{ $position }}
                                </flux:badge>
                            @else
                                —
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $mandate?->start_at?->format('d/m/Y') ?? '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $mandate?->end_at?->format('d/m/Y') ?? '—' }}
                        </flux:table.cell>

                        @canany(['updateMandate', 'deleteMandate'], $club)
                            <flux:table.cell align="end">
                                <div class="flex items-center justify-end gap-1">
                                    @can('updateMandate', $club)
                                        <livewire:clubs.edit-mandate
                                            :mandate="$mandate"
                                            :key="'edit-mandate-'.$mandate->id"
                                        />
                                    @endcan

                                    @can('deleteMandate', $club)
                                        <livewire:clubs.delete-mandate
                                            :mandate="$mandate"
                                            :key="'delete-mandate-'.$mandate->id"
                                        />
                                    @endcan
                                </div>
                            </flux:table.cell>
                        @endcanany
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        @can('updateMandate', $club)
                            @php($emptyStateColspan = 5)
                        @elsecan('deleteMandate', $club)
                            @php($emptyStateColspan = 5)
                        @else
                            @php($emptyStateColspan = 4)
                        @endcan

                        <flux:table.cell :colspan="$emptyStateColspan">
                            <div class="py-10 text-center">
                                <flux:icon.user-group class="mx-auto mb-3 size-8 text-zinc-400" />
                                <flux:heading size="lg">Aucun membre du bureau</flux:heading>
                                <flux:text class="mt-1">
                                    Aucun mandat actif n’est enregistré pour ce club.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
