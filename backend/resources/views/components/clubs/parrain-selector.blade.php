@props([
    'selectedParrain' => null,
    'candidates',
    'searchModel' => 'form.parrainSearch',
    'selectAction' => 'selectParrain',
    'clearAction' => 'clearParrain',
    'errorName' => 'form.parrainId',
])

{{-- Marraine ou parrain --}}
<flux:card class="space-y-6">
    <x-clubs.user-selector
        :selected="$selectedParrain"
        :candidates="$candidates"
        :search-model="$searchModel"
        :select-action="$selectAction"
        :clear-action="$clearAction"
        :error-name="$errorName"
        label="Rechercher une marraine ou un parrain"
        list-key-prefix="parrain-candidate"
    />
</flux:card>
