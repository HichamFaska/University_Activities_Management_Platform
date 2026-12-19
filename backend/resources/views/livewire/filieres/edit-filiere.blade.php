<div>
    <flux:modal name="edit-filiere" class="md:w-[500px]">

        <form wire:submit="save" class="space-y-6">

            <div>
                <flux:heading size="lg">
                    Modifier une filière
                </flux:heading>

                <flux:text class="mt-2">
                    Modifiez les informations de la filière.
                </flux:text>
            </div>

            <flux:input
                wire:model="form.name"
                label="Nom de la filière"
                placeholder="Saisissez le nom de la filière"
                required
            />

            <flux:input
                wire:model="form.code"
                label="Code de la filière"
                placeholder=""Saisissez le code de la filière
                required
            />

            <div class="flex justify-end gap-3">

                <flux:modal.close>
                    <flux:button
                        type="button"
                        variant="ghost"
                    >
                        Annuler
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    type="submit"
                    variant="primary"
                    icon="check"
                    wire:loading.attr="disabled"
                >
                    Enregistrer les modifications
                </flux:button>

            </div>

        </form>

    </flux:modal>
</div>
