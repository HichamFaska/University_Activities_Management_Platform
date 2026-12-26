<div>
@can('removeMember', [$club, $user])
    <flux:modal.trigger name="delete-member-{{ $club->id }}-{{ $user->id }}">
        <flux:button
            size="sm"
            variant="subtle"
            icon="user-minus"
            tooltip="Retirer le membre du club"
            class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
        />
    </flux:modal.trigger>

    <flux:modal name="delete-member-{{ $club->id }}-{{ $user->id }}" class="max-w-md">
        <div class="space-y-6 text-left">
            <div class="space-y-2">
                <flux:heading size="lg" class="pr-8">
                    Retirer le membre
                </flux:heading>

                <flux:text>
                    Voulez-vous vraiment retirer <strong>{{ $user->full_name }}</strong>
                    du club <strong>{{ $club->name }}</strong> ?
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
                    icon="user-minus"
                    wire:click="delete"
                    wire:loading.attr="disabled"
                    wire:target="delete"
                >
                    Retirer
                </flux:button>
            </div>
        </div>
    </flux:modal>
@endcan
</div>
