<flux:modal name="confirm-logout" class="min-w-[22rem]">
    <div class="space-y-6">
        <div class="space-y-2">
            <flux:heading size="lg">Confirmer la déconnexion</flux:heading>
            <flux:text>Voulez-vous vraiment vous déconnecter de votre compte ?</flux:text>
        </div>

        <div class="flex justify-end gap-2">
            <flux:modal.close>
                <flux:button variant="ghost">Annuler</flux:button>
            </flux:modal.close>

            <form wire:submit="logout">
                <flux:button
                    type="submit"
                    variant="danger"
                    icon="arrow-right-start-on-rectangle"
                >
                    Me déconnecter
                </flux:button>
            </form>
        </div>
    </div>
</flux:modal>
