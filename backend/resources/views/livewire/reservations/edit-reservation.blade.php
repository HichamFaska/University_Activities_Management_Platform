<div class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="xl">Modifier la réservation</flux:heading>
        <flux:text>Mettez à jour les informations de la réservation pour {{ $reservation->activity?->title }}.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations de la réservation</flux:heading>
                <flux:text>Choisissez la salle souhaitée et précisez le motif.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:field>
                        <flux:label>Salle</flux:label>

                        <flux:select wire:model="form.salle_id" name="salle_id" required>
                            <flux:select.option value="">Sélectionner une salle</flux:select.option>
                            @foreach ($salles as $salle)
                                <flux:select.option value="{{ $salle->id }}">
                                    {{ $salle->name }}
                                </flux:select.option>
                            @endforeach
                        </flux:select>

                        <flux:error name="form.salle_id" />
                    </flux:field>
                </div>

                <div>
                    <flux:input
                        wire:model="form.motif"
                        name="motif"
                        type="text"
                        label="Motif"
                        placeholder="Ex. Réunion hebdomadaire du club"
                    />
                    <flux:error name="form.motif" />
                </div>
            </div>
        </flux:card>

        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Créneau souhaité</flux:heading>
                <flux:text>Indiquez la date et l'heure de début et de fin de la réservation.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.start_at"
                        name="start_at"
                        type="datetime-local"
                        label="Début"
                        required
                    />
                    <flux:error name="form.start_at" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.end_at"
                        name="end_at"
                        type="datetime-local"
                        label="Fin"
                        required
                    />
                    <flux:error name="form.end_at" />
                </div>
            </div>
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('activities.show', $reservation->activity)"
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
