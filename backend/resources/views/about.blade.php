<x-layouts.guest title="À propos · N7 Activities">
    <div class="min-h-screen bg-zinc-50 text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">

        <header class="border-b border-zinc-200 bg-white dark:border-white/10 dark:bg-zinc-950">
            <div class="mx-auto flex h-16 max-w-4xl items-center justify-between gap-4 px-4 sm:px-6">
                <a href="{{ route('home') }}" class="leading-tight">
                    <span class="block text-sm font-semibold tracking-tight">N7 Activities</span>
                    <span class="block text-[10px] font-semibold uppercase tracking-[0.18em] text-zinc-500 dark:text-zinc-400">
                        Vie estudiantine
                    </span>
                </a>

                <flux:button href="{{ route('home') }}" variant="ghost" size="sm" icon="arrow-left" wire:navigate>
                    Accueil
                </flux:button>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-4 py-12 sm:px-6">
            @include('partials.about-content')
        </main>
    </div>
</x-layouts.guest>
