<div class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="xl">Permissions du poste</flux:heading>
        <flux:text>Gérez les permissions attribuées au poste {{ $position->name }}.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        @include('livewire.positions.partials.permissions-fields', ['permissions' => $permissions])

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('positions.index')"
                variant="ghost"
                wire:navigate
            >
                Retour à la liste
            </flux:button>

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
    </form>
</div>
