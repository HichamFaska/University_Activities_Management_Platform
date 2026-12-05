
<x-layouts.guest title="Login">

    <div class="flex min-h-screen items-center justify-center px-6">

        <div class="w-full max-w-md space-y-6">

            <div class="space-y-2 text-center">
                <flux:heading size="xl">
                    Log in to your account
                </flux:heading>

                <flux:text>
                    Enter your email and password to log in.
                </flux:text>
            </div>

            <form method="POST" action="{{ url('/login') }}"
                  class="space-y-6">

                @csrf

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

                <flux:checkbox
                    name="remember"
                    label="Remember me"
                />

                <flux:button
                    type="submit"
                    variant="primary"
                    class="w-full">
                    Log in
                </flux:button>

            </form>

            <flux:text class="text-center">
                Don't have an account?
                <flux:link href="{{ url('/register') }}">
                    Sign up
                </flux:link>
            </flux:text>

        </div>

    </div>

</x-layouts.guest>
