<form wire:submit="saveContact">
    <flux:card class="space-y-6">
        <div class="space-y-1">
            <flux:heading size="lg">Contact</flux:heading>
        </div>

        <div>
            <flux:input
                wire:model="contactForm.website"
                name="contactForm.website"
                type="url"
                label="Site web"
                placeholder="https://exemple.com"
            />
            <flux:error name="contactForm.website" />
        </div>

        <div class="flex justify-end">
            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="saveContact"
            >
                Enregistrer le site web
            </flux:button>
        </div>
    </flux:card>
</form>
