<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        @can('viewAny', \App\Models\User::class)
            <flux:breadcrumbs.item :href="route('users.index')" wire:navigate>
                Utilisateurs
            </flux:breadcrumbs.item>
        @endcan
        <flux:breadcrumbs.item>
            {{ $user->full_name }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- En-tête du profil --}}
    <div class="flex flex-col gap-6 px-1 sm:flex-row sm:items-start">
        <div class="shrink-0">
            @if ($user->avatar_url)
                <a
                    href="{{ $user->avatar_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-block"
                    title="Ouvrir la photo dans un nouvel onglet"
                >
                    <flux:avatar
                        :src="$user->avatar_url"
                        :name="$user->full_name"
                        :alt="$user->full_name"
                        class="size-28! text-2xl! ring-4 ring-white dark:ring-zinc-900 sm:size-32!"
                    />
                </a>
            @else
                <flux:avatar
                    :name="$user->full_name"
                    :alt="$user->full_name"
                    class="size-28! text-2xl! ring-4 ring-white dark:ring-zinc-900 sm:size-32!"
                />
            @endif
        </div>

        <div class="min-w-0 flex-1 space-y-3">
            <div class="space-y-1">
                <flux:text>Profil utilisateur</flux:text>

                <div class="flex flex-wrap items-center gap-2">
                    <flux:heading size="xl">{{ $user->full_name }}</flux:heading>

                    <flux:badge size="sm" color="zinc">{{ $user->role->name }}</flux:badge>

                    @can('viewAny', \App\Models\User::class)
                        @if ($user->is_active)
                            <flux:badge size="sm" color="green" icon="check-circle">Actif</flux:badge>
                        @else
                            <flux:badge size="sm" color="red" icon="x-circle">Inactif</flux:badge>
                        @endif
                    @endcan
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-2">
                @can('update', $user)
                    <flux:button
                        :href="route('users.edit', $user)"
                        variant="primary"
                        icon="pencil-square"
                        class="rounded-full!"
                        wire:navigate
                    >
                        Modifier
                    </flux:button>
                @endcan
            </div>
        </div>
    </div>

    {{-- Informations --}}
    <div class="grid gap-6 lg:grid-cols-5">
        <flux:card class="space-y-5 lg:col-span-3">
            <flux:heading size="lg">Informations</flux:heading>

            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:description>Nom</flux:description>
                    <flux:text variant="strong">{{ $user->last_name }}</flux:text>
                </div>

                <div>
                    <flux:description>Prénom</flux:description>
                    <flux:text variant="strong">{{ $user->first_name }}</flux:text>
                </div>

                @can('viewAny', \App\Models\User::class)
                    <div>
                        <flux:description>Vérification e-mail</flux:description>
                        @if ($user->email_verified_at)
                            <flux:badge size="sm" color="green" icon="check-badge">Vérifié</flux:badge>
                        @else
                            <flux:badge size="sm" color="amber" icon="clock">Non vérifié</flux:badge>
                        @endif
                    </div>

                    <div>
                        <flux:description>Compte créé le</flux:description>
                        <flux:text variant="strong">
                            {{ $user->created_at?->format('d/m/Y à H:i') ?? '—' }}
                        </flux:text>
                    </div>
                @endcan
            </dl>
        </flux:card>

        <flux:card class="space-y-5 lg:col-span-2">
            <flux:heading size="lg">Coordonnées</flux:heading>

            <div class="space-y-3">
                <div class="space-y-1">
                    <flux:description>Adresse e-mail</flux:description>
                    <flux:text variant="strong" class="break-all">{{ $user->email }}</flux:text>
                </div>

                <div class="space-y-1">
                    <flux:description>Téléphone</flux:description>
                    <flux:text variant="strong">{{ $user->phone ?: '—' }}</flux:text>
                </div>
            </div>
        </flux:card>
    </div>
</div>
