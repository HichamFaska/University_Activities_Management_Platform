@props([
    'selected' => null,
    'candidates',
    'searchModel',
    'selectAction',
    'clearAction',
    'errorName',
    'label' => 'Rechercher un utilisateur',
    'placeholder' => 'Nom ou adresse e-mail...',
    'listKeyPrefix' => 'user-candidate',
])

<flux:field>
    <flux:label>{{ $label }}</flux:label>

    @if ($selected)
        <div class="flex items-center justify-between gap-3 rounded-lg border border-zinc-200 p-3 dark:border-zinc-700">
            <div class="flex min-w-0 items-center gap-3">
                <flux:avatar
                    :src="$selected->avatar_url"
                    :name="$selected->full_name"
                    class="bg-black! text-white!"
                />

                <div class="min-w-0">
                    <flux:text class="font-medium">{{ $selected->full_name }}</flux:text>
                    <flux:text size="sm" class="truncate">{{ $selected->email }}</flux:text>
                </div>
            </div>

            <flux:button
                type="button"
                variant="ghost"
                size="sm"
                icon="x-mark"
                wire:click="{{ $clearAction }}"
            />
        </div>
    @else
        <div
            x-data="{ open: false }"
            @click.outside="open = false"
            @keydown.escape="open = false"
            class="relative"
        >
            <flux:input
                wire:model.live.debounce.300ms="{{ $searchModel }}"
                @focus="open = true"
                placeholder="{{ $placeholder }}"
                icon="magnifying-glass"
            />

            <div
                x-show="open"
                x-cloak
                x-transition
                class="absolute z-50 mt-2 w-full rounded-lg border border-zinc-200 bg-white shadow-lg dark:border-zinc-700 dark:bg-zinc-800"
            >
                <div class="max-h-64 overflow-y-auto p-1">
                    @forelse ($candidates as $candidate)
                        <flux:button
                            type="button"
                            variant="ghost"
                            class="!h-auto !w-full !justify-start !p-2"
                            wire:key="{{ $listKeyPrefix }}-{{ $candidate->id }}"
                            wire:click="{{ $selectAction }}({{ $candidate->id }})"
                            @click="open = false"
                        >
                            <div class="flex w-full items-center gap-3 text-left">
                                <flux:avatar
                                    :src="$candidate->avatar_url"
                                    :name="$candidate->full_name"
                                    class="shrink-0 bg-black! text-white!"
                                />

                                <div class="min-w-0 flex-1">
                                    <flux:text class="font-medium">{{ $candidate->full_name }}</flux:text>
                                    <flux:text size="xs" class="truncate">{{ $candidate->email }}</flux:text>
                                </div>
                            </div>
                        </flux:button>
                    @empty
                        <div class="p-4 text-center">
                            <flux:text size="sm" variant="subtle">Aucun utilisateur trouvé.</flux:text>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif

    <flux:error name="{{ $errorName }}" />
</flux:field>
