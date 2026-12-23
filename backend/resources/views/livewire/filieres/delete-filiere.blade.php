<div>
    @can('delete', $filiere)
        <flux:modal.trigger name="delete-filiere-{{ $filiere->id }}">
            <flux:button
                size="sm"
                variant="subtle"
                icon="trash"
                tooltip="Supprimer la filière"
                class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
            />
        </flux:modal.trigger>

        <flux:modal name="delete-filiere-{{ $filiere->id }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Supprimer la filière
                    </flux:heading>

                    <flux:text>
                        Voulez-vous vraiment supprimer la filière
                        <strong>{{ $filiere->name }}</strong> ?
                    </flux:text>
                </div>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">
                            Annuler
                        </flux:button>
                    </flux:modal.close>

                    <flux:button
                        variant="danger"
                        icon="trash"
                        wire:click="delete"
                        wire:loading.attr="disabled"
                        wire:target="delete"
                    >
                        Supprimer
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    @endcan
</div>
