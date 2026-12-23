<div>
    @can('create', \App\Models\Filiere::class)
        <flux:modal.trigger name="create-filiere">
            <flux:button
                variant="primary"
                icon="plus"
            >
                Créer une filière
            </flux:button>
        </flux:modal.trigger>
    @endcan

    <flux:modal name="create-filiere" class="md:w-[500px]">

        <form wire:submit="save" class="space-y-6" novalidate>

            <div>
                <flux:heading size="lg">
                    Ajouter une filière
                </flux:heading>

                <flux:text class="mt-2">
                    Renseignez les informations de la nouvelle filière.
                </flux:text>
            </div>

            <flux:field>
                <flux:label>Nom de la filière</flux:label>

                <flux:input
                    wire:model="form.name"
                    placeholder="Saisissez le nom de la filière"
                    required
                />

                <flux:error name="form.name" />
            </flux:field>

            <flux:field>
                <flux:label>Code de la filière</flux:label>

                <flux:input
                    wire:model="form.code"
                    placeholder="Saisissez le code de la filière"
                    required
                />

                <flux:error name="form.code" />
            </flux:field>

            <flux:field>
                <flux:label>Description de la filière</flux:label>

                <flux:textarea
                    wire:model="form.description"
                    placeholder="Saisissez la description de la filière"
                    rows="4"
                />

                <flux:error name="form.description" />
            </flux:field>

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
                    icon="plus"
                    wire:loading.attr="disabled"
                >
                    Ajouter
                </flux:button>

            </div>

        </form>

    </flux:modal>
</div>
