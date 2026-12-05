
<x-layouts.guest>
    <div class="min-h-screen flex items-center justify-center px-6 py-12"
         style="background-color: #181818;">

        <div style="width: 100%; max-width: 440px; margin: 0 auto;">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">
                    N7 Activities
                </h1>
                <p class="mt-2 text-sm text-gray-400">
                    University Activities Management Platform
                </p>
            </div>

            <div class="rounded-xl p-8 shadow-2xl"
                 style="background-color: #ffffff;">

                <h2 class="text-2xl font-bold mb-2"
                    style="color: #18181b;">
                    Create an account
                </h2>

                <p class="text-sm mb-7" style="color: #71717a;">
                    Join N7 Activities and get started.
                </p>

                <form method="POST" action="#">
                    @csrf

                    <div class="space-y-5">

                        <div>
                            <label for="name" class="block text-sm font-medium mb-2"
                                   style="color: #27272a;">
                                Full name
                            </label>
                            <input id="name" name="name" type="text"
                                   placeholder="Your full name" required
                                   autocomplete="name"
                                   class="w-full rounded-lg px-4 py-3 text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background: #ffffff; color: #18181b; border-color: #d4d4d8;">
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium mb-2"
                                   style="color: #27272a;">
                                Email address
                            </label>
                            <input id="email" name="email" type="email"
                                   placeholder="name@example.com" required
                                   autocomplete="email"
                                   class="w-full rounded-lg px-4 py-3 text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background: #ffffff; color: #18181b; border-color: #d4d4d8;">
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium mb-2"
                                   style="color: #27272a;">
                                Password
                            </label>
                            <input id="password" name="password" type="password"
                                   placeholder="Create a password" required
                                   autocomplete="new-password"
                                   class="w-full rounded-lg px-4 py-3 text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background: #ffffff; color: #18181b; border-color: #d4d4d8;">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium mb-2"
                                   style="color: #27272a;">
                                Confirm password
                            </label>
                            <input id="password_confirmation"
                                   name="password_confirmation" type="password"
                                   placeholder="Confirm your password" required
                                   autocomplete="new-password"
                                   class="w-full rounded-lg px-4 py-3 text-sm border focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   style="background: #ffffff; color: #18181b; border-color: #d4d4d8;">
                        </div>

                        <flux:button type="submit" variant="primary" class="w-full">
                            Create account
                        </flux:button>

                    </div>
                </form>

                <div class="mt-7 text-center text-sm" style="color: #52525b;">
                    Already have an account?
                    <flux:link href="{{ route('login') }}">
                        Sign in
                    </flux:link>
                </div>

            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                © {{ date('Y') }} N7 Activities. All rights reserved.
            </p>

        </div>
    </div>
</x-layouts.guest>
