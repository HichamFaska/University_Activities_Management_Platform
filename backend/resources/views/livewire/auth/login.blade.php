<div class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-6">
    <div class="w-full max-w-sm space-y-4">
        <div class="space-y-1 text-center">
            <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-indigo-100 text-indigo-600 dark:bg-indigo-950 dark:text-indigo-300">
                <flux:icon.lock-closed class="size-6" />
            </div>
            <flux:heading size="xl">
                Connectez-vous à votre compte
            </flux:heading>

            <flux:text>
                Saisissez votre adresse e-mail et votre mot de passe pour vous connecter.
            </flux:text>
        </div>

        <form wire:submit="login" class="space-y-4">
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

            <flux:input
                wire:model="form.password"
                name="password"
                type="password"
                label="Mot de passe"
                placeholder="Mot de passe"
                autocomplete="current-password"
                viewable
                required
            />
            <flux:error name="form.password" />

            <div class="text-right">
                <flux:link href="{{ route('password.request') }}" wire:navigate>
                    Mot de passe oublié ?
                </flux:link>
            </div>

            <flux:checkbox
                wire:model="form.remember"
                name="remember"
                label="Se souvenir de moi"
            />

            <flux:button type="submit" variant="primary" icon="arrow-right" class="w-full">
                Se connecter
            </flux:button>
        </form>

        <flux:text class="text-center">
            Pas encore de compte ?
            <flux:link href="{{ route('register') }}" wire:navigate>
                S'inscrire
            </flux:link>
        </flux:text>
    </div>
</div>
