@props(['filiere'])

<flux:button
    type="button"
    variant="ghost"
    size="sm"
    icon="pencil-square"
    wire:click="$dispatch('edit-filiere', {
        filiereId: {{ $filiere->id }}
    })"
>
    Modifier
</flux:button>