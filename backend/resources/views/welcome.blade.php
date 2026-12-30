<x-layouts.guest title="N7 Activities">
    <div class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

        {{-- Navigation --}}
        <header class="sticky top-0 z-50 bg-white/85 backdrop-blur-xl dark:border-white/10 dark:bg-zinc-950/85">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="leading-tight">
                        <span class="block text-sm font-semibold tracking-tight">N7 Activities</span>
                        <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">
                            Vie estudiantine
                        </span>
                    </span>
                </a>
            </div>
        </header>

        <main>
            {{-- Appel à l'action --}}

            <section id="rejoindre" class="flex min-h-[calc(100vh-4rem)] items-center justify-center bg-white px-4 py-20 dark:bg-zinc-950">
                <div class="mx-auto w-full max-w-3xl text-center">

                    <h2 class="text-balance text-3xl font-semibold tracking-tight sm:text-5xl">
                        Prêt à faire vivre la vie estudiantine ?
                    </h2>

                    <p class="mx-auto mt-6 max-w-2xl text-pretty text-base leading-relaxed text-zinc-600 dark:text-zinc-400">
                        Rejoignez la plateforme qui relie l'ADE, les clubs et l'administration autour d'un même
                        objectif : des activités mieux organisées, mieux suivies et mieux valorisées.
                    </p>

                    <div class="mt-10 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <flux:button
                            href="{{route('login')}}"
                            variant="primary"
                            icon:trailing="arrow-right"
                            class="w-full sm:w-auto"
                            wire:navigate
                        >
                            Se connecter
                        </flux:button>

                        <flux:button
                            href="{{ route('about') }}"
                            variant="ghost"
                            icon="squares-2x2"
                            class="w-full sm:w-auto"
                            wire:navigate
                        >
                            À propos de nous
                        </flux:button>
                    </div>

                </div>
            </section>
        </main>
    </div>
</x-layouts.guest>
