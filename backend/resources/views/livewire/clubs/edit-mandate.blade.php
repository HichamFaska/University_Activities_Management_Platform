<div>
@can('updateMandate', $mandate->club)
    <flux:modal.trigger name="edit-mandate-{{ $mandate->id }}">
        <flux:button
            size="sm"
            variant="subtle"
            icon="pencil-square"
            tooltip="Modifier le mandat"
        />
    </flux:modal.trigger>

    <flux:modal name="edit-mandate-{{ $mandate->id }}" class="max-w-lg">
        <form wire:submit="save" class="space-y-6 text-left">
            <div class="space-y-2">
                <flux:heading size="lg" class="pr-8">
                    Modifier le mandat
                </flux:heading>

                <flux:text>
                    Modifiez le poste et les dates du mandat de
                    <strong>{{ $mandate->user->full_name }}</strong>.
                </flux:text>
            </div>

            <flux:field>
                <flux:label>Poste</flux:label>

                <flux:select wire:model="form.positionId" placeholder="Choisir un poste">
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
                    Enregistrer
                </flux:button>
            </div>
        </form>
    </flux:modal>
@endcan
</div>
