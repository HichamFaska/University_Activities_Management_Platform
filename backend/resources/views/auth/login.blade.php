<x-layouts.guest>
    <div class="min-h-screen flex items-center justify-center px-6 py-12"
         style="background-color: #181818;">

        <div style="width: 100%; max-width: 440px; margin: 0 auto;">

            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">
                    N7 Activities
                </h1>
                <p class="mt-2 text-sm text-gray-400">
                    University Activities Management Platform
                </p>
            </div>

            <!-- Login Card -->
            <div class="rounded-xl p-8 shadow-2xl"
                 style="background-color: #ffffff;">

                <h2 class="text-2xl font-bold mb-2"
                    style="color: #18181b;">
                    Welcome back
                </h2>

                <p class="text-sm mb-7"
                   style="color: #71717a;">
                    Sign in to access your account.
                </p>

                <form method="POST" action="#">
                    @csrf

                    <div class="space-y-5">

                        <!-- Email -->
                        <div>
                            <label for="email"
                                   class="block text-sm font-medium mb-2"
                                   style="color: #27272a;">
                                Email address
                            </label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                placeholder="name@example.com"
                                required
                                autocomplete="email"
                                class="w-full rounded-lg px-4 py-3 text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                style="background: #ffffff; color: #18181b; border-color: #d4d4d8;"
                            >
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password"
                                   class="block text-sm font-medium mb-2"
                                   style="color: #27272a;">
                                Password
                            </label>

                            <input
                                id="password"
                                name="password"
                                type="password"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                                class="w-full rounded-lg px-4 py-3 text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                style="background: #ffffff; color: #18181b; border-color: #d4d4d8;"
                            >
                        </div>

                        <!-- Remember / Forgot password -->
                        <div class="flex items-center justify-between gap-3">

                            <label class="flex items-center gap-2 text-sm"
                                   style="color: #52525b;">
                                <input
                                    type="checkbox"
                                    name="remember"
                                    class="rounded border-gray-300"
                                >
                                Remember me
                            </label>

                            <flux:link href="/forgot-password">
                                Forgot password?
                            </flux:link>

                        </div>

                        <!-- Submit -->
                        <flux:button
                            type="submit"
                            variant="primary"
                            class="w-full">
                            Sign in
                        </flux:button>

                    </div>
                </form>

                <!-- Register link -->
                <div class="mt-7 text-center text-sm"
                     style="color: #52525b;">
                    Don't have an account?
                    <flux:link href="{{ route('register') }}">
                        Create an account
                    </flux:link>
                </div>

            </div>

            <!-- Footer -->
            <p class="mt-6 text-center text-xs text-gray-400">
                © {{ date('Y') }} N7 Activities. All rights reserved.
            </p>

        </div>
    </div>
</x-layouts.guest>
