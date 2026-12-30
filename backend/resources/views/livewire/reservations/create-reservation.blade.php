<div class="max-w-3xl mx-auto space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
            Créer une réservation
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Remplissez les informations pour demander une réservation de salle.
        </p>
    </div>

    <form wire:submit="save" class="space-y-6">

        <div>
            <label for="salle_id" class="block text-sm font-medium mb-2">
                Salle
            </label>

            <select
                id="salle_id"
                wire:model="form.salle_id"
                class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
            >
                <option value="">Sélectionner une salle</option>

                @foreach ($salles as $salle)
                    <option value="{{ $salle->id }}">
                        {{ $salle->name }}
                    </option>
                @endforeach
            </select>

            @error('form.salle_id')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title" class="block text-sm font-medium mb-2">
                Titre
            </label>

            <input
                id="title"
                type="text"
                wire:model="form.title"
                placeholder="Exemple : Réunion du club"
                class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
            >

            @error('form.title')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium mb-2">
                Description
            </label>

            <textarea
                id="description"
                wire:model="form.description"
                rows="4"
                placeholder="Décrivez l'objet de la réservation..."
                class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
            ></textarea>

            @error('form.description')
                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="start_time" class="block text-sm font-medium mb-2">
                    Date et heure de début
                </label>

                <input
                    id="start_time"
                    type="datetime-local"
                    wire:model="form.start_time"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                >

                @error('form.start_time')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="end_time" class="block text-sm font-medium mb-2">
                    Date et heure de fin
                </label>

                <input
                    id="end_time"
                    type="datetime-local"
                    wire:model="form.end_time"
                    class="w-full rounded-lg border-gray-300 dark:border-gray-700 dark:bg-gray-800"
                >

                @error('form.end_time')
                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <a
                href="{{ route('reservations.index') }}"
                wire:navigate
                class="px-4 py-2 rounded-lg border border-gray-300 text-gray-700"
            >
                Annuler
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="px-5 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50"
            >
                <span wire:loading.remove>Envoyer la demande</span>
                <span wire:loading>Envoi en cours...</span>
            </button>
        </div>

    </form>
</div>
