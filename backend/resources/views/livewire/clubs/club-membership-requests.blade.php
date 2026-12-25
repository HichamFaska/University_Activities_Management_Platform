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
            Demandes
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">{{ $club->name }}</flux:heading>
            <flux:text>Demandes d’adhésion en attente</flux:text>
        </div>

        <flux:badge size="sm" color="zinc">
            {{ $requests->total() }} {{ \Illuminate\Support\Str::plural('demande', $requests->total()) }}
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
                <flux:link
                    :href="route('clubs.mandates.history', $club)"
                    class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                    wire:navigate
                >
                    Historique
                </flux:link>
            @endcan
            <span
                class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                aria-current="page"
            >
                Demandes
            </span>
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
            :paginate="$requests"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Demandeur</flux:table.column>
                <flux:table.column align="center">Date de la demande</flux:table.column>
                @can('approveMembership', $club)
                    <flux:table.column align="end">Actions</flux:table.column>
                @endcan
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($requests as $request)
                    <flux:table.row :key="$request->id">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    :src="$request->avatar_url"
                                    :name="$request->full_name"
                                    :alt="$request->full_name"
                                    size="sm"
                                    circle
                                    class="bg-black! text-white!"
                                />

                                <div class="min-w-0">
                                    <div class="truncate">{{ $request->full_name }}</div>
                                    <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                        {{ $request->email }}
                                    </div>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            {{ $request->pivot->created_at ? \Illuminate\Support\Carbon::parse($request->pivot->created_at)->format('d/m/Y H:i') : '—' }}
                        </flux:table.cell>

                        @can('approveMembership', $club)
                            <flux:table.cell align="end">
                                <div class="flex justify-end">
                                    <livewire:clubs.membership-actions
                                        :club="$club"
                                        :user="$request"
                                        :key="'membership-actions-'.$club->id.'-'.$request->id"
                                    />
                                </div>
                            </flux:table.cell>
                        @endcan
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell :colspan="auth()->user()->can('approveMembership', $club) ? 3 : 2">
                            <div class="py-10 text-center">
                                <flux:icon.inbox class="mx-auto mb-3 size-8 text-zinc-400" />
                                <flux:heading size="lg">Aucune demande</flux:heading>
                                <flux:text class="mt-1">
                                    Aucune demande d’adhésion ne correspond à votre recherche.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
