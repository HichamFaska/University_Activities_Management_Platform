<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        @can('viewAny', \App\Models\User::class)
            <flux:breadcrumbs.item :href="route('users.index')" wire:navigate>
                Utilisateurs
            </flux:breadcrumbs.item>
        @endcan
        <flux:breadcrumbs.item>
            Corbeille
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Corbeille</flux:heading>
            <flux:text>Consultez les comptes supprimés et restaurez-les si nécessaire.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="trash">
                {{ $users->total() }} {{ \Illuminate\Support\Str::plural('compte', $users->total()) }}
            </flux:badge>
        </div>
    </div>

    {{-- Filters --}}
    <flux:card>
        <flux:field class="w-full">
            <flux:label>Recherche</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Nom, e-mail ou téléphone"
                icon="magnifying-glass"
                autocomplete="off"
                clearable
            />
        </flux:field>
    </flux:card>

    {{-- Trashed users table --}}
    <flux:card>
        <flux:table
            :paginate="$users"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Utilisateur</flux:table.column>
                <flux:table.column>Contact</flux:table.column>
                <flux:table.column>Rôle</flux:table.column>
                <flux:table.column align="center">Supprimé le</flux:table.column>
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
                            <span class="text-sm text-zinc-500 dark:text-zinc-400">
                                {{ $user->deleted_at?->format('d/m/Y H:i') }}
                            </span>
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
                                    @can('restore', $user)
                                        <flux:menu.item
                                            icon="arrow-uturn-left"
                                            wire:click="restore('{{ $user->uuid }}')"
                                            wire:loading.attr="disabled"
                                            wire:target="restore('{{ $user->uuid }}')"
                                        >
                                            Restaurer
                                        </flux:menu.item>
                                    @endcan

                                    @can('forceDelete', $user)
                                        <flux:menu.separator />

                                        <flux:modal.trigger name="force-delete-user-{{ $user->uuid }}">
                                            <flux:menu.item
                                                variant="danger"
                                                icon="trash"
                                                wire:loading.attr="disabled"
                                                wire:target="forceDelete('{{ $user->uuid }}')"
                                            >
                                                Supprimer définitivement
                                            </flux:menu.item>
                                        </flux:modal.trigger>
                                    @endcan
                                </flux:menu>
                            </flux:dropdown>

                            @can('forceDelete', $user)
                                @teleport('body')
                                    <flux:modal name="force-delete-user-{{ $user->uuid }}" class="max-w-md">
                                        <div class="space-y-6 text-left">
                                            <div class="space-y-2">
                                                <flux:heading size="lg" class="pr-8">
                                                    Supprimer définitivement
                                                </flux:heading>

                                                <flux:text>
                                                    Êtes-vous sûr de vouloir supprimer définitivement le compte de
                                                    <strong>{{ $user->full_name }}</strong> ?
                                                    <br> Cette action est irréversible.
                                                </flux:text>
                                            </div>

                                            <div class="flex justify-end gap-2">
                                                <flux:modal.close>
                                                    <flux:button variant="ghost">
                                                        Annuler
                                                    </flux:button>
                                                </flux:modal.close>

                                                <flux:button
                                                    variant="danger"
                                                    icon="trash"
                                                    wire:click="forceDelete('{{ $user->uuid }}')"
                                                    wire:loading.attr="disabled"
                                                    wire:target="forceDelete('{{ $user->uuid }}')"
                                                >
                                                    Supprimer définitivement
                                                </flux:button>
                                            </div>
                                        </div>
                                    </flux:modal>
                                @endteleport
                            @endcan
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5">
                            <div class="py-10 text-center">
                                <flux:icon.trash class="mx-auto mb-3 size-8 text-zinc-400" />

                                <flux:heading size="lg">Corbeille vide</flux:heading>

                                <flux:text class="mt-1">
                                    Aucun compte supprimé ne correspond à ces critères.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
