<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Rôles et permissions
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Rôles et permissions</flux:heading>
            <flux:text>Consultez les rôles disponibles et accédez à leur modification.</flux:text>
        </div>

        @can('create', \App\Models\Role::class)
            <flux:button
                :href="route('roles.create')"
                variant="primary"
                icon="plus"
                wire:navigate
            >
                Créer un rôle
            </flux:button>
        @endcan
    </div>

    <flux:card>
        <flux:table>
            <flux:table.columns>
                <flux:table.column>Nom</flux:table.column>
                <flux:table.column>Description</flux:table.column>
                <flux:table.column align="center">Utilisateurs</flux:table.column>
                <flux:table.column align="center">Permissions</flux:table.column>
                <flux:table.column align="end">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($roles as $role)
                    <flux:table.row :key="$role->id">
                        <flux:table.cell variant="strong">{{ $role->name }}</flux:table.cell>

                        <flux:table.cell class="whitespace-normal">
                            {{ $role->description ?: '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge size="sm">{{ $role->users_count }}</flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge size="sm" color="blue">{{ $role->permissions_count }}</flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            <div class="flex items-center justify-end gap-2">
                                @can('assignPermissions', $role)
                                    <flux:button
                                        :href="route('roles.permissions', $role)"
                                        size="sm"
                                        variant="subtle"
                                        icon="key"
                                        wire:navigate
                                    ></flux:button>
                                @endcan

                                @can('update', $role)
                                    <flux:button
                                        :href="route('roles.edit', $role)"
                                        size="sm"
                                        variant="subtle"
                                        icon="pencil-square"
                                        wire:navigate
                                    ></flux:button>
                                @endcan

                                <livewire:roles.delete-role :role="$role" :key="'delete-role-'.$role->id" />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="5">
                            <div class="py-10 text-center">
                                <flux:heading size="lg">Aucun rôle</flux:heading>
                                <flux:text class="mt-1">Commencez par créer votre premier rôle.</flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
