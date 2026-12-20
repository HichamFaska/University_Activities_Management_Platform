<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Modifier l'activité</flux:heading>
            <flux:text>Mettez à jour les informations de {{ $activity->title }}.</flux:text>
        </div>

        <flux:button
            :href="route('activities.show', $activity)"
            variant="ghost"
            icon="arrow-left"
            wire:navigate
        >
            Retour à l'activité
        </flux:button>
    </div>

    <form wire:submit="save" class="space-y-6">
        {{-- Cover --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Image de couverture</flux:heading>
                <flux:text>Elle sera affichée en tête de la publication de l'activité.</flux:text>
            </div>

            <flux:field>
                <flux:label>Couverture</flux:label>

                <x-file-dropzone
                    name="form.cover"
                    accept="image/jpeg,image/png,image/webp"
                    :preview="$form->cover && $form->cover->isPreviewable() ? $form->cover->temporaryUrl() : $activity->cover_url"
                    alt="Aperçu de l'image de couverture"
                    hint="JPG, PNG ou WebP — 4 Mo maximum."
                />

                <flux:error name="form.cover" />
            </flux:field>
        </flux:card>

        {{-- General information --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations générales</flux:heading>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <flux:input
                        wire:model="form.title"
                        name="title"
                        type="text"
                        label="Titre de l'activité"
                        placeholder="Ex. Tournoi inter-clubs"
                        required
                    />
                    <flux:error name="form.title" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.capacity"
                        name="capacity"
                        type="number"
                        min="1"
                        label="Capacité"
                        placeholder="Ex. 50"
                    />
                    <flux:error name="form.capacity" />
                </div>

                <div class="sm:col-span-3">
                    <flux:textarea
                        wire:model="form.description"
                        name="description"
                        label="Description"
                        placeholder="Décrivez l'activité, ses objectifs et son déroulement..."
                        rows="4"
                    />
                    <flux:error name="form.description" />
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.start_at"
                        name="start_at"
                        type="datetime-local"
                        label="Début de l'activité"
                        required
                    />
                    <flux:error name="form.start_at" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.end_at"
                        name="end_at"
                        type="datetime-local"
                        label="Fin de l'activité"
                    />
                    <flux:error name="form.end_at" />
                </div>
            </div>
        </flux:card>

        {{-- Registrations --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Inscriptions</flux:heading>
                <flux:text>Définissez la période pendant laquelle les participants peuvent s'inscrire.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.registration_starts_at"
                        name="registration_starts_at"
                        type="datetime-local"
                        label="Début des inscriptions"
                    />
                    <flux:error name="form.registration_starts_at" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.registration_ends_at"
                        name="registration_ends_at"
                        type="datetime-local"
                        label="Fin des inscriptions"
                    />
                    <flux:error name="form.registration_ends_at" />
                </div>
            </div>
        </flux:card>

        {{-- Clubs --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Clubs organisateurs</flux:heading>
                <flux:text>Une activité peut être organisée par un ou plusieurs clubs.</flux:text>
            </div>

            @if ($clubs->isEmpty())
                <flux:text variant="subtle">Aucun club disponible pour le moment.</flux:text>
            @else
                <flux:checkbox.group wire:model="form.club_ids" label="Clubs">
                    @foreach ($clubs as $club)
                        <flux:checkbox
                            value="{{ $club->id }}"
                            label="{{ $club->name }}"
                        />
                    @endforeach
                </flux:checkbox.group>
                <flux:error name="form.club_ids" />
                <flux:error name="form.club_ids.*" />
            @endif
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('activities.show', $activity)"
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
