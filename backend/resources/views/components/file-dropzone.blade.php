@props([
    'name',
    'accept' => 'image/*',
    'preview' => null,
    'text' => 'Cliquez pour ajouter une image',
    'hint' => null,
    'alt' => 'Aperçu du fichier',
    'removeAction' => null,
    'removeConfirm' => null,
])

<div
    x-data
    @click="$refs.input.click()"
    class="group relative flex min-h-36 cursor-pointer flex-col items-center justify-center overflow-hidden rounded-lg border border-dashed border-zinc-300 bg-zinc-50 px-6 py-8 text-center hover:bg-zinc-100 dark:border-zinc-700 dark:bg-zinc-900 dark:hover:bg-zinc-800"
>
    <input x-ref="input" type="file" wire:model="{{ $name }}"
        accept="{{ $accept }}" class="sr-only">

    @if ($preview)
        <img src="{{ $preview }}" alt="{{ $alt }}" class="absolute inset-0 size-full object-cover">
        <div class="absolute inset-0 flex items-center justify-center bg-black/40 text-sm font-medium text-white opacity-0 transition group-hover:opacity-100">
            Cliquez pour remplacer
        </div>

        @if ($removeAction)
            <button
                type="button"
                @click.stop
                wire:click="{{ $removeAction }}"
                @if ($removeConfirm) wire:confirm="{{ $removeConfirm }}" @endif
                title="Supprimer l'image"
                class="absolute right-3 top-3 z-20 inline-flex size-8 items-center justify-center rounded-full bg-black/60 text-white shadow-sm transition hover:bg-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-white/80"
            >
                <flux:icon.x-mark class="size-4" />
            </button>
        @endif
    @else
        <flux:icon.cloud-arrow-up variant="solid" class="mb-3 size-12 text-zinc-400" />
        <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">{{ $text }}</p>

        @if ($hint)
            <p class="mt-1 text-xs text-zinc-500">{{ $hint }}</p>
        @endif
    @endif

    <div wire:loading.flex wire:target="{{ $name }}"
        class="absolute inset-0 items-center justify-center bg-white/70 dark:bg-zinc-900/70">
        <flux:icon.arrow-path class="size-6 animate-spin text-zinc-500" />
    </div>
</div>
