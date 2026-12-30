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
            Membres
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">{{ $club->name }}</flux:heading>
            <flux:text>Membres du club</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <flux:badge size="sm" color="zinc">
                {{ $members->total() }} {{ \Illuminate\Support\Str::plural('membre', $members->total()) }}
            </flux:badge>

            @can('generateTrombinoscope', $club)
                <flux:button
                    :href="route('clubs.trombinoscope', $club)"
                    target="_blank"
                    icon="printer"
                    class="rounded-full!"
                >
                    Trombinoscope
                </flux:button>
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
            <span
                class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                aria-current="page"
            >
                Membres
            </span>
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
        <flux:field class="w-full">
            <flux:label>Recherche</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Nom, prénom ou e-mail"
                icon="magnifying-glass"
                autocomplete="off"
                clearable
            />
        </flux:field>
    </flux:card>

    <flux:card>
        <flux:table
            :paginate="$members"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Membre</flux:table.column>
                <flux:table.column align="center">Statut</flux:table.column>
                <flux:table.column>Mandat en cours</flux:table.column>
                <flux:table.column align="center">Adhésion</flux:table.column>
                <flux:table.column align="center">Départ</flux:table.column>
                @canany(['updateMember', 'deleteMember'], $club)
                    <flux:table.column align="end">Actions</flux:table.column>
                @endcanany
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($members as $member)
                    @php($status = \App\Enums\MemberStatus::tryFrom($member->pivot->status))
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

                        <flux:table.cell align="center">
                            <flux:badge
                                size="sm"
                                :color="$status?->color() ?? 'zinc'"
                                :icon="$status?->icon() ?? 'question-mark-circle'"
                            >
                                {{ $status?->label() ?? $member->pivot->status }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell>
                            @php($position = $member->mandates->first()?->position?->name)
                            @if ($position)
                                <flux:badge size="sm" color="green">
                                    {{ $position }}
                                </flux:badge>
                            @else
                                —
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $member->pivot->join_at ? \Illuminate\Support\Carbon::parse($member->pivot->join_at)->format('d/m/Y') : '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $member->pivot->left_at ? \Illuminate\Support\Carbon::parse($member->pivot->left_at)->format('d/m/Y') : '—' }}
                        </flux:table.cell>

                        @canany(['updateMember', 'deleteMember'], $club)
                            <flux:table.cell align="end">
                                @if ($member->is(auth()->user()))
                                    <div class="flex justify-end">
                                        <flux:badge size="sm" color="zinc">Vous</flux:badge>
                                    </div>
                                @else
                                    <div class="flex items-center justify-end gap-1">
                                        @can('changeMemberStatus', [$club, $member])
                                            <livewire:clubs.change-member-status
                                                :club="$club"
                                                :user="$member"
                                                :key="'change-member-status-'.$club->id.'-'.$member->id"
                                            />
                                        @endcan

                                        @can('removeMember', [$club, $member])
                                            <livewire:clubs.delete-member
                                                :club="$club"
                                                :user="$member"
                                                :key="'delete-member-'.$club->id.'-'.$member->id"
                                            />
                                        @endcan
                                    </div>
                                @endif
                            </flux:table.cell>
                        @endcanany
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell :colspan="auth()->user()->can('updateMember', $club) || auth()->user()->can('deleteMember', $club) ? 6 : 5">
                            <div class="py-10 text-center">
                                <flux:icon.users class="mx-auto mb-3 size-8 text-zinc-400" />
                                <flux:heading size="lg">Aucun membre</flux:heading>
                                <flux:text class="mt-1">
                                    Aucun membre ne correspond à votre recherche.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
