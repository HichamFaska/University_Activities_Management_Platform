<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Utilisateurs</flux:heading>
            <flux:text>Consultez les comptes et gérez leur statut d'accès.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="users">
                {{ $users->total() }} {{ \Illuminate\Support\Str::plural('utilisateur', $users->total()) }}
            </flux:badge>

            @can('create', \App\Models\User::class)
                <livewire:users.invite-user :key="'invite-user'" />
            @endcan

            <flux:button
                :href="route('users.trash')"
                variant="primary"
                icon="trash"
                wire:navigate
            >
                Corbeille
            </flux:button>
        </div>
    </div>

    {{-- Filters --}}
    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <flux:icon.funnel class="size-4 text-zinc-400" />
                <flux:heading size="sm">Filtres</flux:heading>
            </div>

            <flux:button
                size="sm"
                variant="ghost"
                icon="arrow-path"
                wire:click="resetFilters"
            >
                Réinitialiser
            </flux:button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <flux:field class="sm:col-span-2 xl:col-span-1">
                <flux:label>Recherche</flux:label>
                <flux:input
                    wire:model.live.debounce.300ms="term"
                    placeholder="Nom, e-mail ou téléphone"
                    icon="magnifying-glass"
                    autocomplete="off"
                    clearable
                />
            </flux:field>

            <flux:field>
                <flux:label>Rôle</flux:label>
                <flux:select wire:model.live="roleId">
                    <flux:select.option value="">Tous les rôles</flux:select.option>

                    @foreach ($roles as $role)
                        <flux:select.option :value="$role->id">
                            {{ $role->name }}
                        </flux:select.option>
                    @endforeach
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Statut</flux:label>
                <flux:select wire:model.live="isActive">
                    <flux:select.option value="">Tous les statuts</flux:select.option>
                    <flux:select.option value="1">Actif</flux:select.option>
                    <flux:select.option value="0">Inactif</flux:select.option>
                </flux:select>
            </flux:field>

            <flux:field>
                <flux:label>Vérification</flux:label>
                <flux:select wire:model.live="isVerified">
                    <flux:select.option value="">Toutes</flux:select.option>
                    <flux:select.option value="1">Vérifié</flux:select.option>
                    <flux:select.option value="0">Non vérifié</flux:select.option>
                </flux:select>
            </flux:field>
        </div>
    </flux:card>

    {{-- Users table --}}
    <flux:card>
        <flux:table
            :paginate="$users"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Utilisateur</flux:table.column>
                <flux:table.column>Contact</flux:table.column>
                <flux:table.column>Rôle</flux:table.column>
                <flux:table.column align="center">Statut</flux:table.column>
                <flux:table.column align="center">Vérification</flux:table.column>
                <flux:table.column align="end">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($users as $user)
                    <flux:table.row :key="$user->uuid">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    :src="$user->avatar_url"
                                    :name="$user->full_name"
                                    :alt="$user->full_name"
                                    size="sm"
                                    circle
                                    class="bg-black! text-white!"
                                />

                                <div class="min-w-0">
                                    <div class="truncate">{{ $user->full_name }}</div>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <span class="truncate">{{ $user->email }}</span>
                        </flux:table.cell>

                        <flux:table.cell>
                            @if ($user->role)
                                <flux:badge size="sm" color="zinc">
                                    {{ $user->role->name }}
                                </flux:badge>
                            @else
                                <span class="text-zinc-400">—</span>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            @if ($user->is_active)
                                <flux:badge size="sm" color="green" icon="check-circle">
                                    Actif
                                </flux:badge>
                            @else
                                <flux:badge size="sm" color="red" icon="x-circle">
                                    Inactif
                                </flux:badge>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            @if ($user->email_verified_at)
                                <flux:badge size="sm" color="green" icon="check-badge">
                                    Vérifié
                                </flux:badge>
                            @else
                                <flux:badge size="sm" color="amber" icon="clock">
                                    Non vérifié
                                </flux:badge>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            <flux:dropdown position="bottom" align="end">
                                <flux:button
                                    size="sm"
                                    variant="subtle"
                                    icon="ellipsis-horizontal"
                                    square
                                    tooltip="Actions"
                                />

                                <flux:menu>
                                    @can('view', $user)
                                        <flux:menu.item
                                            :href="route('users.show', $user)"
                                            icon="eye"
                                            wire:navigate
                                        >
                                            Voir les détails
                                        </flux:menu.item>
                                    @endcan

                                    <livewire:users.change-user-role
                                        :user="$user"
                                        :key="'change-user-role-'.$user->uuid"
                                    />

                                    <livewire:users.toggle-user-status
                                        :user="$user"
                                        :key="'toggle-user-status-'.$user->uuid"
                                    />

                                    <livewire:users.delete-user
                                        :user="$user"
                                        :key="'delete-user-'.$user->uuid"
                                    />
                                </flux:menu>
                            </flux:dropdown>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="6">
                            <div class="py-10 text-center">
                                <flux:icon.users class="mx-auto mb-3 size-8 text-zinc-400" />

                                <flux:heading size="lg">Aucun utilisateur</flux:heading>

                                <flux:text class="mt-1">
                                    Aucun compte ne correspond à ces critères de recherche.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
