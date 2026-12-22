<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('roles.index')" wire:navigate>
            Rôles et permissions
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            {{ $role->name }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="space-y-1">
        <flux:heading size="xl">Modifier le rôle</flux:heading>
        <flux:text>Mettez à jour le nom et la description de {{ $role->name }}.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations du rôle</flux:heading>
                <flux:text>Le nom du rôle doit rester unique.</flux:text>
            </div>

            <div class="space-y-4">
                <div>
                    <flux:input
                        wire:model="form.name"
                        name="name"
                        type="text"
                        label="Nom du rôle"
                        placeholder="Ex. Administrateur"
                        required
                    />
                    <flux:error name="form.name" />
                </div>

                <div>
                    <flux:textarea
                        wire:model="form.description"
                        name="description"
                        label="Description"
                        placeholder="Décrivez les responsabilités de ce rôle..."
                        rows="4"
                    />
                    <flux:error name="form.description" />
                </div>
            </div>
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('roles.index')"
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
