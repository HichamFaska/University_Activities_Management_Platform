<div>
    @can('participate', $activity)
        @if($isRegistered)
            <flux:button wire:click="unregister" variant="danger" icon="user-minus">
                Se désinscrire
            </flux:button>
        @else
            <flux:button wire:click="register" variant="primary" icon="user-plus">
                S'inscrire à l'activité
            </flux:button>
        @endif
    @endcan
</div>
