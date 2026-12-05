
<x-layouts.guest title="Register">

    <div class="flex min-h-screen items-center justify-center px-6 py-8">

        <div class="w-full max-w-md space-y-6">

            <div class="space-y-2 text-center">
                <flux:heading size="xl">
                    Create an account
                </flux:heading>

                <flux:text>
                    Enter your details to create your account.
                </flux:text>
            </div>

            <form method="POST" action="{{ url('/register') }}"
                  class="space-y-6">

                @csrf

                <flux:input
                    name="name"
                    type="text"
                    label="Full name"
                    placeholder="Full name"
                    :value="old('name')"
                    required
                />

                <flux:input
                    name="email"
                    type="email"
                    label="Email address"
                    placeholder="email@example.com"
                    :value="old('email')"
                    required
                />

                <flux:input
                    name="password"
                    type="password"
                    label="Password"
                    placeholder="Password"
                    viewable
                    required
                />

                <flux:input
                    name="password_confirmation"
                    type="password"
                    label="Confirm password"
                    placeholder="Confirm password"
                    viewable
                    required
                />

                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full">
                    Create account
                </flux:button>

            </form>

            <flux:text class="text-center">
                Already have an account?
                <flux:link href="{{ url('/login') }}">
                    Log in
                </flux:link>
            </flux:text>

        </div>

    </div>

</x-layouts.guest>
