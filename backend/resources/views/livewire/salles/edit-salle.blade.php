<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Modifier la salle</flux:heading>
            <flux:text>Mettez à jour les informations de {{ $salle->name }}.</flux:text>
        </div>

        <flux:button
            :href="route('salles.show', $salle)"
            variant="ghost"
            icon="arrow-left"
            wire:navigate
        >
            Retour à la salle
        </flux:button>
    </div>

    <form wire:submit="save" class="space-y-6">
        @include('livewire.salles.partials.salle-fields', ['types' => $types])

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('salles.show', $salle)"
                variant="ghost"
                wire:navigate
            >
                Annuler
            </flux:button>

            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                Enregistrer les modifications
            </flux:button>
        </div>
    </form>
</div>
