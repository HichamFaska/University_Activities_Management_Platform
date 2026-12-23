<div>
    @can('delete', $activity)
    <flux:modal.trigger name="delete-activity-{{ $activity->id }}">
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
                tooltip="Supprimer l'activité"
                class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
            />
        @endif
    </flux:modal.trigger>

    @teleport('body')
        <flux:modal name="delete-activity-{{ $activity->id }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Supprimer l'activité
                    </flux:heading>

                    <flux:text>
                        Êtes-vous sûr de vouloir supprimer l'activité <strong>{{ $activity->title }}</strong> ?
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
