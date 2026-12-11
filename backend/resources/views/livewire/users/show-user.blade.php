<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Détails de l'utilisateur</flux:heading>
            <flux:text>Consultez les informations de ce compte.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:button
                :href="route('users.edit', $user)"
                variant="primary"
                icon="pencil-square"
                wire:navigate
            >
                Modifier
            </flux:button>

            <flux:button
                :href="route('users.index')"
                variant="ghost"
                icon="arrow-left"
                wire:navigate
            >
                Retour à la liste
            </flux:button>
        </div>
    </div>

    {{-- Fiche utilisateur --}}
    <flux:card class="space-y-4">
        <div class="space-y-1">
            <flux:heading size="lg">Informations</flux:heading>
        </div>

        <dl class="grid gap-4 sm:grid-cols-2">
            <div class="space-y-1 sm:col-span-2">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Photo</dt>
                <dd>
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
                                size="lg"
                                circle
                                class="cursor-pointer bg-black! text-white!"
                            />
                        </a>
                    @else
                        <flux:avatar
                            :name="$user->full_name"
                            :alt="$user->full_name"
                            size="lg"
                            circle
                            class="bg-black! text-white!"
                        />
                    @endif
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Nom</dt>
                <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                    {{ $user->last_name }}
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Prénom</dt>
                <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                    {{ $user->first_name }}
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Adresse e-mail</dt>
                <dd class="break-all text-sm font-medium text-zinc-900 dark:text-white">
                    {{ $user->email }}
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Téléphone</dt>
                <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                    {{ $user->phone ?: '—' }}
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Rôle</dt>
                <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                    {{ $user->role->name }}
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Statut</dt>
                <dd>
                    @if ($user->is_active)
                        <flux:badge size="sm" color="green" icon="check-circle">Actif</flux:badge>
                    @else
                        <flux:badge size="sm" color="red" icon="x-circle">Inactif</flux:badge>
                    @endif
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Vérification e-mail</dt>
                <dd>
                    @if ($user->email_verified_at)
                        <flux:badge size="sm" color="green" icon="check-badge">Vérifié</flux:badge>
                    @else
                        <flux:badge size="sm" color="amber" icon="clock">Non vérifié</flux:badge>
                    @endif
                </dd>
            </div>

            <div class="space-y-1">
                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Compte créé le</dt>
                <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                    {{ $user->created_at?->format('d/m/Y à H:i') ?? '—' }}
                </dd>
            </div>
        </dl>
    </flux:card>
</div>
