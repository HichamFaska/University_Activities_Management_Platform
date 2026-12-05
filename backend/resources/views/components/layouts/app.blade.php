<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? config('app.name') }}</title>

        @fluxAppearance
        @fonts
        @livewireStyles
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">

        {{-- Sidebar --}}
        <flux:sidebar sticky collapsible="mobile" class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">

            <flux:sidebar.header>
                <flux:sidebar.brand href="{{ route('dashboard') }}" name="N7 Activities">
                    <flux:icon.academic-cap variant="outline" />
                </flux:sidebar.brand>

                <flux:sidebar.toggle class="lg:hidden" icon="x-mark" inset="right" />
            </flux:sidebar.header>

            <flux:sidebar.nav>

                <flux:sidebar.group heading="Principal">
                    <flux:sidebar.item
                        icon="squares-2x2"
                        href="{{ route('dashboard') }}"
                        :current="request()->routeIs('dashboard')"
                    >
                        Tableau de bord
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group heading="Gestion">
                    <flux:sidebar.item icon="building-office-2" href="#">
                        Clubs
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="users" href="#">
                        Membres
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="calendar-days" href="#">
                        Activités
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="calendar-days" href="#">
                        Réservations
                    </flux:sidebar.item>
                </flux:sidebar.group>

                <flux:sidebar.group heading="Administration">
                    <flux:sidebar.item icon="user" href="#">
                        Utilisateurs
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="shield-check"
                        href="{{ route('roles.index') }}"
                        :current="request()->routeIs('roles.*')"
                    >
                        Rôles et permissions
                    </flux:sidebar.item>

                    <flux:sidebar.item icon="document-text" href="#">
                        Documents
                    </flux:sidebar.item>
                </flux:sidebar.group>

            </flux:sidebar.nav>

            <flux:sidebar.spacer />

            <flux:sidebar.nav>
                <flux:sidebar.item icon="cog-6-tooth" href="#">
                    Paramètres
                </flux:sidebar.item>
            </flux:sidebar.nav>

        </flux:sidebar>

        {{-- Header / topbar --}}
        <flux:header class="border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">

            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:button variant="subtle" square icon="bell" />

            <flux:dropdown position="bottom" align="end">
                <flux:profile
                    name="Administrateur"
                    description="Administration"
                    avatar="https://i.pravatar.cc/100?img=12"
                />

                <flux:menu>
                    <flux:menu.item icon="user">
                        Mon profil
                    </flux:menu.item>

                    <flux:menu.item icon="cog-6-tooth">
                        Paramètres
                    </flux:menu.item>

                    <flux:menu.separator />

                    <flux:menu.item icon="arrow-right-start-on-rectangle">
                        Déconnexion
                    </flux:menu.item>
                </flux:menu>
            </flux:dropdown>

        </flux:header>

        {{-- Main --}}
        <flux:main container>
            {{ $slot }}
        </flux:main>

        {{-- Flux toast host --}}
        <flux:toast position="top end" />

        {{-- Show session flash messages as toasts --}}
        @php
            $flashToasts = [
                'success' => 'success',
                'warning' => 'warning',
                'error' => 'danger',
                'info' => 'info',
            ];
        @endphp

        @foreach ($flashToasts as $flashKey => $toastVariant)
            @if (session()->has($flashKey))
                <div
                    class="hidden"
                    x-data
                    x-init="$nextTick(() => $dispatch('toast-show', {
                        slots: { text: @js(session($flashKey)) },
                        dataset: { variant: @js($toastVariant) },
                        duration: 5000,
                    }))"
                ></div>
            @endif
        @endforeach

        @livewireScripts
        @fluxScripts
    </body>
</html>
