<div class="flex min-h-screen items-center justify-center px-4 py-6 sm:px-6">
    <div
        class="w-full max-w-sm space-y-5 text-center"
        x-data="{ seconds: 5 }"
        x-init="
            const countdown = setInterval(() => {
                seconds--;

                if (seconds <= 0) {
                    clearInterval(countdown);
                    $refs.loginLink.click();
                }
            }, 1000);
        "
    >
        <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-emerald-100 text-emerald-600 dark:bg-emerald-950 dark:text-emerald-300">
            <flux:icon.check-circle class="size-8" />
        </div>

        <div class="space-y-2">
            <flux:heading size="xl">Félicitations !</flux:heading>
            <flux:text>
                Votre mot de passe a été modifié avec succès. Vous pouvez maintenant vous connecter avec votre nouveau mot de passe.
            </flux:text>
        </div>

        <flux:text>
            <span x-text="seconds"></span> seconde(s)
        </flux:text>

        <flux:button
            href="{{ route('login') }}"
            wire:navigate
            x-ref="loginLink"
            variant="primary"
            icon="arrow-right"
            class="w-full"
        >
            Se connecter maintenant
        </flux:button>
    </div>
</div>
