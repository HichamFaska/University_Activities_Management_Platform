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

    {{-- Invitation --}}
    @if (! $user->isStudent() && $user->email_verified_at === null)
        @can('create', \App\Models\UserInvitation::class)
            <flux:card>
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="space-y-1">
                        <flux:description>Invitation</flux:description>

                        @if ($invitation)
                            <div class="flex flex-wrap items-center gap-2">
                                <flux:badge size="sm" color="amber" icon="clock">
                                    En attente
                                </flux:badge>
                                <flux:text>
                                    Valide jusqu'au {{ $invitation->expires_at->format('d/m/Y à H:i') }}
                                </flux:text>
                            </div>
                        @else
                            <flux:badge size="sm" color="zinc">
                                Aucune invitation active
                            </flux:badge>
                        @endif
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <flux:modal.trigger name="confirm-resend-invitation">
                            <flux:button
                                size="sm"
                                variant="primary"
                                icon="paper-airplane"
                            >
                                {{ $invitation ? 'Renvoyer l\'invitation' : 'Inviter' }}
                            </flux:button>
                        </flux:modal.trigger>

                        @if ($invitation)
                            @can('revoke', $invitation)
                                <flux:modal.trigger name="confirm-revoke-invitation">
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        icon="x-circle"
                                    >
                                        Révoquer
                                    </flux:button>
                                </flux:modal.trigger>
                            @endcan
                        @endif
                    </div>
                </div>
            </flux:card>
        @endcan
    @endif

    {{-- Informations --}}
    <div class="grid gap-6 lg:grid-cols-5">
        <flux:card class="space-y-6 lg:col-span-3">
            <div class="flex items-center gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                    <flux:icon.identification class="size-5" />
                </div>

                <div class="space-y-0.5">
                    <flux:heading size="lg">Informations</flux:heading>
                    <flux:text>Informations générales et académiques du compte.</flux:text>
                </div>
            </div>

            <div class="space-y-3">
                <flux:heading size="sm">Identité</flux:heading>

                <dl class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                        <flux:description>Nom</flux:description>
                        <flux:text variant="strong">{{ $user->last_name }}</flux:text>
                    </div>

                    <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                        <flux:description>Prénom</flux:description>
                        <flux:text variant="strong">{{ $user->first_name }}</flux:text>
                    </div>
                </dl>
            </div>

            @if ($user->isStudent())
                <div class="rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-950/40">
                    <div class="flex items-start gap-3">
                        <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600 dark:bg-blue-900 dark:text-blue-300">
                            <flux:icon.academic-cap class="size-5" />
                        </div>

                        <div class="min-w-0 flex-1 space-y-1">
                            <flux:description>Filière</flux:description>

                            @if ($user->student?->filiere)
                                <div class="flex flex-wrap items-center gap-2">
                                    <flux:badge size="sm" color="blue">
                                        {{ $user->student->filiere->code }}
                                    </flux:badge>
                                    <flux:text variant="strong">
                                        {{ $user->student->filiere->name }}
                                    </flux:text>
                                </div>
                            @else
                                <flux:badge size="sm" color="amber">
                                    Non renseignée
                                </flux:badge>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            @can('viewAny', \App\Models\User::class)
                <div class="space-y-3 border-t border-zinc-200 pt-5 dark:border-zinc-700">
                    <flux:heading size="sm">Compte</flux:heading>

                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                            <flux:description>Vérification e-mail</flux:description>
                            @if ($user->email_verified_at)
                                <flux:badge size="sm" color="green" icon="check-badge">Vérifié</flux:badge>
                            @else
                                <flux:badge size="sm" color="amber" icon="clock">Non vérifié</flux:badge>
                            @endif
                        </div>

                        <div class="rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                            <flux:description>Compte créé le</flux:description>
                            <flux:text variant="strong">
                                {{ $user->created_at?->format('d/m/Y à H:i') ?? '—' }}
                            </flux:text>
                        </div>
                    </dl>
                </div>
            @endcan
        </flux:card>

        <flux:card class="space-y-6 lg:col-span-2">
            <div class="flex items-center gap-3">
                <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                    <flux:icon.envelope class="size-5" />
                </div>

                <div class="space-y-0.5">
                    <flux:heading size="lg">Coordonnées</flux:heading>
                    <flux:text>Moyens de contact du compte.</flux:text>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex items-start gap-3 rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                        <flux:icon.envelope class="size-4" />
                    </div>

                    <div class="min-w-0 flex-1 space-y-1">
                        <flux:description>Adresse e-mail</flux:description>
                        <flux:text variant="strong" class="break-all">{{ $user->email }}</flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3 rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
                    <div class="flex size-9 shrink-0 items-center justify-center rounded-full bg-zinc-100 text-zinc-600 dark:bg-zinc-700 dark:text-zinc-300">
                        <flux:icon.phone class="size-4" />
                    </div>

                    <div class="min-w-0 flex-1 space-y-1">
                        <flux:description>Téléphone</flux:description>
                        <flux:text variant="strong">{{ $user->phone ?: '—' }}</flux:text>
                    </div>
                </div>
            </div>
        </flux:card>
    </div>

    @if (! $user->isStudent() && $user->email_verified_at === null)
        @can('create', \App\Models\UserInvitation::class)
            <flux:modal name="confirm-resend-invitation" class="max-w-md">
                <div class="space-y-6 text-left">
                    <div class="space-y-2">
                        <flux:heading size="lg" class="pr-8">
                            {{ $invitation ? 'Renvoyer l\'invitation' : 'Inviter cet utilisateur' }}
                        </flux:heading>

                        <flux:text>
                            @if ($invitation)
                                Un nouvel e-mail d'invitation sera envoyé à <strong>{{ $user->email }}</strong>.
                                L'ancien lien d'invitation deviendra inutilisable.
                            @else
                                Un e-mail d'invitation sera envoyé à <strong>{{ $user->email }}</strong>
                                pour lui permettre de définir son mot de passe.
                            @endif
                        </flux:text>
                    </div>

                    <div class="flex justify-end gap-2">
                        <flux:modal.close>
                            <flux:button type="button" variant="ghost">
                                Annuler
                            </flux:button>
                        </flux:modal.close>

                        <flux:button
                            type="button"
                            variant="primary"
                            icon="paper-airplane"
                            wire:click="resendInvitation"
                            wire:loading.attr="disabled"
                            wire:target="resendInvitation"
                        >
                            {{ $invitation ? 'Renvoyer' : 'Envoyer l\'invitation' }}
                        </flux:button>
                    </div>
                </div>
            </flux:modal>

            @if ($invitation)
                @can('revoke', $invitation)
                    <flux:modal name="confirm-revoke-invitation" class="max-w-md">
                        <div class="space-y-6 text-left">
                            <div class="space-y-2">
                                <flux:heading size="lg" class="pr-8">
                                    Révoquer l'invitation
                                </flux:heading>

                                <flux:text>
                                    Êtes-vous sûr de vouloir révoquer l'invitation de
                                    <strong>{{ $user->full_name }}</strong> ?
                                    Le lien d'activation deviendra inutilisable.
                                </flux:text>
                            </div>

                            <div class="flex justify-end gap-2">
                                <flux:modal.close>
                                    <flux:button type="button" variant="ghost">
                                        Annuler
                                    </flux:button>
                                </flux:modal.close>

                                <flux:button
                                    type="button"
                                    variant="danger"
                                    icon="x-circle"
                                    wire:click="revokeInvitation"
                                    wire:loading.attr="disabled"
                                    wire:target="revokeInvitation"
                                >
                                    Révoquer
                                </flux:button>
                            </div>
                        </div>
                    </flux:modal>
                @endcan
            @endif
        @endcan
    @endif
</div>
