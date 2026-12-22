<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Modifier le club</flux:heading>
            <flux:text>Mettez à jour les informations de {{ $club->name }}.</flux:text>
        </div>

        <flux:button
            :href="route('clubs.show', $club)"
            variant="ghost"
            icon="arrow-left"
            wire:navigate
        >
            Retour au club
        </flux:button>
    </div>

    @can('update', $club)
        <livewire:clubs.edit-club-media :club="$club" />
        <livewire:clubs.edit-club-information :club="$club" />
        <livewire:clubs.edit-club-contact :club="$club" />
        <livewire:clubs.edit-club-social :club="$club" />
    @endcan
</div>
