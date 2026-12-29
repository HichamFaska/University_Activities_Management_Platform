<div class="mx-auto max-w-7xl space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('activities.index')" wire:navigate>
            Activités
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('activities.show', $activity)" wire:navigate>
            {{ $activity->title }}
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Participants
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="space-y-1">
            <flux:heading size="xl">{{ $activity->title }}</flux:heading>
            <flux:text>Liste des participants inscrits</flux:text>
        </div>

        <flux:badge size="sm" color="zinc">
            {{ $participants->total() }} {{ \Illuminate\Support\Str::plural('participant', $participants->total()) }}
        </flux:badge>
    </div>

    {{-- Onglets --}}
    <div class="border-b border-zinc-200 dark:border-zinc-700">
        <nav class="flex gap-8 overflow-x-auto">
            <flux:link
                :href="route('activities.show', $activity)"
                class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                wire:navigate
            >
                Présentation
            </flux:link>
            <span
                class="-mb-px whitespace-nowrap border-b-2 border-zinc-900 pb-3 text-sm font-semibold text-zinc-900 dark:border-white dark:text-white"
                aria-current="page"
            >
                Participants
            </span>
        </nav>
    </div>

    <flux:card>
        <flux:table
            :paginate="$participants"
            pagination:class="[&_button]:size-9 [&_button]:px-3 [&_button]:text-sm [&_[aria-current]]:h-9 [&_[aria-current]]:px-3 [&_[aria-current]]:text-sm"
        >
            <flux:table.columns>
                <flux:table.column>Participant</flux:table.column>
                <flux:table.column>E-mail</flux:table.column>
                <flux:table.column>Filière</flux:table.column>
                <flux:table.column>Date d'inscription</flux:table.column>
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($participants as $participant)
                    <flux:table.row :key="$participant->id">
                        <flux:table.cell variant="strong">
                            <div class="flex items-center gap-3">
                                <flux:avatar
                                    :src="$participant->avatar_url"
                                    :name="$participant->full_name"
                                    :alt="$participant->full_name"
                                    :href="route('users.show', $participant)"
                                    wire:navigate
                                    size="md"
                                    circle
                                    class="bg-black! text-white!"
                                />
                                <div class="min-w-0">
                                    <flux:link
                                        :href="route('users.show', $participant)"
                                        wire:navigate
                                        variant="subtle"
                                        class="font-medium text-zinc-900 truncate underline dark:text-zinc-100"
                                    >
                                        {{ $participant->full_name }}
                                    </flux:link>
                                </div>
                            </div>
                        </flux:table.cell>

                        <flux:table.cell>
                            <span class="truncate">{{ $participant->email }}</span>
                        </flux:table.cell>

                        <flux:table.cell>
                            <span class="truncate">{{ $participant->student?->filiere?->name ?? 'N/A' }}</span>
                        </flux:table.cell>

                        <flux:table.cell>
                            {{ $participant->pivot->created_at?->format('d/m/Y H:i') }}
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <flux:table.row>
                        <flux:table.cell colspan="4" class="text-center py-6 text-zinc-500">
                            Aucun participant inscrit pour le moment.
                        </flux:table.cell>
                    </flux:table.row>
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>
</div>
