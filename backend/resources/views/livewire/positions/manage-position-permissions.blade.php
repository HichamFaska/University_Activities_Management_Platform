<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('positions.index')" wire:navigate>
            Postes
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            {{ $position->name }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="space-y-1">
        <flux:heading size="xl">Permissions du poste</flux:heading>
        <flux:text>Gérez les permissions attribuées au poste {{ $position->name }}.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        @include('livewire.positions.partials.permissions-fields', ['permissions' => $permissions])

        @can('assignPermissions', $position)
            <div class="flex justify-end gap-2">
                <flux:button
                    type="submit"
                    variant="primary"
                    icon="check"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >
                    Enregistrer les permissions
                </flux:button>
            </div>
        @endcan
    </form>
</div>
