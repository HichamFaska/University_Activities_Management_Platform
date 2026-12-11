<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Modifier l'utilisateur</flux:heading>
            <flux:text>Mettez à jour les informations du compte de {{ $user->full_name }}.</flux:text>
        </div>

        <flux:button
            :href="route('users.show', $user)"
            variant="ghost"
            icon="arrow-left"
            wire:navigate
        >
            Retour à la fiche
        </flux:button>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations personnelles</flux:heading>
                <flux:text>Modifiez le nom, l'adresse e-mail et le téléphone.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.first_name"
                        name="first_name"
                        type="text"
                        label="Prénom"
                        autocomplete="given-name"
                        required
                    />
                    <flux:error name="form.first_name" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.last_name"
                        name="last_name"
                        type="text"
                        label="Nom"
                        autocomplete="family-name"
                        required
                    />
                    <flux:error name="form.last_name" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.email"
                        name="email"
                        type="email"
                        label="Adresse e-mail"
                        placeholder="email@exemple.com"
                        autocomplete="email"
                        required
                    />
                    <flux:error name="form.email" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.phone"
                        name="phone"
                        type="tel"
                        label="Téléphone"
                        placeholder="+33 1 23 45 67 89"
                        autocomplete="tel"
                    />
                    <flux:error name="form.phone" />
                </div>
            </div>
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('users.show', $user)"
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
                Enregistrer les informations
            </flux:button>
        </div>
    </form>
</div>
