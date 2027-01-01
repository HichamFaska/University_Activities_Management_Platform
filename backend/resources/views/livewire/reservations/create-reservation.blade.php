<div class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="xl">Créer une réservation</flux:heading>
        <flux:text>Déposez une demande de réservation d'un emplacement pour une activité.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations de la réservation</flux:heading>
                <flux:text>Choisissez l'activité concernée et la salle souhaitée.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:field>
                        <flux:label>Activité</flux:label>

                        <flux:select wire:model="form.activity_id" name="activity_id" required>
                            <flux:select.option value="">Sélectionner une activité</flux:select.option>
                            @foreach ($activities as $activity)
                                <flux:select.option value="{{ $activity->id }}">
                                    {{ $activity->title }}
                                </flux:select.option>
                            @endforeach
                        </flux:select>

                        <flux:error name="form.activity_id" />
                    </flux:field>
                </div>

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

                <div class="sm:col-span-2">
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
                :href="$selectedActivity ? route('activities.show', $selectedActivity) : route('dashboard')"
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
                Envoyer la demande
            </flux:button>
        </div>
    </form>
</div>
