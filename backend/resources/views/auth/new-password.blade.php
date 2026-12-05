
<x-layouts.guest>
    <div class="min-h-screen flex items-center justify-center px-6 py-12"
         style="background-color: #181818;">

        <div style="width: 100%; max-width: 440px; margin: 0 auto;">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">N7 Activities</h1>
                <p class="mt-2 text-sm text-gray-400">
                    Plateforme de gestion des activités universitaires
                </p>
            </div>

            <div class="rounded-xl p-8 shadow-2xl"
                 style="background-color: #ffffff;">

                <h2 class="text-2xl font-bold mb-2"
                    style="color: #18181b;">
                    Créer un nouveau mot de passe
                </h2>

                <p class="text-sm mb-7" style="color: #71717a;">
                    Saisissez et confirmez votre nouveau mot de passe ci-dessous.
                </p>

                <form method="POST" action="#">
                    @csrf

                    <div class="space-y-5">

                        <flux:input
                            name="password"
                            type="password"
                            label="Nouveau mot de passe"
                            placeholder="Saisissez votre nouveau mot de passe"
                            required
                        />

                        <flux:input
                            name="password_confirmation"
                            type="password"
                            label="Confirmer le nouveau mot de passe"
                            placeholder="Confirmez votre nouveau mot de passe"
                            required
                        />

                        <flux:button type="submit" variant="primary"
                                     class="w-full">
                            Réinitialiser le mot de passe
                        </flux:button>

                    </div>
                </form>

                <div class="mt-7 text-center text-sm">
                    <flux:link href="{{ route('login') }}">
                        Retour à la connexion
                    </flux:link>
                </div>

            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                © {{ date('Y') }} N7 Activities. Tous droits réservés.
            </p>

        </div>
    </div>
</x-layouts.guest>
