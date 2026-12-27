<div>
@can('assignRoles', $user)
    <flux:modal.trigger name="change-user-role-{{ $user->uuid }}">
        <flux:menu.item icon="shield-check">
            Changer le rôle
        </flux:menu.item>
    </flux:modal.trigger>

    @teleport('body')
        <flux:modal name="change-user-role-{{ $user->uuid }}" class="max-w-md">
            <form wire:submit="confirm" class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Changer le rôle
                    </flux:heading>

                    <flux:text>
                        Sélectionnez le nouveau rôle de
                        <strong>{{ $user->full_name }}</strong>.
                    </flux:text>
                </div>

                <flux:field>
                    <flux:label>Rôle</flux:label>

                    <flux:select wire:model="form.roleId" placeholder="Choisir un rôle">
                        @foreach ($roles as $role)
                            <flux:select.option :value="$role->id">
                                {{ $role->name }}
                            </flux:select.option>
                        @endforeach
                    </flux:select>

                    <flux:error name="form.roleId" />
                </flux:field>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button type="button" variant="ghost">
                            Annuler
                        </flux:button>
                    </flux:modal.close>

                    <flux:button
                        type="submit"
                        variant="primary"
                        icon="arrow-right"
                        wire:loading.attr="disabled"
                        wire:target="confirm"
                    >
                        Continuer
                    </flux:button>
                </div>
            </form>
        </flux:modal>

        <flux:modal name="confirm-user-role-{{ $user->uuid }}" class="max-w-md">
            <div class="space-y-6 text-left">
                <div class="space-y-2">
                    <flux:heading size="lg" class="pr-8">
                        Confirmer le changement de rôle
                    </flux:heading>

                    <flux:text>
                        Le rôle de <strong>{{ $user->full_name }}</strong> va passer à
                        <strong>{{ $roles->firstWhere('id', $form->roleId)?->name ?? '—' }}</strong>.
                        <br> Pour confirmer, saisissez le nom complet de l'utilisateur :
                        <strong>{{ $user->full_name }}</strong>.
                    </flux:text>
                </div>

                <flux:field>
                    <flux:label>Nom complet de l'utilisateur</flux:label>

                    <flux:input
                        wire:model.live="form.confirmation"
                        name="confirmation"
                        type="text"
                        :placeholder="$user->full_name"
                        autocomplete="off"
                    />

                    <flux:error name="form.confirmation" />
                </flux:field>

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button type="button" variant="ghost">
                            Annuler
                        </flux:button>
                    </flux:modal.close>

                    <flux:button
                        type="button"
                        variant="primary"
                        icon="check"
                        wire:click="save"
                        :disabled="$form->confirmation !== $user->full_name"
                        wire:loading.attr="disabled"
                        wire:target="save"
                    >
                        Confirmer
                    </flux:button>
                </div>
            </div>
        </flux:modal>
    @endteleport
@endcan
</div>
