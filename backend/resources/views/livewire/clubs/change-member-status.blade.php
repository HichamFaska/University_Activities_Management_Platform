<div>
@can('changeMemberStatus', [$club, $user])
    <flux:modal.trigger name="change-member-status-{{ $club->id }}-{{ $user->id }}">
        <flux:button
            size="sm"
            variant="subtle"
            icon="arrow-path"
            tooltip="Modifier le statut"
        />
    </flux:modal.trigger>

    <flux:modal name="change-member-status-{{ $club->id }}-{{ $user->id }}" class="max-w-md">
        <form wire:submit="updateStatus" class="space-y-6 text-left">
            <div class="space-y-2">
                <flux:heading size="lg" class="pr-8">
                    Modifier le statut
                </flux:heading>

                <flux:text>
                    Choisissez le nouveau statut de <strong>{{ $user->full_name }}</strong>
                    dans le club <strong>{{ $club->name }}</strong>.
                </flux:text>
            </div>

            <flux:field>
                <flux:label>Statut</flux:label>

                <flux:select wire:model="status">
                    @foreach ($statuses as $memberStatus)
                        <flux:select.option :value="$memberStatus->value">
                            {{ $memberStatus->label() }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:error name="status" />
            </flux:field>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">
                        Annuler
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    type="submit"
                    variant="primary"
                    icon="check"
                    wire:loading.attr="disabled"
                    wire:target="updateStatus"
                >
                    Enregistrer
                </flux:button>
            </div>
        </form>
    </flux:modal>
@endcan
</div>
