<div>
    @if ($membershipStatus === \App\Enums\MemberStatus::ACTIVE)
        <flux:badge color="green" icon="check-circle" class="rounded-full!">
            Membre
        </flux:badge>
    @elseif ($membershipStatus === \App\Enums\MemberStatus::PENDING)
        <flux:badge color="amber" icon="clock" class="rounded-full!">
            Demande en attente
        </flux:badge>
    @else
        @can('requestMembership', $club)
            <flux:modal.trigger name="request-membership-{{ $club->id }}">
                <flux:button
                    icon="user-plus"
                    class="rounded-md! border-0! bg-zinc-900! text-white! shadow-none! hover:bg-zinc-800! dark:bg-zinc-900! dark:text-white! dark:hover:bg-zinc-800!"
                >
                    Adhérer
                </flux:button>
            </flux:modal.trigger>

            <flux:modal name="request-membership-{{ $club->id }}" class="max-w-md">
                <div class="space-y-6 text-left">
                    <div class="space-y-2">
                        <flux:heading size="lg" class="pr-8">
                            Demander à adhérer
                        </flux:heading>

                        <flux:text>
                            Voulez-vous vraiment envoyer une demande d’adhésion au club
                            <strong>{{ $club->name }}</strong> ?
                        </flux:text>
                    </div>

                    <div class="flex justify-end gap-2">
                        <flux:modal.close>
                            <flux:button variant="ghost">
                                Annuler
                            </flux:button>
                        </flux:modal.close>

                        <flux:button
                            variant="primary"
                            icon="user-plus"
                            wire:click="request"
                            wire:loading.attr="disabled"
                            wire:target="request"
                        >
                            Envoyer la demande
                        </flux:button>
                    </div>
                </div>
            </flux:modal>
        @endcan
    @endif
</div>
