<div class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-6">
    <div class="w-full max-w-sm space-y-4">
        <div class="space-y-1 text-center">
            <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-950 dark:text-amber-300">
                <flux:icon.envelope class="size-6" />
            </div>
            <flux:heading size="xl">
                Mot de passe oublié ?
            </flux:heading>

            <flux:text>
                Saisissez votre adresse e-mail pour recevoir un lien de réinitialisation.
            </flux:text>
        </div>

        <form wire:submit="sendResetLink" class="space-y-4">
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

            <flux:button type="submit" variant="primary" icon="paper-airplane" class="w-full">
                Envoyer le lien de réinitialisation
            </flux:button>
        </form>

        <flux:text class="text-center">
            <flux:link href="{{ route('login') }}" wire:navigate>
                Retour à la connexion
            </flux:link>
        </flux:text>
    </div>
</div>
