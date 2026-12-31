<div class="space-y-6">
    {{-- En-tête --}}
    <div class="flex items-center gap-2">
        <flux:icon.squares-2x2 variant="micro" class="size-5 text-zinc-500" />
        <flux:heading size="lg">Tableau de bord</flux:heading>
    </div>

    @if ($needsFiliere)
        <div class="flex flex-col gap-4 rounded-md border border-amber-200 bg-amber-50 p-4 sm:flex-row sm:items-center sm:justify-between dark:border-amber-500/30 dark:bg-amber-500/10">
            <div class="flex items-start gap-3">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-600 dark:bg-amber-500/20 dark:text-amber-400">
                    <flux:icon.exclamation-triangle class="size-5" />
                </span>

                <div class="space-y-0.5">
                    <a href="{{ route('profile') }}" wire:navigate class="inline-block">
                        <flux:heading class="font-bold! text-amber-900! underline decoration-1 underline-offset-2 hover:text-amber-700! dark:text-amber-200! dark:hover:text-amber-100!">
                            Filière manquante
                        </flux:heading>
                    </a>

                    <flux:text class="text-amber-800! dark:text-amber-300!">
                        Vous n'avez pas encore renseigné votre filière. Complétez votre profil pour accéder à toutes les fonctionnalités.
                    </flux:text>
                </div>
            </div>
        </div>
    @endif
    @include('livewire.dashboard.partials.activity-stats')
    
</div>
