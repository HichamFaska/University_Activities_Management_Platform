<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Postes
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Postes</flux:heading>
            <flux:text>Gérez les postes et les permissions qui leur sont attribuées.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="briefcase">
                {{ $positions->total() }} {{ \Illuminate\Support\Str::plural('poste', $positions->total()) }}
            </flux:badge>

            @can('create', \App\Models\Position::class)
                <flux:button
                    :href="route('positions.create')"
                    variant="primary"
                    icon="plus"
                    wire:navigate
                >
                    Créer un poste
                </flux:button>
            @endcan
        </div>
    </div>

    {{-- Positions table --}}
    <flux:card>
        <flux:table
            :paginate="$positions"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Poste</flux:table.column>
                <flux:table.column>Description</flux:table.column>
                <flux:table.column align="center">Permissions</flux:table.column>
                <flux:table.column align="end">Actions</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($positions as $position)
                    <flux:table.row :key="$position->id">
                        <flux:table.cell variant="strong">{{ $position->name }}</flux:table.cell>

                        <flux:table.cell class="whitespace-normal">
                            {{ $position->description ?: '—' }}
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge size="sm" color="blue">{{ $position->permissions_count }}</flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            @canany(['assignPermissions', 'update', 'delete'], $position)
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button
                                        size="sm"
                                        variant="subtle"
                                        icon="ellipsis-horizontal"
                                        square
                                        tooltip="Actions"
                                    />

                                    <flux:menu>
                                        @can('assignPermissions', $position)
                                            <flux:menu.item
                                                :href="route('positions.permissions', $position)"
                                                icon="key"
                                                wire:navigate
                                            >
                                                Gérer les permissions
                                            </flux:menu.item>
                                        @endcan

                                        @can('update', $position)
                                            <flux:menu.item
                                                :href="route('positions.edit', $position)"
                                                icon="pencil-square"
                                                wire:navigate
                                            >
                                                Modifier le poste
                                            </flux:menu.item>
                                        @endcan

                                        <livewire:positions.delete-position
                                            :position="$position"
                                            :key="'delete-position-'.$position->id"
                                        />
                                    </flux:menu>
                                </flux:dropdown>
                            @endcanany
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4">
                            <div class="py-10 text-center">
                                <flux:icon.briefcase class="mx-auto mb-3 size-8 text-zinc-400" />

                                <flux:heading size="lg">Aucun poste</flux:heading>

                                <flux:text class="mt-1">
                                    Commencez par créer votre premier poste.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
