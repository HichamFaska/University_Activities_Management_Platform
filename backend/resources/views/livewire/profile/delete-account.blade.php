<div>
    <flux:card class="space-y-4 border-red-200 dark:border-red-900">
        <div class="space-y-1">
            <flux:heading size="lg">Supprimer le compte</flux:heading>
            <flux:text>
                La suppression désactive votre compte et retire vos données personnelles. Cette action est définitive.
            </flux:text>
        </div>

        <div>
            <flux:modal.trigger name="delete-account">
                <flux:button variant="danger" icon="trash">
                    Supprimer mon compte
                </flux:button>
            </flux:modal.trigger>
        </div>
    </flux:card>

    <flux:modal name="delete-account" class="min-w-[22rem]">
        <form wire:submit="delete" class="space-y-6">
            <div class="space-y-2">
                <flux:heading size="lg">Confirmer la suppression</flux:heading>
                <flux:text>
                    Saisissez votre mot de passe pour confirmer la suppression définitive de votre compte.
                </flux:text>
            </div>

            <div>
                <flux:input
                    wire:model="password"
                    name="password"
                    type="password"
                    label="Mot de passe"
                    autocomplete="current-password"
                    viewable
                    required
                />
            </div>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost" type="button">
                        Annuler
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    type="submit"
                    variant="danger"
                    icon="trash"
                    wire:loading.attr="disabled"
                    wire:target="delete"
                >
                    Supprimer définitivement
                </flux:button>
            </div>
        </form>
    </flux:modal>
</div>
