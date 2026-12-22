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
        <flux:heading size="xl">Modifier le poste</flux:heading>
        <flux:text>Mettez à jour le nom et la description de {{ $position->name }}.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations du poste</flux:heading>
                <flux:text>Le nom du poste doit rester unique.</flux:text>
            </div>

            <div class="space-y-4">
                <div>
                    <flux:input
                        wire:model="form.name"
                        name="name"
                        type="text"
                        label="Nom du poste"
                        required
                    />
                    <flux:error name="form.name" />
                </div>

                <div>
                    <flux:textarea
                        wire:model="form.description"
                        name="description"
                        label="Description"
                        rows="4"
                    />
                    <flux:error name="form.description" />
                </div>
            </div>
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('positions.index')"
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
