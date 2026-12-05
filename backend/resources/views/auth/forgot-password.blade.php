
<x-layouts.guest>
    <div class="min-h-screen flex items-center justify-center px-6 py-12"
         style="background-color: #181818;">

        <div style="width: 100%; max-width: 440px; margin: 0 auto;">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">
                    N7 Activities
                </h1>
                <p class="mt-2 text-sm text-gray-400">
                    Plateforme de gestion des activités universitaires
                </p>
            </div>

            <div class="rounded-xl p-8 shadow-2xl"
                 style="background-color: #ffffff;">

                <h2 class="text-2xl font-bold mb-2"
                    style="color: #18181b;">
                    Mot de passe oublié ?
                </h2>

                <p class="text-sm mb-7"
                   style="color: #71717a;">
                    Saisissez votre adresse e-mail et nous vous enverrons un lien de réinitialisation de votre mot de passe.
                </p>

                <form method="POST" action="#">
                    @csrf

                    <flux:input
                        name="email"
                        type="email"
                        label="Adresse e-mail"
                        placeholder="nom@exemple.com"
                        required
                    />

                    <flux:button type="submit" variant="primary"
                                 class="w-full mt-6">
                        Envoyer le lien de réinitialisation
                    </flux:button>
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
