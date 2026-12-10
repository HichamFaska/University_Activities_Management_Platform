<flux:card class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="lg">Adresse e-mail</flux:heading>
        <flux:text>Modifiez votre adresse e-mail. Pour des raisons de sécurité, votre mot de passe actuel est requis et la nouvelle adresse devra être confirmée.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-4">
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

        <div class="flex justify-end">
            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                Mettre à jour l'adresse e-mail
            </flux:button>
        </div>
    </form>
</flux:card>
