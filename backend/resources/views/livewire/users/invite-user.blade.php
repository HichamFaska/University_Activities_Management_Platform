<div>
    @can('create', \App\Models\User::class)
        <flux:modal.trigger name="invite-user">
            <flux:button
                variant="primary"
                icon="paper-airplane"
            >
                Inviter un utilisateur
            </flux:button>
        </flux:modal.trigger>

        <flux:modal name="invite-user" class="md:w-[500px]">

        <form wire:submit="save" class="space-y-6" novalidate>

            <div>
                <flux:heading size="lg">
                    Inviter un utilisateur
                </flux:heading>

                <flux:text class="mt-2">
                    Créez un compte et envoyez une invitation par e-mail pour permettre à l'utilisateur de définir son mot de passe.
                </flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <flux:field>
                    <flux:label>Prénom</flux:label>

                    <flux:input
                        wire:model="form.first_name"
                        placeholder="Saisissez le prénom"
                        autocomplete="given-name"
                        required
                    />

                    <flux:error name="form.first_name" />
                </flux:field>

                <flux:field>
                    <flux:label>Nom</flux:label>

                    <flux:input
                        wire:model="form.last_name"
                        placeholder="Saisissez le nom"
                        autocomplete="family-name"
                        required
                    />

                    <flux:error name="form.last_name" />
                </flux:field>
            </div>

            <flux:field>
                <flux:label>Adresse e-mail</flux:label>

                <flux:input
                    wire:model="form.email"
                    type="email"
                    placeholder="Saisissez l'adresse e-mail"
                    autocomplete="email"
                    required
                />

                <flux:error name="form.email" />
            </flux:field>

            <flux:field>
                <flux:label>Rôle</flux:label>

                <flux:select wire:model="form.role_id" placeholder="Choisir un rôle">
                    @foreach ($roles as $role)
                        <flux:select.option :value="$role->id">
                            {{ $role->name }}
                        </flux:select.option>
                    @endforeach
                </flux:select>

                <flux:error name="form.role_id" />
            </flux:field>

            <div class="flex justify-end gap-3">

                <flux:modal.close>
                    <flux:button
                        type="button"
                        variant="ghost"
                    >
                        Annuler
                    </flux:button>
                </flux:modal.close>

                <flux:button
                    type="submit"
                    variant="primary"
                    icon="paper-airplane"
                    wire:loading.attr="disabled"
                >
                    Envoyer l'invitation
                </flux:button>

            </div>

        </form>

    </flux:modal>
    @endcan
</div>
