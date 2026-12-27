<div class="space-y-6">
    {{-- Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">Filières</flux:heading>
            <flux:text>Consultez les filières de l'ENSET.</flux:text>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <flux:badge size="sm" color="zinc" icon="academic-cap">
                {{ $filieres->total() }} {{ \Illuminate\Support\Str::plural('filière', $filieres->total()) }}
            </flux:badge>

         {{-- Création d'une filière --}}
         <livewire:filieres.create-filiere />  
        </div>
    </div>

    {{-- Filters --}}
    <flux:card>
        <flux:field class="w-full">
            <flux:label>Recherche</flux:label>
            <flux:input
                wire:model.live.debounce.300ms="search"
                placeholder="Code ou nom de la filière"
                icon="magnifying-glass"
                autocomplete="off"
                clearable
            />
        </flux:field>
    </flux:card>

    {{-- Filieres table --}}
    <flux:card>
        <flux:table
            :paginate="$filieres"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Code</flux:table.column>
                <flux:table.column>Nom</flux:table.column>
                <flux:table.column align="center">
                    Étudiants
                </flux:table.column>
                <flux:table.column align="end">
                    Actions
                </flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($filieres as $filiere)
                    <flux:table.row :key="$filiere->id">

                        <flux:table.cell variant="strong">
                            {{ $filiere->code }}
                        </flux:table.cell>

                        <flux:table.cell>
                            <div class="truncate">
                                {{ $filiere->name }}
                            </div>

                            @if ($filiere->description)
                                <div class="truncate text-xs text-zinc-500 dark:text-zinc-400">
                                    {{ $filiere->description }}
                                </div>
                            @endif
                        </flux:table.cell>

                        <flux:table.cell align="center">
                            <flux:badge size="sm">
                                {{ $filiere->students_count }}
                            </flux:badge>
                        </flux:table.cell>

                        <flux:table.cell align="end">
                            @canany(['update', 'delete'], $filiere)
                                <flux:dropdown position="bottom" align="end">
                                    <flux:button
                                        size="sm"
                                        variant="subtle"
                                        icon="ellipsis-horizontal"
                                        square
                                        tooltip="Actions"
                                    />

                                    <flux:menu>
                                        {{-- Modification d'une filière --}}
                                        @can('update', $filiere)
                                            <flux:menu.item
                                                icon="pencil-square"
                                                wire:click="$dispatch('edit-filiere', { filiereId: {{ $filiere->id }} })"
                                            >
                                                Modifier la filière
                                            </flux:menu.item>
                                        @endcan

                                        {{-- Suppression d'une filière --}}
                                        <livewire:filieres.delete-filiere :filiere="$filiere" :key="'delete-filiere-'.$filiere->id" />
                                    </flux:menu>
                                </flux:dropdown>
                            @endcanany
                        </flux:table.cell>
                    </flux:table.row>

                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4">
                            <div class="py-10 text-center">
                                <flux:icon.academic-cap
                                    class="mx-auto mb-3 size-8 text-zinc-400"
                                />
                                <flux:heading size="lg">
                                    Aucune filière
                                </flux:heading>
                                <flux:text class="mt-1">
                                    Aucune filière ne correspond à votre recherche.
                                </flux:text>
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    {{-- Modification d'une filière --}}
    <livewire:filieres.edit-filiere />

</div>