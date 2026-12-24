<div class="flex min-h-screen items-center justify-center px-4 py-4 sm:px-6">
    <div class="w-full max-w-sm space-y-3">
        @if ($invalid)
            <div class="space-y-1 text-center">
                <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-red-100 text-red-600 dark:bg-red-950 dark:text-red-300">
                    <flux:icon.exclamation-triangle class="size-6" />
                </div>
                <flux:heading size="xl">
                    Lien invalide ou expiré
                </flux:heading>

                <flux:text>
                    Ce lien d'invitation n'est plus valide. Contactez l'administration pour recevoir une nouvelle invitation.
                </flux:text>
            </div>

            <flux:button :href="route('login')" variant="primary" class="w-full" wire:navigate>
                Retour à la connexion
            </flux:button>
        @else
            <div class="space-y-1 text-center">
                <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-300">
                    <flux:icon.key class="size-6" />
                </div>
                <flux:heading size="xl">
                    Activer votre compte
                </flux:heading>

                <flux:text>
                    Définissez votre mot de passe pour activer le compte <strong>{{ $email }}</strong>.
                </flux:text>
            </div>

            <form wire:submit="accept" class="space-y-3">
                <div>
                    <flux:input
                        wire:model="form.password"
                        name="password"
                        type="password"
                        label="Nouveau mot de passe"
                        placeholder="Nouveau mot de passe"
                        autocomplete="new-password"
                        viewable
                        required
                    />
                    <flux:error name="form.password" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.password_confirmation"
                        name="password_confirmation"
                        type="password"
                        label="Confirmer le mot de passe"
                        placeholder="Confirmer le mot de passe"
                        autocomplete="new-password"
                        viewable
                        required
                    />
                    <flux:error name="form.password_confirmation" />
                </div>

                <flux:button type="submit" variant="primary" icon="check" class="w-full">
                    Activer mon compte
                </flux:button>
            </form>

            <flux:text class="text-center">
                <flux:link href="{{ route('login') }}" wire:navigate>
                    Retour à la connexion
                </flux:link>
            </flux:text>
        @endif
    </div>
</div>
