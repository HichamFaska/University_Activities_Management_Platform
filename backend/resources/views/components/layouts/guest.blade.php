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
    <body>
        {{ $slot }}

        <flux:toast position="top end" />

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
                    x-init="$nextTick(() => $flux.toast(@js(session($flashKey)), {
                        variant: @js($toastVariant),
                        duration: 10000,
                    }))"
                ></div>
            @endif
        @endforeach

        @livewireScripts
        @fluxScripts
    </body>
</html>
