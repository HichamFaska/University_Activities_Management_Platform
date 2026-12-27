<div>
@can($user->is_active ? 'block' : 'unblock', $user)
    <flux:modal.trigger name="toggle-user-status-{{ $user->uuid }}">
        <flux:menu.item
            :icon="$user->is_active ? 'lock-closed' : 'lock-open'"
            :variant="$user->is_active ? 'danger' : 'default'"
        >
            {{ $user->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
        </flux:menu.item>
    </flux:modal.trigger>

    @teleport('body')
        <flux:modal name="toggle-user-status-{{ $user->uuid }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        {{ $user->is_active ? 'Désactiver le compte' : 'Activer le compte' }}
                    </flux:heading>

                    <flux:text>
                        Êtes-vous sûr de vouloir
                        {{ $user->is_active ? 'désactiver' : 'activer' }} le compte de
                        <strong>{{ $user->full_name }}</strong> ?
                    </flux:text>
                </div>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">
                            Annuler
                        </flux:button>
                    </flux:modal.close>

                    <flux:button
                        :variant="$user->is_active ? 'danger' : 'primary'"
                        :icon="$user->is_active ? 'lock-closed' : 'lock-open'"
                        wire:click="toggle"
                        wire:loading.attr="disabled"
                        wire:target="toggle"
                    >
                        {{ $user->is_active ? 'Désactiver' : 'Activer' }}
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    @endteleport
@endcan
</div>
