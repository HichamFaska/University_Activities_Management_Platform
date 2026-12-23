<div>
    @can('delete', $salle)
    <flux:modal.trigger name="delete-salle-{{ $salle->id }}">
        @if ($inMenu)
            <flux:menu.item variant="danger" icon="trash">
                Supprimer
            </flux:menu.item>
        @elseif ($showLabel)
            <flux:button
                variant="danger"
                icon="trash"
            >
                Supprimer
            </flux:button>
        @else
            <flux:button
                size="sm"
                variant="subtle"
                icon="trash"
                tooltip="Supprimer la salle"
                class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
            />
        @endif
    </flux:modal.trigger>

    @teleport('body')
        <flux:modal name="delete-salle-{{ $salle->id }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Supprimer la salle
                    </flux:heading>

                    <flux:text>
                        Êtes-vous sûr de vouloir supprimer la salle <strong>{{ $salle->name }}</strong> ?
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
