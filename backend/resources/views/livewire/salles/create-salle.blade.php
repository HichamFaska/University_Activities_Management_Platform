<div class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="xl">Créer une salle</flux:heading>
        <flux:text>Ajoutez une nouvelle salle ou un espace réservable à la plateforme.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        @include('livewire.salles.partials.salle-fields', ['types' => $types])

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('salles.index')"
                variant="ghost"
                wire:navigate
            >
                Annuler
            </flux:button>

            <flux:button
                type="submit"
                variant="primary"
                icon="plus"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                Créer la salle
            </flux:button>
        </div>
    </form>
</div>
