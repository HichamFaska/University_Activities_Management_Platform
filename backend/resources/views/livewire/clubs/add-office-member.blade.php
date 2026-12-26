<div>
@can('createMandate', $club)
    <flux:modal.trigger name="add-office-member-{{ $club->id }}">
        <flux:button
            variant="primary"
            icon="user-plus"
        >
            Ajouter un membre du bureau
        </flux:button>
    </flux:modal.trigger>

    <flux:modal name="add-office-member-{{ $club->id }}" class="max-w-lg">
        <form wire:submit="save" class="space-y-6 text-left">
            <div class="space-y-2">
                <flux:heading size="lg" class="pr-8">
                    Ajouter un membre du bureau
                </flux:heading>

                <flux:text>
                    Choisissez un membre actif du club et le poste qu’il occupera.
                </flux:text>
            </div>

            <x-clubs.user-selector
                :selected="$selectedMember"
                :candidates="$candidates"
                search-model="form.userSearch"
                select-action="selectMember"
                clear-action="clearMember"
                error-name="form.userId"
                label="Membre"
                list-key-prefix="member-candidate"
            />

            <flux:field>
                <flux:label>Poste</flux:label>

                <flux:select wire:model="form.positionId">
                    <flux:select.option value="" class="placeholder">Choisir un poste</flux:select.option>
                    @foreach ($positions as $position)
                        <flux:select.option :value="$position->id">
                            {{ $position->name }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:error name="form.positionId" />
            </flux:field>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:field>
                    <flux:label>Date de début</flux:label>

                    <flux:input
                        type="date"
                        wire:model="form.start_at"
                        max="{{ today()->toDateString() }}"
                    />

                    <flux:error name="form.start_at" />
                </flux:field>

                <flux:field>
                    <flux:label>Date de fin</flux:label>

                    <flux:input
                        type="date"
                        wire:model="form.end_at"
                        min="{{ today()->toDateString() }}"
                    />

                    <flux:error name="form.end_at" />
                </flux:field>
            </div>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button type="button" variant="ghost">
                        Annuler
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    type="submit"
                    variant="primary"
                    icon="check"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >
                    Ajouter au bureau
                </flux:button>
            </div>
        </form>
    </flux:modal>
@endcan
</div>
