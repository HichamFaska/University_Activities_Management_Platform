
<x-layouts.guest title="Inscription">

    <div class="flex min-h-screen items-center justify-center px-6 py-8">

        <div class="w-full max-w-md space-y-6">

            <div class="space-y-2 text-center">
                <flux:heading size="xl">
                    Créer un compte
                </flux:heading>

                <flux:text>
                    Renseignez vos informations pour créer votre compte.
                </flux:text>
            </div>

            <form method="POST" action="{{ url('/register') }}"
                  class="space-y-6">

                @csrf

                <flux:input
                    name="first_name"
                    type="text"
                    label="Prénom"
                    placeholder="Prénom"
                    :value="old('first_name')"
                    required
                />

                 <flux:input
                     name="last_name"
                     type="text"
                     label="Nom"
                     placeholder="Nom"
                     :value="old('last_name')"
                     required
                     />
                <flux:input
                    name="email"
                    type="email"
                    label="Adresse e-mail"
                    placeholder="email@exemple.com"
                    :value="old('email')"
                    required
                />

                <flux:input
                    name="password"
                    type="password"
                    label="Mot de passe"
                    placeholder="Mot de passe"
                    viewable
                    required
                />

                <flux:input
                    name="password_confirmation"
                    type="password"
                    label="Confirmer le mot de passe"
                    placeholder="Confirmer le mot de passe"
                    viewable
                    required
                />

                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full">
                    Créer un compte
                </flux:button>

            </form>

            <flux:text class="text-center">
                  Vous avez déjà un compte ?
                <flux:link href="{{ url('/login') }}">
                    Se connecter
                </flux:link>
            </flux:text>

        </div>

    </div>

</x-layouts.guest>
