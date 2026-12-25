<div class="space-y-6">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('clubs.index')" wire:navigate>
            Clubs
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            Créer un club
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="space-y-1">
        <flux:heading size="xl">Créer un club</flux:heading>
        <flux:text>Renseignez les informations du nouveau club et importez ses visuels.</flux:text>
    </div>

    <form wire:submit="save" class="space-y-6">
        {{-- Visuels --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Visuels</flux:heading>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <flux:field>
                    <flux:label>Logo</flux:label>

                    <x-file-dropzone
                        name="form.logo"
                        accept="image/jpeg,image/png,image/webp"
                        :preview="$form->logo && $form->logo->isPreviewable() ? $form->logo->temporaryUrl() : null"
                        alt="Aperçu du logo"
                        hint="JPG, PNG ou WebP — 2 Mo maximum."
                    />

                    <flux:error name="form.logo" />
                </flux:field>

                <flux:field>
                    <flux:label>Image de couverture</flux:label>

                    <x-file-dropzone
                        name="form.cover_image"
                        accept="image/jpeg,image/png,image/webp"
                        :preview="$form->cover_image && $form->cover_image->isPreviewable() ? $form->cover_image->temporaryUrl() : null"
                        alt="Aperçu de l'image de couverture"
                        hint="JPG, PNG ou WebP — 4 Mo maximum."
                    />

                    <flux:error name="form.cover_image" />
                </flux:field>
            </div>
        </flux:card>

        <x-clubs.parrain-selector
            :selected-parrain="$selectedParrain"
            :candidates="$candidates"
        />

        {{-- Informations générales --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations du club</flux:heading>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.name"
                        name="name"
                        type="text"
                        label="Nom du club"
                        placeholder="Ex. Football Club"
                        required
                    />
                    <flux:error name="form.name" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.acronym"
                        name="acronym"
                        type="text"
                        label="Sigle"
                        placeholder="Ex. FC"
                    />
                    <flux:error name="form.acronym" />
                </div>

                <div class="sm:col-span-2">
                    <flux:textarea
                        wire:model="form.description"
                        name="description"
                        label="Description"
                        placeholder="Présentez le club, ses objectifs et ses activités..."
                        rows="4"
                    />
                    <flux:error name="form.description" />
                </div>
            </div>
        </flux:card>

        {{-- Coordonnées --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Coordonnées</flux:heading>
                <flux:text>Ajoutez le site web et la date de fondation du club.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.website"
                        name="website"
                        type="url"
                        label="Site web"
                        placeholder="https://exemple.com"
                    />
                    <flux:error name="form.website" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.founded_at"
                        name="founded_at"
                        type="date"
                        label="Date de fondation"
                    />
                    <flux:error name="form.founded_at" />
                </div>
            </div>
        </flux:card>

        {{-- Réseaux sociaux --}}
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Réseaux sociaux</flux:heading>
                <flux:text>Ces liens sont facultatifs.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.facebook"
                        name="facebook"
                        type="url"
                        label="Facebook"
                        placeholder="https://facebook.com/..."
                    />
                    <flux:error name="form.facebook" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.instagram"
                        name="instagram"
                        type="url"
                        label="Instagram"
                        placeholder="https://instagram.com/..."
                    />
                    <flux:error name="form.instagram" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.whatsapp"
                        name="whatsapp"
                        type="url"
                        label="WhatsApp"
                        placeholder="https://wa.me/..."
                    />
                    <flux:error name="form.whatsapp" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.linkedin"
                        name="linkedin"
                        type="url"
                        label="LinkedIn"
                        placeholder="https://linkedin.com/..."
                    />
                    <flux:error name="form.linkedin" />
                </div>
            </div>
        </flux:card>

        <div class="flex justify-end gap-2">
            <flux:button
                :href="route('clubs.index')"
                variant="ghost"
                wire:navigate
            >
                Annuler
            </flux:button>

            <flux:button
                type="submit"
                variant="primary"
                icon="plus"
                wire:loading.attr="disabled"
                wire:target="save"
            >
                Créer le club
            </flux:button>
        </div>
    </form>
</div>
