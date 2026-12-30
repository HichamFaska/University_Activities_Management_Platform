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
        <flux:breadcrumbs.item>
            {{ $club->name }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Bannière --}}
    <flux:card class="overflow-hidden p-0!">
        @if ($club->cover_image_url)
            <img
                src="{{ $club->cover_image_url }}"
                alt="Couverture de {{ $club->name }}"
                class="h-40 w-full object-cover sm:h-56 lg:h-64"
            >
        @else
            <div class="h-40 w-full bg-gradient-to-br from-zinc-800 via-zinc-700 to-zinc-500 sm:h-56 lg:h-64"></div>
        @endif
    </flux:card>

    {{-- En-tête de la chaîne --}}
    <div class="flex flex-col gap-6 px-1 sm:flex-row sm:items-start">
        <div class="-mt-16 shrink-0 sm:-mt-20">
            <flux:avatar
                :src="$club->logo_url"
                :name="$club->name"
                :alt="$club->name"
                class="size-32! text-3xl! ring-4 ring-white dark:ring-zinc-900 sm:size-40!"
            />
        </div>

        <div class="min-w-0 flex-1 space-y-3">
            <div class="flex flex-wrap items-center gap-2">
                <flux:heading size="xl">{{ $club->name }}</flux:heading>

                @if ($club->acronym)
                    <flux:badge size="sm" color="zinc">{{ $club->acronym }}</flux:badge>
                @endif
            </div>

            <flux:text class="flex flex-wrap items-center gap-x-2 gap-y-1">
                <flux:text inline variant="strong">{{ '@'.$club->slug }}</flux:text>

                <span aria-hidden="true">•</span>

                <span>
                    {{ $club->users_count }}
                    {{ \Illuminate\Support\Str::plural('membre', $club->users_count) }}
                </span>

                @if ($club->founded_at)
                    <span aria-hidden="true">•</span>
                    <span>Fondé le {{ $club->founded_at->format('d/m/Y') }}</span>
                @endif
            </flux:text>

            @if ($club->description)
                <flux:text class="line-clamp-2 max-w-3xl leading-6" size="lg">
                    {{ $club->description }}
                </flux:text>
            @endif

            @if ($club->website || $socials->isNotEmpty())
                <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                    @if ($club->website)
                        <flux:link
                            :href="$club->website"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5"
                        >
                            <flux:icon.globe-alt class="size-4" />
                            {{ parse_url($club->website, PHP_URL_HOST) ?: $club->website }}
                        </flux:link>
                    @endif

                    @foreach ($socials as $key => $social)
                        <flux:link
                            :href="$club->social_links[$key]"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5"
                        >
                            <flux:icon.link class="size-4" />
                            {{ $social['label'] }}
                        </flux:link>
                    @endforeach
                </div>
            @endif

            <div class="flex flex-wrap items-center gap-2 pt-2">
                @can('update', $club)
                    <flux:button
                        :href="route('clubs.edit', $club)"
                        variant="primary"
                        icon="pencil-square"
                        class="rounded-full!"
                        wire:navigate
                    >
                        Modifier le club
                    </flux:button>
                @endcan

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

                <livewire:clubs.request-membership
                    :club="$club"
                    :key="'request-membership-'.$club->id"
                />
            </div>
        </div>
    </div>

    {{-- Onglets --}}
    <div class="border-b border-zinc-200 dark:border-zinc-700">
        <nav class="flex gap-8 overflow-x-auto">
            <span
                class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                aria-current="page"
            >
                Présentation
            </span>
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

    {{-- Informations --}}
    <div class="grid gap-6 lg:grid-cols-5">
        <flux:card class="space-y-5 lg:col-span-3">
            <flux:heading size="lg">À propos</flux:heading>

            @if ($club->description)
                <flux:text class="whitespace-pre-line">{{ $club->description }}</flux:text>
            @else
                <flux:text variant="subtle">Aucune description renseignée.</flux:text>
            @endif

            <flux:separator />

            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:description>Sigle</flux:description>
                    <flux:text variant="strong">{{ $club->acronym ?: '—' }}</flux:text>
                </div>

                <div>
                    <flux:description>Membres</flux:description>
                    <flux:text variant="strong">{{ $club->users_count }}</flux:text>
                </div>

                <div>
                    <flux:description>Date de fondation</flux:description>
                    <flux:text variant="strong">{{ $club->founded_at?->format('d/m/Y') ?: '—' }}</flux:text>
                </div>

                <div>
                    <flux:description>Marraine ou parrain</flux:description>
                    @if ($club->parrain)
                        <div class="mt-1 flex items-center gap-3">
                            @can('view', $club->parrain)
                                <flux:avatar
                                    :src="$club->parrain->avatar_url"
                                    :name="$club->parrain->full_name"
                                    :alt="$club->parrain->full_name"
                                    :href="route('users.show', $club->parrain)"
                                    wire:navigate
                                    size="lg"
                                    class="shrink-0 bg-black! text-white!"
                                />
                            @else
                                <flux:avatar
                                    :src="$club->parrain->avatar_url"
                                    :name="$club->parrain->full_name"
                                    :alt="$club->parrain->full_name"
                                    size="lg"
                                    class="shrink-0 bg-black! text-white!"
                                />
                            @endcan
                            <flux:text variant="strong">{{ $club->parrain->full_name }}</flux:text>
                        </div>
                    @else
                        <flux:text variant="strong">—</flux:text>
                    @endif
                </div>
            </dl>
        </flux:card>

        <flux:card class="space-y-5 lg:col-span-2">
            <flux:heading size="lg">Coordonnées</flux:heading>

            <div class="space-y-3">
                @if ($club->website)
                    <div class="space-y-1">
                        <flux:description>Site web</flux:description>
                        <flux:link :href="$club->website" target="_blank" rel="noopener noreferrer">
                            {{ $club->website }}
                        </flux:link>
                    </div>
                @endif

                @forelse ($socials as $key => $social)
                    <div class="space-y-1">
                        <flux:description>{{ $social['label'] }}</flux:description>
                        <flux:link :href="$club->social_links[$key]" target="_blank" rel="noopener noreferrer">
                            {{ $club->social_links[$key] }}
                        </flux:link>
                    </div>
                @empty
                    @unless ($club->website)
                        <flux:text variant="subtle">Aucun lien renseigné.</flux:text>
                    @endunless
                @endforelse
            </div>
        </flux:card>
    </div>
</div>
