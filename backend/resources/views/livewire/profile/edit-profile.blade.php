<div class="space-y-6">
    <div class="space-y-1">
        <flux:heading size="xl">Mon profil</flux:heading>
        <flux:text>Gérez vos informations personnelles, votre mot de passe et la sécurité de votre compte.</flux:text>
    </div>

    <div class="space-y-6">
        <form wire:submit="saveAvatar">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Photo de profil</flux:heading>
                <flux:text>Cliquez sur la photo pour en choisir une, puis enregistrez votre choix.</flux:text>
            </div>

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                <button
                    type="button"
                    x-on:click="$refs.avatarUpload.click()"
                    class="group relative flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-full bg-zinc-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-500"
                    aria-label="Choisir une photo de profil"
                    title="Cliquer pour choisir une photo"
                >
                    @if ($avatarForm->avatar && $avatarForm->avatar->isPreviewable())
                        <img
                            src="{{ $avatarForm->avatar->temporaryUrl() }}"
                            alt="Aperçu de la photo de profil"
                            class="size-full object-cover"
                        >
                    @elseif (auth()->user()->avatar_url)
                        <img
                            src="{{ auth()->user()->avatar_url }}"
                            alt="Photo de profil"
                            class="size-full object-cover"
                        >
                    @else
                        <span class="text-xl font-semibold text-white">
                            {{ strtoupper(substr(auth()->user()->first_name, 0, 1).substr(auth()->user()->last_name, 0, 1)) }}
                        </span>
                    @endif
                    <span class="absolute inset-0 flex items-center justify-center bg-black/60 px-2 text-center text-xs font-medium text-white opacity-0 transition group-hover:opacity-100 group-focus-visible:opacity-100">
                        Cliquer pour choisir
                    </span>
                </button>

                <div class="flex-1 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <input
                            x-ref="avatarUpload"
                            type="file"
                            wire:model="avatarForm.avatar"
                            accept="image/jpeg,image/png,image/webp"
                            class="hidden"
                        />
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($avatarForm->avatar)
                            <flux:button
                                type="submit"
                                variant="primary"
                                icon="check"
                                wire:loading.attr="disabled"
                                wire:target="saveAvatar"
                            >
                                Enregistrer la photo
                            </flux:button>
                        @endif

                        @if (auth()->user()->avatar)
                            <flux:button
                                type="button"
                                wire:click="deleteAvatar"
                                variant="danger"
                                icon="trash"
                                wire:loading.attr="disabled"
                                wire:target="deleteAvatar"
                            >
                                Supprimer la photo
                            </flux:button>
                        @endif
                    </div>

                    <flux:error name="avatarForm.avatar" />

                    <div wire:loading wire:target="avatarForm.avatar" class="text-sm text-zinc-500 dark:text-zinc-400">
                        Téléchargement en cours...
                    </div>
                </div>
            </div>

        </flux:card>
        </form>

        {{-- Bloc : informations personnelles --}}
        <form wire:submit="save" class="space-y-6">
        <flux:card class="space-y-6">
            <div class="space-y-1">
                <flux:heading size="lg">Informations personnelles</flux:heading>
                <flux:text>Mettez à jour votre nom et votre numéro de téléphone.</flux:text>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <flux:input
                        wire:model="form.first_name"
                        name="first_name"
                        type="text"
                        label="Prénom"
                        autocomplete="given-name"
                        required
                    />
                    <flux:error name="form.first_name" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.last_name"
                        name="last_name"
                        type="text"
                        label="Nom"
                        autocomplete="family-name"
                        required
                    />
                    <flux:error name="form.last_name" />
                </div>

                <div>
                    <flux:input
                        wire:model="form.phone"
                        name="phone"
                        type="tel"
                        label="Téléphone"
                        placeholder="+33 1 23 45 67 89"
                        autocomplete="tel"
                    />
                    <flux:error name="form.phone" />
                </div>

                @if (auth()->user()->isStudent())
                    <div>
                        <flux:field>
                            <flux:label>Filière</flux:label>
                            <flux:select wire:model="form.filiere_id" name="filiere_id" placeholder="Choisir une filière">
                                @foreach ($filieres as $filiere)
                                    <flux:select.option :value="$filiere->id">
                                        {{ $filiere->code }} — {{ $filiere->name }}
                                    </flux:select.option>
                                @endforeach
                            </flux:select>
                            <flux:error name="form.filiere_id" />
                        </flux:field>
                    </div>
                @endif
            </div>

            <div class="flex justify-end">
                <flux:button
                    type="submit"
                    variant="primary"
                    icon="check"
                    wire:loading.attr="disabled"
                    wire:target="save"
                >
                    Enregistrer les informations
                </flux:button>
            </div>
        </flux:card>
        </form>

        <livewire:profile.update-email />
    </div>

    <livewire:profile.update-password />

    <livewire:profile.delete-account />
</div>
