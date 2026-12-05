<div class="flex min-h-screen items-center justify-center px-4 py-4 sm:px-6">
    <div class="w-full max-w-sm space-y-3">
        <div class="space-y-1 text-center">
            <flux:heading size="xl">
                Créer un compte
            </flux:heading>

            <flux:text>
                Renseignez vos informations pour créer votre compte.
            </flux:text>
        </div>

        <form wire:submit="register" class="space-y-3">
            <div>
                <flux:input
                    wire:model="form.first_name"
                    name="first_name"
                    type="text"
                    label="Prénom"
                    placeholder="Prénom"
                    autocomplete="given-name"
                    required
                />
                <flux:error name="form.first_name" />
            </div>

            <div>
                <flux:input
                    wire:model="form.last_name"
                    name="last_name"
                    type="text"
                    label="Nom"
                    placeholder="Nom"
                    autocomplete="family-name"
                    required
                />
                <flux:error name="form.last_name" />
            </div>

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
                    label="Mot de passe"
                    placeholder="Mot de passe"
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

            <flux:button type="submit" variant="primary" icon="user-plus" class="w-full">
                Créer un compte
            </flux:button>
        </form>

        <flux:text class="text-center">
            Vous avez déjà un compte ?
            <flux:link href="{{ route('login') }}" wire:navigate>
                Se connecter
            </flux:link>
        </flux:text>
    </div>
</div>
