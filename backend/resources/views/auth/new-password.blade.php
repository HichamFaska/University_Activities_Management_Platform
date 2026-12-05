<x-layouts.guest>
    <div class="min-h-screen flex items-center justify-center px-6 py-12"
         style="background-color: #181818;">

        <div style="width: 100%; max-width: 440px; margin: 0 auto;">

            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-white">N7 Activities</h1>
                <p class="mt-2 text-sm text-gray-400">
                    University Activities Management Platform
                </p>
            </div>

            <div class="rounded-xl p-8 shadow-2xl"
                 style="background-color: #ffffff;">

                <h2 class="text-2xl font-bold mb-2"
                    style="color: #18181b;">
                    Create a new password
                </h2>

                <p class="text-sm mb-7" style="color: #71717a;">
                    Enter and confirm your new password below.
                </p>

                <form method="POST" action="#">
                    @csrf

                    <div class="space-y-5">

                        <flux:input
                            name="password"
                            type="password"
                            label="New password"
                            placeholder="Enter your new password"
                            required
                        />

                        <flux:input
                            name="password_confirmation"
                            type="password"
                            label="Confirm new password"
                            placeholder="Confirm your new password"
                            required
                        />

                        <flux:button type="submit" variant="primary"
                                     class="w-full">
                            Reset password
                        </flux:button>

                    </div>
                </form>

                <div class="mt-7 text-center text-sm">
                    <flux:link href="{{ route('login') }}">
                        Back to sign in
                    </flux:link>
                </div>

            </div>

            <p class="mt-6 text-center text-xs text-gray-400">
                © {{ date('Y') }} N7 Activities. All rights reserved.
            </p>

        </div>
    </div>
</x-layouts.guest>