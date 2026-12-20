<div>
    <flux:card class="space-y-6">
        <div>
            <flux:heading size="lg">Identité visuelle</flux:heading>
            <flux:subheading>
                Gérez le logo et l'image de couverture de votre club.
            </flux:subheading>
        </div>

        <div class="grid gap-6 md:grid-cols-2">

            {{-- Logo --}}
            <div class="space-y-3">
                <flux:heading size="sm">Logo du club</flux:heading>

                <x-file-dropzone
                    name="mediaForm.logo"
                    :preview="$mediaForm->logo?->temporaryUrl() ?? ($club->logo_path ? Storage::url($club->logo_path) : null)"
                    text="Ajouter un logo"
                    hint="JPG, PNG ou WEBP · 2 Mo maximum"
                    alt="Logo du club"
                    :remove-action="$mediaForm->logo ? 'cancelLogo' : 'removeLogo'"
                    :remove-confirm="$mediaForm->logo ? null : 'Voulez-vous vraiment supprimer le logo du club ?'"
                />
            </div>

            {{-- Image de couverture --}}
            <div class="space-y-3">
                <flux:heading size="sm">Image de couverture</flux:heading>

                <x-file-dropzone
                    name="mediaForm.cover_image"
                    :preview="$mediaForm->cover_image?->temporaryUrl() ?? ($club->cover_image_path ? Storage::url($club->cover_image_path) : null)"
                    text="Ajouter une couverture"
                    hint="JPG, PNG ou WEBP · 4 Mo maximum"
                    alt="Image de couverture du club"
                    :remove-action="$mediaForm->cover_image ? 'cancelCover' : 'removeCover'"
                    :remove-confirm="$mediaForm->cover_image ? null : 'Voulez-vous vraiment supprimer l\'image de couverture ?'"
                />
            </div>

        </div>

        <flux:separator />

        <div class="flex justify-end">
            <flux:button
                wire:click="saveMedia"
                variant="primary"
                icon="check"
                wire:loading.attr="disabled"
                wire:target="saveMedia"
            >
                <span wire:loading.remove wire:target="saveMedia">
                    Enregistrer les modifications
                </span>
                <span wire:loading wire:target="saveMedia">
                    Enregistrement...
                </span>
            </flux:button>
        </div>
    </flux:card>
</div>
