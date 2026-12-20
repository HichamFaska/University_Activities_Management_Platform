<flux:card class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="lg">Informations de la salle</flux:heading>
        <flux:text>Renseignez les caractéristiques principales de la salle ou de l'espace.</flux:text>
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <flux:input
                wire:model="form.name"
                name="name"
                type="text"
                label="Nom de la salle"
                placeholder="Ex. Amphithéâtre 1"
                required
            />
            <flux:error name="form.name" />
        </div>

        <div>
            <flux:input
                wire:model="form.code"
                name="code"
                type="text"
                label="Code"
                placeholder="Ex. AMPHI-1"
            />
            <flux:error name="form.code" />
        </div>

        <div>
            <flux:field>
                <flux:label>Type de salle</flux:label>

                <flux:select wire:model="form.type" name="type" required>
                    @foreach ($types as $salleType)
                        <flux:select.option value="{{ $salleType->value }}">
                            {{ $salleType->label() }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:error name="form.type" />
            </flux:field>
        </div>

        <div>
            <flux:input
                wire:model="form.capacity"
                name="capacity"
                type="number"
                min="1"
                max="100000"
                label="Capacité (places)"
                placeholder="Ex. 120"
                required
            />
            <flux:error name="form.capacity" />
        </div>

        <div class="sm:col-span-2">
            <flux:input
                wire:model="form.location"
                name="location"
                type="text"
                label="Localisation"
                placeholder="Ex. Bâtiment A — Rez-de-chaussée"
            />
            <flux:error name="form.location" />
        </div>

        <div class="sm:col-span-2">
            <flux:textarea
                wire:model="form.description"
                name="description"
                label="Description et équipements"
                placeholder="Décrivez la salle et ses équipements (vidéoprojecteur, sonorisation, climatisation...)..."
                rows="4"
            />
            <flux:error name="form.description" />
        </div>
    </div>
</flux:card>

<flux:card class="space-y-4">
    <div class="space-y-1">
        <flux:heading size="lg">Disponibilité</flux:heading>
        <flux:text>Indiquez si cette salle peut actuellement être réservée.</flux:text>
    </div>

    <div>
        <flux:checkbox
            wire:model="form.is_available"
            label="Salle disponible pour les réservations"
            description="Décochez cette option si la salle est fermée ou en maintenance."
        />
        <flux:error name="form.is_available" />
    </div>
</flux:card>
