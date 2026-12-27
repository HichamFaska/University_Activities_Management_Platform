<div>
@can('delete', $position)
    <flux:modal.trigger name="delete-position-{{ $position->id }}">
        <flux:menu.item variant="danger" icon="trash">
            Supprimer le poste
        </flux:menu.item>
    </flux:modal.trigger>

    @teleport('body')
        <flux:modal name="delete-position-{{ $position->id }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Supprimer le poste
                    </flux:heading>

                    <flux:text>
                        Êtes-vous sûr de vouloir supprimer le poste
                        <strong>{{ $position->name }}</strong> ?
                        <br> Les permissions associées seront également supprimées. Un poste occupé dans un mandat ne peut pas être supprimé.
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
    @endteleport
@endcan
</div>
