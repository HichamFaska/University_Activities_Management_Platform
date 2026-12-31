<div>
    @can('cancel', $reservation)
        <flux:modal.trigger name="cancel-reservation-{{ $reservation->id }}">
            <flux:button
                size="sm"
                variant="subtle"
                icon="x-circle"
                tooltip="Annuler la réservation"
                class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
            />
        </flux:modal.trigger>

        @teleport('body')
            <flux:modal name="cancel-reservation-{{ $reservation->id }}" class="max-w-md">
                <div class="space-y-6 text-left">
                    <div class="space-y-2">
                        <flux:heading size="lg" class="pr-8">
                            Annuler la réservation
                        </flux:heading>

                        <flux:text>
                            Êtes-vous sûr de vouloir annuler cette réservation ?
                        </flux:text>
                    </div>

                    <div class="flex justify-end gap-2">
                        <flux:modal.close>
                            <flux:button variant="ghost">
                                Retour
                            </flux:button>
                        </flux:modal.close>

                        <flux:button
                            variant="danger"
                            icon="x-circle"
                            wire:click="cancel"
                            wire:loading.attr="disabled"
                            wire:target="cancel"
                        >
                            Annuler la réservation
                        </flux:button>
                    </div>
                </div>
            </flux:modal>
        @endteleport
    @endcan
</div>
