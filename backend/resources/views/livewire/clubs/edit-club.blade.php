<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        @can('viewAny', \App\Models\Club::class)
            <flux:breadcrumbs.item :href="route('clubs.index')" wire:navigate>
                Clubs
            </flux:breadcrumbs.item>
        @endcan
        @can('view', $club)
            <flux:breadcrumbs.item :href="route('clubs.show', $club)" wire:navigate>
                {{ $club->name }}
            </flux:breadcrumbs.item>
        @else
            <flux:breadcrumbs.item>
                {{ $club->name }}
            </flux:breadcrumbs.item>
        @endcan
        <flux:breadcrumbs.item>
            Modifier le club
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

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
        <livewire:clubs.edit-club-parrain :club="$club" />
        <livewire:clubs.edit-club-information :club="$club" />
        <livewire:clubs.edit-club-contact :club="$club" />
        <livewire:clubs.edit-club-social :club="$club" />
    @endcan
</div>
