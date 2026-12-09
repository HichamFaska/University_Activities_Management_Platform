
<div class="flex min-h-screen items-center justify-center px-4 py-8">
    <div class="w-full max-w-md space-y-6 text-center">

        <div class="mx-auto flex size-16 items-center justify-center rounded-full bg-blue-50 dark:bg-blue-500/10">
            <flux:icon.envelope class="size-8 text-blue-600 dark:text-blue-400" />
        </div>

        <div class="space-y-2">
            <flux:heading size="xl">
                Vérifiez votre adresse e-mail
            </flux:heading>

            <flux:text>
                Votre compte est presque prêt ! Nous avons envoyé
                un lien de vérification à l'adresse suivante :
            </flux:text>

            <flux:text class="font-semibold text-zinc-900 dark:text-white">
                {{ auth()->user()->email }}
            </flux:text>
        </div>

        <form wire:submit="resend" class="space-y-3">
            <flux:button
                type="submit"
                variant="primary"
                class="w-full"
                wire:loading.attr="disabled"
                wire:target="resend"
            >
                <span wire:loading.remove wire:target="resend">
                    Renvoyer le lien de vérification
                </span>

                <span wire:loading wire:target="resend">
                    Envoi en cours...
                </span>
            </flux:button>
        </form>

        <flux:text size="sm" class="text-zinc-500">
            Vous n'avez pas reçu l'e-mail ? <br>
            Vérifiez votre dossier de courriers indésirables
            ou réessayez dans quelques instants.
        </flux:text>

    </div>
</div>
