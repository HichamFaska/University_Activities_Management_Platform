<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="auth-user-id" content="{{ auth()->id() }}">

    <title>{{ config('app.name', 'N7 Activities') }}</title>

    @fluxAppearance
    @fonts

    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen dark:bg-zinc-800 antialiased">

    {{-- Sidebar --}}
    <flux:sidebar
        sticky
        collapsible
        class="bg-white dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700"
    >
        <flux:sidebar.header>
            <flux:sidebar.brand
                href="{{ route('dashboard') }}"
                name="N7 Activities"
                wire:navigate
            >
                <flux:icon.academic-cap variant="outline" />
            </flux:sidebar.brand>

            <flux:sidebar.collapse />
        </flux:sidebar.header>

        <flux:sidebar.nav>
            <flux:sidebar.group
                heading="Principal"
                class="in-data-flux-sidebar-collapsed-desktop:flex! [&>div:first-child]:in-data-flux-sidebar-collapsed-desktop:hidden"
            >
                <flux:sidebar.item
                    icon="squares-2x2"
                    href="{{ route('dashboard') }}"
                    :current="request()->routeIs('dashboard')"
                    class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                    wire:navigate
                >
                    Tableau de bord
                </flux:sidebar.item>
            </flux:sidebar.group>

            <flux:sidebar.group
                heading="Gestion"
                class="in-data-flux-sidebar-collapsed-desktop:flex! [&>div:first-child]:in-data-flux-sidebar-collapsed-desktop:hidden"
            >
                @can('viewAny', \App\Models\Club::class)
                    <flux:sidebar.item
                        icon="building-office-2"
                        href="{{ route('clubs.index') }}"
                        :current="request()->routeIs('clubs.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Clubs
                    </flux:sidebar.item>
                @endcan

                @can('viewAny', \App\Models\Activity::class)
                    <flux:sidebar.item
                        icon="calendar-days"
                        href="{{ route('activities.index') }}"
                        :current="request()->routeIs('activities.index', 'activities.show', 'activities.participants', 'activities.edit')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Activités
                    </flux:sidebar.item>

                    <flux:sidebar.item
                        icon="calendar"
                        href="{{ route('calendar.index') }}"
                        :current="request()->routeIs('calendar.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Calendrier
                    </flux:sidebar.item>
                @endcan

                @if (auth()->user()->can('viewValidation', \App\Models\Activity::class) || auth()->user()->can('viewValidation', \App\Models\Reservation::class))
                    <flux:sidebar.group
                        heading="Validations"
                        icon="clipboard-document-check"
                        expandable
                        :expanded="request()->routeIs('activities.validations', 'reservations.validations')"
                    >
                        @can('viewValidation', \App\Models\Activity::class)
                            <flux:sidebar.item
                                href="{{ route('activities.validations') }}"
                                :current="request()->routeIs('activities.validations')"
                                class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                                wire:navigate
                            >
                                Activités
                            </flux:sidebar.item>
                        @endcan

                        @can('viewValidation', \App\Models\Reservation::class)
                            <flux:sidebar.item
                                href="{{ route('reservations.validations') }}"
                                :current="request()->routeIs('reservations.validations')"
                                class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                                wire:navigate
                            >
                                Réservations
                            </flux:sidebar.item>
                        @endcan
                    </flux:sidebar.group>
                @endif

                @can('viewAny', \App\Models\Filiere::class)
                    <flux:sidebar.item
                        icon="academic-cap"
                        href="{{ route('filieres.index') }}"
                        :current="request()->routeIs('filieres.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Filières
                    </flux:sidebar.item>
                @endcan
                @can('viewAny', \App\Models\Salle::class)
                    <flux:sidebar.item
                        icon="home-modern"
                        href="{{ route('salles.index') }}"
                        :current="request()->routeIs('salles.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Salles
                    </flux:sidebar.item>
                @endcan

                @can('viewAny', \App\Models\Reservation::class)
                    <flux:sidebar.item
                        icon="calendar"
                        href="{{ route('reservations.index') }}"
                        :current="request()->routeIs('reservations.index')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Réservations
                    </flux:sidebar.item>
                @endcan
            </flux:sidebar.group>

            <flux:sidebar.group
                class="in-data-flux-sidebar-collapsed-desktop:flex! [&>div:first-child]:in-data-flux-sidebar-collapsed-desktop:hidden"
            >
                @can('viewAny', \App\Models\User::class)
                    <flux:sidebar.item
                        icon="user"
                        href="{{ route('users.index') }}"
                        :current="request()->routeIs('users.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Utilisateurs
                    </flux:sidebar.item>
                @endcan

                @can('viewAny', \App\Models\Position::class)
                    <flux:sidebar.item
                        icon="briefcase"
                        href="{{ route('positions.index') }}"
                        :current="request()->routeIs('positions.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Postes
                    </flux:sidebar.item>
                @endcan

                @can('viewAny', \App\Models\Role::class)
                    <flux:sidebar.item
                        icon="shield-check"
                        href="{{ route('roles.index') }}"
                        :current="request()->routeIs('roles.*')"
                        class="data-current:bg-black! data-current:text-white! hover:data-current:text-white! data-current:border-black! dark:data-current:bg-black! dark:data-current:text-white! dark:hover:data-current:text-white! dark:data-current:border-black!"
                        wire:navigate
                    >
                        Rôles et permissions
                    </flux:sidebar.item>
                @endcan
            </flux:sidebar.group>
        </flux:sidebar.nav>

        <flux:sidebar.spacer />

        {{-- Profil utilisateur --}}
        <flux:dropdown position="top" align="start">
            <flux:sidebar.profile
                :name="auth()->user()->full_name"
                :description="auth()->user()->role->name"
                :avatar="auth()->user()->avatar_url"
            />

            <flux:menu>
                <flux:menu.item
                    icon="user"
                    href="{{ route('profile') }}"
                    wire:navigate
                >
                    Mon profil
                </flux:menu.item>

                <flux:menu.separator />

                <livewire:auth.logout />
            </flux:menu>
        </flux:dropdown>
    </flux:sidebar>

    {{-- Header --}}
    <flux:header class="border-b border-zinc-200 bg-white dark:border-zinc-700 dark:bg-zinc-800">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

        <flux:spacer />

        <livewire:notifications.notification-bell />

        {{-- Profil utilisateur --}}
        <flux:dropdown position="bottom" align="end">
            <flux:button
                variant="subtle"
                square
                aria-label="Ouvrir le menu du profil"
                class="!p-0"
            >
                <flux:avatar
                    :src="auth()->user()->avatar_url"
                    :name="auth()->user()->full_name"
                    class="cursor-pointer"
                />
            </flux:button>

            <flux:menu>
                <flux:menu.item
                    icon="user"
                    href="{{ route('profile') }}"
                    wire:navigate
                >
                    Mon profil
                </flux:menu.item>

                <flux:menu.separator />

                <livewire:auth.logout />
            </flux:menu>
        </flux:dropdown>

        <livewire:auth.logout-confirmation />
    </flux:header>

    {{-- Contenu principal --}}
    <flux:main container>
        {{ $slot }}
    </flux:main>

    {{-- Toasts --}}
    @persist('toast')
        <flux:toast position="top end" />
    @endpersist

    @livewireScripts
    @fluxScripts

</body>
</html>
