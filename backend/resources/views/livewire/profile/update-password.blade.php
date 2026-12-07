<flux:card class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="lg">Changer le mot de passe</flux:heading>
        <flux:text>Utilisez un mot de passe long et unique pour sécuriser votre compte.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-4">
        <div>
            <flux:input
                wire:model="form.current_password"
                name="current_password"
                type="password"
                label="Mot de passe actuel"
                autocomplete="current-password"
                viewable
                required
            />
            <flux:error name="form.current_password" />
        </div>

        <div>
            <flux:input
                wire:model="form.password"
                name="password"
                type="password"
                label="Nouveau mot de passe"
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
                label="Confirmer le nouveau mot de passe"
                autocomplete="new-password"
                viewable
                required
            />
            <flux:error name="form.password_confirmation" />
        </div>

        <div class="flex justify-end">
            <flux:button
                type="submit"
                variant="primary"
                icon="key"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                Mettre à jour le mot de passe
            </flux:button>
        </div>
    </form>
</flux:card>
