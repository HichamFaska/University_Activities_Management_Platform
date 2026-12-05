
<x-layouts.guest title="Connexion">

    <div class="flex min-h-screen items-center justify-center px-6">

        <div class="w-full max-w-md space-y-6">

            <div class="space-y-2 text-center">
                <flux:heading size="xl">
                   Connectez-vous à votre compte
                </flux:heading>

                <flux:text>
                    Saisissez votre adresse e-mail et votre mot de passe pour vous connecter.
                </flux:text>
            </div>

            <form method="POST" action="{{ url('/login') }}"
                  class="space-y-6">

                @csrf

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
                <div class="text-right">
                     <flux:link href="{{ url('/forgot-password') }}">
                         Mot de passe oublié ?
                     </flux:link>
                </div>
                <flux:checkbox
                    name="remember"
                    label="Se souvenir de moi"
                />

                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full">
                    Se connecter
                </flux:button>

            </form>

            <flux:text class="text-center">
               Pas encore de compte ?
               <flux:link href="{{ url('/register') }}">
                   S'inscrire
               </flux:link>
            </flux:text>

        </div>

    </div>

</x-layouts.guest>
