<form wire:submit="saveInformation">
    <flux:card class="space-y-6">
        <div class="space-y-1">
            <flux:heading size="lg">Informations du club</flux:heading>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <flux:input
                    wire:model="informationForm.name"
                    name="informationForm.name"
                    type="text"
                    label="Nom du club"
                    placeholder="Ex. Football Club"
                    required
                />
                <flux:error name="informationForm.name" />
            </div>

            <div>
                <flux:input
                    wire:model="informationForm.acronym"
                    name="informationForm.acronym"
                    type="text"
                    label="Sigle"
                    placeholder="Ex. FC"
                />
                <flux:error name="informationForm.acronym" />
            </div>

            <div>
                <flux:input
                    wire:model="informationForm.founded_at"
                    name="informationForm.founded_at"
                    type="date"
                    label="Date de fondation"
                />
                <flux:error name="informationForm.founded_at" />
            </div>

            <div class="sm:col-span-2">
                <flux:textarea
                    wire:model="informationForm.description"
                    name="informationForm.description"
                    label="Description"
                    placeholder="Présentez le club, ses objectifs et ses activités..."
                    rows="4"
                />
                <flux:error name="informationForm.description" />
            </div>
        </div>

        <div class="flex justify-end">
            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="saveInformation"
            >
                Enregistrer les informations
            </flux:button>
        </div>
    </flux:card>
</form>
