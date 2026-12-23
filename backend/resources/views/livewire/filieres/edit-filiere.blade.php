<div>
    <flux:modal name="edit-filiere" class="md:w-[500px]">

        <form wire:submit="save" class="space-y-6" novalidate>

            <div>
                <flux:heading size="lg">
                    Modifier une filière
                </flux:heading>

                <flux:text class="mt-2">
                    Modifiez les informations de la filière.
                </flux:text>
            </div>

            {{-- Nom de la filière --}}
            <flux:field>
                <flux:label>Nom de la filière</flux:label>

                <flux:input
                    wire:model="form.name"
                    placeholder="Saisissez le nom de la filière"
                    required
                />

                <flux:error name="form.name" />
            </flux:field>

            {{-- Code de la filière --}}
            <flux:field>
                <flux:label>Code de la filière</flux:label>

                <flux:input
                    wire:model="form.code"
                    placeholder="Saisissez le code de la filière"
                    required
                />

                <flux:error name="form.code" />
            </flux:field>

            {{-- Description de la filière --}}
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
                    icon="check"
                    wire:loading.attr="disabled"
                >
                    Enregistrer les modifications
                </flux:button>

            </div>

        </form>

    </flux:modal>
</div>
