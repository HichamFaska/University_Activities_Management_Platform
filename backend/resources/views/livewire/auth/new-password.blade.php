<div class="flex min-h-screen items-center justify-center px-4 py-4 sm:px-6">
    <div class="w-full max-w-sm space-y-3">
        <div class="space-y-1 text-center">
            <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-violet-100 text-violet-600 dark:bg-violet-950 dark:text-violet-300">
                <flux:icon.key class="size-6" />
            </div>
            <flux:heading size="xl">
                Créer un nouveau mot de passe
            </flux:heading>

            <flux:text>
                Choisissez et confirmez votre nouveau mot de passe.
            </flux:text>
        </div>

        <form wire:submit="resetPassword" class="space-y-3">
            <div>
                <flux:input
                    wire:model="form.email"
                    name="email"
                    type="email"
                    label="Adresse e-mail"
                    placeholder="email@exemple.com"
                    autocomplete="email"
                    required
                />
                <flux:error name="form.email" />
            </div>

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

            <flux:button type="submit" variant="primary" icon="arrow-path" class="w-full">
                Réinitialiser le mot de passe
            </flux:button>
        </form>

        <flux:text class="text-center">
            <flux:link href="{{ route('login') }}" wire:navigate>
                Retour à la connexion
            </flux:link>
        </flux:text>
    </div>
</div>
