<div class="mx-auto max-w-7xl space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('activities.index')" wire:navigate>
            Activités
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('activities.show', $activity)" wire:navigate>
            {{ $activity->title }}
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Participants
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">{{ $activity->title }}</flux:heading>
            <flux:text>Liste des participants inscrits</flux:text>
        </div>

        <flux:badge size="sm" color="zinc">
            {{ $participants->total() }} {{ \Illuminate\Support\Str::plural('participant', $participants->total()) }}
        </flux:badge>
    </div>

    {{-- Onglets --}}
    <div class="border-b border-zinc-200 dark:border-zinc-700">
        <nav class="flex gap-8 overflow-x-auto">
            <flux:link
                :href="route('activities.show', $activity)"
                class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                wire:navigate
            >
                Présentation
            </flux:link>
            <span
                class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                aria-current="page"
            >
                Participants
            </span>
        </nav>
    </div>

    {{-- Recherche --}}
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

    {{-- Participants list --}}
    <div class="space-y-3">
        @forelse ($participants as $participant)
            <flux:card
                wire:key="participant-{{ $participant->id }}"
                class="group overflow-hidden p-0 transition-colors hover:border-zinc-300 dark:hover:border-zinc-600"
            >
                <div class="flex items-start gap-4 p-4">
                    <flux:avatar
                        :src="$participant->avatar_url"
                        :name="$participant->full_name"
                        :alt="$participant->full_name"
                        :href="route('users.show', $participant)"
                        wire:navigate
                        size="lg"
                        class="shrink-0 bg-black! text-white!"
                    />

                    <div class="min-w-0 flex-1 space-y-2.5">
                        <div class="min-w-0">
                            <flux:heading size="lg" class="truncate">
                                <flux:link
                                    :href="route('users.show', $participant)"
                                    wire:navigate
                                    class="underline! underline-offset-4!"
                                >
                                    {{ $participant->full_name }}
                                </flux:link>
                            </flux:heading>

                            <flux:text class="truncate text-xs">
                                {{ $participant->email }}
                            </flux:text>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <flux:badge size="sm" color="zinc" icon="academic-cap">
                                Filière : {{ $participant->student?->filiere?->name ?? 'N/A' }}
                            </flux:badge>

                            <flux:badge size="sm" color="zinc" icon="calendar-days">
                                Inscrit le {{ $participant->pivot->created_at?->format('d/m/Y H:i') }}
                            </flux:badge>
                        </div>
                    </div>
                </div>
            </flux:card>
        @empty
            <flux:card>
                <div class="py-10 text-center">
                    <flux:icon.user-group class="mx-auto mb-3 size-8 text-zinc-400" />

                    <flux:heading size="lg">
                        {{ filled($search) ? 'Aucun participant trouvé' : 'Aucun participant' }}
                    </flux:heading>

                    <flux:text class="mt-1">
                        {{ filled($search) ? 'Aucun participant ne correspond à votre recherche.' : 'Aucun participant inscrit pour le moment.' }}
                    </flux:text>
                </div>
            </flux:card>
        @endforelse
    </div>

    @if ($participants->hasPages())
        <flux:pagination
            :paginator="$participants"
            class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_button_[data-flux-icon]]:size-4 [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        />
    @endif
</div>
