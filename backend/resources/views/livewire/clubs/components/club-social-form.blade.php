<form wire:submit="saveSocial">
    <flux:card class="space-y-6">
        <div class="space-y-1">
            <flux:heading size="lg">Réseaux sociaux</flux:heading>
            <flux:text>Ces liens sont facultatifs.</flux:text>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <flux:input
                    wire:model="socialForm.facebook"
                    name="socialForm.facebook"
                    type="url"
                    label="Facebook"
                    placeholder="https://facebook.com/..."
                />
                <flux:error name="socialForm.facebook" />
            </div>

            <div>
                <flux:input
                    wire:model="socialForm.instagram"
                    name="socialForm.instagram"
                    type="url"
                    label="Instagram"
                    placeholder="https://instagram.com/..."
                />
                <flux:error name="socialForm.instagram" />
            </div>

            <div>
                <flux:input
                    wire:model="socialForm.whatsapp"
                    name="socialForm.whatsapp"
                    type="url"
                    label="WhatsApp"
                    placeholder="https://wa.me/..."
                />
                <flux:error name="socialForm.whatsapp" />
            </div>

            <div>
                <flux:input
                    wire:model="socialForm.linkedin"
                    name="socialForm.linkedin"
                    type="url"
                    label="LinkedIn"
                    placeholder="https://linkedin.com/..."
                />
                <flux:error name="socialForm.linkedin" />
            </div>
        </div>

        <div class="flex justify-end">
            <flux:button
                type="submit"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="saveSocial"
            >
                Enregistrer les réseaux
            </flux:button>
        </div>
    </flux:card>
</form>
