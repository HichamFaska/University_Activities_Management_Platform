<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trombinoscope — {{ $club->name }}</title>

    @vite(['resources/css/app.css'])

    <style>
        @page {
            size: A4 portrait;
            margin: 12mm;
        }
    </style>
</head>
<body class="bg-white font-sans text-zinc-900 antialiased [print-color-adjust:exact]">
    <main class="mx-auto max-w-[210mm] bg-white px-[12mm] py-[14mm] print:max-w-none print:p-0">
        <header class="text-center text-[#1f3864]">
            <h1 class="text-[21px] leading-tight font-bold tracking-wide uppercase">
                ENSET MOHAMMEDIA - SERVICE SCOLARITÉ
            </h1>
            <p class="mt-2.5 mb-3.5 text-sm">
                Plateforme de Gestion des Activités Parauniversitaires
            </p>
        </header>

        <div class="mb-5 border-t-2 border-[#1f3864]"></div>

        <div class="mb-3 flex flex-wrap items-end justify-between gap-5">
            <div>
                <h2 class="text-base font-bold tracking-wide text-zinc-900 uppercase">
                    Trombinoscope des membres
                </h2>
                <p class="mt-1 text-[13px] text-zinc-700">
                    {{ $club->name }}
                    @if ($club->acronym)
                        — {{ $club->acronym }}
                    @endif
                    @if ($club->parrain)
                        • Marraine/Parrain : {{ $club->parrain->full_name }}
                    @endif
                </p>
            </div>

            <div class="text-right text-[11.5px] leading-normal whitespace-nowrap text-zinc-700">
                {{ $members->count() }} {{ \Illuminate\Support\Str::plural('membre', $members->count()) }}<br>
                Généré le {{ $generatedAt->format('d/m/Y') }}
            </div>
        </div>

        <h3 class="mb-2 text-[12.5px] font-bold tracking-wide text-[#1f3864] uppercase">
            Bureau du club
        </h3>

        <table class="w-full border-collapse text-[11.5px]">
            <thead class="table-header-group">
                <tr>
                    <th class="w-8 border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-center text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">N°</th>
                    <th class="w-[92px] border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Photo</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Nom et prénom</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Poste / Mandat</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Filière</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Adhésion</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($officeMembers as $member)
                    @php
                        $position = $member->mandates->first()?->position?->name;
                        $filiere = $member->student?->filiere;
                    @endphp

                    <tr class="break-inside-avoid even:bg-zinc-50">
                        <td class="border border-zinc-300 p-2 text-center text-zinc-500">{{ $loop->iteration }}</td>

                        <td class="border border-zinc-300 p-2 text-center">
                            <div class="mx-auto h-[90px] w-[72px] overflow-hidden border border-zinc-300 bg-[#1f3864]">
                                @if ($member->avatar_url)
                                    <img src="{{ $member->avatar_url }}" alt="{{ $member->full_name }}" class="block h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[22px] font-bold text-white">
                                        {{ mb_substr($member->first_name, 0, 1) }}{{ mb_substr($member->last_name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </td>

                        <td class="border border-zinc-300 p-2 font-bold">{{ $member->full_name }}</td>

                        <td class="border border-zinc-300 p-2">
                            <span class="inline-block rounded-[3px] border border-[#c7d2e5] bg-[#eef2f8] px-1.5 py-0.5 text-[10.5px] font-semibold text-[#1f3864]">
                                {{ $position }}
                            </span>
                        </td>

                        <td class="border border-zinc-300 p-2">
                            @if ($filiere)
                                {{ $filiere->code ?: $filiere->name }}
                            @else
                                <span class="text-zinc-500">—</span>
                            @endif
                        </td>

                        <td class="border border-zinc-300 p-2">
                            @if ($member->pivot?->join_at)
                                {{ \Illuminate\Support\Carbon::parse($member->pivot->join_at)->format('d/m/Y') }}
                            @else
                                <span class="text-zinc-500">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-zinc-300 px-3 py-8 text-center text-zinc-500">
                            Aucun membre du bureau pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <h3 class="mt-6 mb-2 text-[12.5px] font-bold tracking-wide text-[#1f3864] uppercase">
            Membres
        </h3>

        <table class="w-full border-collapse text-[11.5px]">
            <thead class="table-header-group">
                <tr>
                    <th class="w-8 border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-center text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">N°</th>
                    <th class="w-[92px] border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Photo</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Nom et prénom</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Filière</th>
                    <th class="border border-zinc-400 bg-[#eef2f8] px-2 py-2 text-left text-[10.5px] font-bold tracking-wide text-[#1f3864] uppercase">Adhésion</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($members as $member)
                    @php
                        $filiere = $member->student?->filiere;
                    @endphp

                    <tr class="break-inside-avoid even:bg-zinc-50">
                        <td class="border border-zinc-300 p-2 text-center text-zinc-500">{{ $loop->iteration }}</td>

                        <td class="border border-zinc-300 p-2 text-center">
                            <div class="mx-auto h-[90px] w-[72px] overflow-hidden border border-zinc-300 bg-[#1f3864]">
                                @if ($member->avatar_url)
                                    <img src="{{ $member->avatar_url }}" alt="{{ $member->full_name }}" class="block h-full w-full object-cover">
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-[22px] font-bold text-white">
                                        {{ mb_substr($member->first_name, 0, 1) }}{{ mb_substr($member->last_name, 0, 1) }}
                                    </div>
                                @endif
                            </div>
                        </td>

                        <td class="border border-zinc-300 p-2 font-bold">{{ $member->full_name }}</td>

                        <td class="border border-zinc-300 p-2">
                            @if ($filiere)
                                {{ $filiere->code ?: $filiere->name }}
                            @else
                                <span class="text-zinc-500">—</span>
                            @endif
                        </td>

                        <td class="border border-zinc-300 p-2">
                            @if ($member->pivot?->join_at)
                                {{ \Illuminate\Support\Carbon::parse($member->pivot->join_at)->format('d/m/Y') }}
                            @else
                                <span class="text-zinc-500">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border border-zinc-300 px-3 py-8 text-center text-zinc-500">
                            Aucun membre actif dans ce club pour le moment.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <footer class="mt-3.5 flex justify-between gap-4 text-[10.5px] text-zinc-500">
            <span>{{ $club->name }} — Trombinoscope</span>
            <span>Généré le {{ $generatedAt->format('d/m/Y à H:i') }}</span>
        </footer>
    </main>

    <script>
        window.addEventListener('load', () => window.print());
    </script>
</body>
</html>
