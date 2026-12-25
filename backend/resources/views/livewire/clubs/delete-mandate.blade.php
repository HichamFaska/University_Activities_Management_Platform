<div>
@can('deleteMandate', $mandate->club)
    <flux:modal.trigger name="delete-mandate-{{ $mandate->id }}">
        <flux:button
            size="sm"
            variant="subtle"
            icon="trash"
            tooltip="Supprimer le mandat"
            class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
        />
    </flux:modal.trigger>

    <flux:modal name="delete-mandate-{{ $mandate->id }}" class="max-w-md">
        <div class="space-y-6 text-left">
            <div class="space-y-2">
                <flux:heading size="lg" class="pr-8">
                    Supprimer le mandat
                </flux:heading>

                <flux:text>
                    Voulez-vous vraiment supprimer le mandat de
                    <strong>{{ $mandate->user->full_name }}</strong>
                    au poste de <strong>{{ $mandate->position->name }}</strong> ?
                </flux:text>

                <flux:text>
                    Cette action supprime définitivement l’historique du mandat,
                    mais n’affecte pas l’adhésion de la personne au club.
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
