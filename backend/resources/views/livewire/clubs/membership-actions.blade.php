<div class="flex items-center gap-1">
    @can('approveMembership', $club)
        <flux:button
            size="sm"
            variant="subtle"
            icon="check"
            tooltip="Accepter la demande"
            class="text-green-600! hover:text-green-700! dark:text-green-400! dark:hover:text-green-300!"
            wire:click="approve"
            wire:loading.attr="disabled"
            wire:target="approve"
        />
    @endcan

    @can('rejectMembership', $club)
        <flux:modal.trigger name="reject-membership-{{ $club->id }}-{{ $user->id }}">
            <flux:button
                size="sm"
                variant="subtle"
                icon="x-mark"
                tooltip="Refuser la demande"
                class="text-red-600! hover:text-red-700! dark:text-red-400! dark:hover:text-red-300!"
            />
        </flux:modal.trigger>

        <flux:modal name="reject-membership-{{ $club->id }}-{{ $user->id }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Refuser la demande
                    </flux:heading>

                    <flux:text>
                        Voulez-vous vraiment refuser la demande d’adhésion de
                        <strong>{{ $user->full_name }}</strong>
                        au club <strong>{{ $club->name }}</strong> ?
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
                        icon="x-mark"
                        wire:click="reject"
                        wire:loading.attr="disabled"
                        wire:target="reject"
                    >
                        Refuser
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    @endcan
</div>
