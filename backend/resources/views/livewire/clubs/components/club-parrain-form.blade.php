<form wire:submit="saveParrain">
    <flux:card class="space-y-6">
        <div class="space-y-1">
            <flux:heading size="lg">Marraine ou parrain</flux:heading>
            <flux:text>Modifiez la marraine ou le parrain associé au club.</flux:text>
        </div>

        <x-clubs.parrain-selector
            :selected-parrain="$selectedParrain"
            :candidates="$candidates"
            search-model="parrainForm.parrainSearch"
            select-action="selectParrain"
            clear-action="clearParrain"
            error-name="parrainForm.parrainId"
        />

        <div class="flex justify-end">
            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="saveParrain"
            >
                Enregistrer le parrain
            </flux:button>
        </div>
    </flux:card>
</form>
