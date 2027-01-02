<div class="mx-auto max-w-7xl space-y-8">
    {{-- Breadcrumbs --}}
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('dashboard')" wire:navigate>
            Tableau de bord
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item :href="route('activities.index')" wire:navigate>
            Activités
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>
            {{ $activity->title }}
        </flux:breadcrumbs.item>
    </flux:breadcrumbs>

    {{-- Hero --}}
    <flux:card class="overflow-hidden p-0!">
        <div class="grid lg:grid-cols-5">
            {{-- Image --}}
            <div class="flex min-h-72 items-center justify-center border-b border-zinc-200 bg-zinc-50 p-5 sm:min-h-96 sm:p-8 lg:col-span-3 lg:border-b-0 lg:border-r dark:border-zinc-700 dark:bg-zinc-900/50">
                @if ($activity->cover_url)
                    <a
                        href="{{ $activity->cover_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="block max-w-full cursor-zoom-in"
                        title="Ouvrir l'image dans un nouvel onglet"
                    >
                        <img
                            src="{{ $activity->cover_url }}"
                            alt="Couverture de {{ $activity->title }}"
                            class="mx-auto block max-h-[28rem] w-auto max-w-full object-contain"
                        >
                    </a>
                @else
                    <div class="flex flex-col items-center gap-3 text-zinc-400 dark:text-zinc-500">
                        <flux:icon.photo class="size-14" />
                        <flux:text>Aucune image de couverture</flux:text>
                    </div>
                @endif
            </div>

            {{-- Summary --}}
            <div class="flex flex-col gap-5 p-6 sm:p-8 lg:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:badge
                            size="sm"
                            :color="$activity->status->color()"
                            :icon="$activity->status->icon()"
                        >
                            {{ $activity->status->label() }}
                        </flux:badge>

                        @if ($activity->capacity)
                            <flux:badge size="sm" color="zinc" icon="users">
                                {{ $activity->capacity }} places
                            </flux:badge>
                        @endif
                    </div>

                    @canany(['update', 'delete'], $activity)
                        <flux:dropdown position="bottom" align="end">
                            <flux:button
                                size="sm"
                                variant="subtle"
                                icon="ellipsis-horizontal"
                                square
                                tooltip="Actions"
                            />

                            <flux:menu>
                                @can('update', $activity)
                                    <flux:menu.item
                                        :href="route('activities.edit', $activity)"
                                        icon="pencil-square"
                                        wire:navigate
                                    >
                                        Modifier
                                    </flux:menu.item>
                                @endcan

                                @can('delete', $activity)
                                    <flux:menu.separator />

                                    <livewire:activities.delete-activity
                                        :activity="$activity"
                                        redirect-to="activities.index"
                                        :in-menu="true"
                                        :key="'delete-activity-show-'.$activity->id"
                                    />
                                @endcan
                            </flux:menu>
                        </flux:dropdown>
                    @endcanany
                </div>

                <div class="space-y-2">
                    <flux:heading size="xl">{{ $activity->title }}</flux:heading>

                    <div class="flex items-center gap-2 text-sm text-zinc-500 dark:text-zinc-400">
                        <flux:icon.calendar-days class="size-4" />
                        <span>Proposée le {{ $activity->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>

                {{-- Inscription --}}
                <livewire:activities.activity-registration :activity="$activity" :key="'activity-registration-'.$activity->id" />

                <flux:separator />

                {{-- Creator --}}
                <div class="flex items-center gap-3 rounded-xl border border-zinc-200 bg-zinc-50/60 p-3 dark:border-zinc-700 dark:bg-zinc-800/40">
                    <flux:avatar
                        :src="$activity->user?->avatar_url"
                        :name="$activity->user?->full_name ?? 'Organisation'"
                        :alt="$activity->user?->full_name ?? 'Organisation'"
                        :href="$activity->user ? route('users.show', $activity->user) : null"
                        wire:navigate
                        size="lg"
                        circle
                        class="shrink-0"
                    />

                    <div class="min-w-0">
                        <flux:description>Créée par</flux:description>
                        <flux:text variant="strong" class="truncate">
                            {{ $activity->user?->full_name ?? 'Organisation' }}
                        </flux:text>
                    </div>
                </div>

                {{-- Clubs --}}
                <div class="space-y-2 rounded-xl border border-zinc-200 bg-zinc-50/60 p-3 dark:border-zinc-700 dark:bg-zinc-800/40">
                    <flux:description>Clubs organisateurs</flux:description>

                    <div class="flex items-center gap-3">
                        @if ($activity->clubs->isNotEmpty())
                            <flux:avatar.group>
                                @forelse ($activity->clubs as $club)
                                    <flux:avatar
                                        :src="$club->logo_url"
                                        :name="$club->name"
                                        :alt="$club->name"
                                        :tooltip="$club->name"
                                        :href="route('clubs.show', $club)"
                                        wire:navigate
                                        size="sm"
                                        circle
                                    />
                                @empty
                                @endforelse
                            </flux:avatar.group>

                            @if ($activity->clubs->count() === 1)
                                <flux:text class="min-w-0 text-sm">
                                    {{ $activity->clubs->pluck('name')->join(', ') }}
                                </flux:text>
                            @endif
                        @else
                            <flux:text variant="subtle">Aucun club organisateur.</flux:text>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </flux:card>

    {{-- Onglets --}}
    <div class="border-b border-zinc-200 dark:border-zinc-700">
        <nav class="flex gap-8 overflow-x-auto">
            <button type="button" wire:click="$set('activeTab', 'presentation')" class="-mb-px whitespace-nowrap border-b-2 pb-3 text-sm {{ $activeTab === 'presentation' ? 'border-zinc-900 font-semibold text-zinc-900 dark:border-white dark:text-white' : 'border-transparent text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}" @if ($activeTab === 'presentation') aria-current="page" @endif>
                Presentation
            </button>
            <button
                type="button"
                wire:click="$set('activeTab', 'report')"
                class="-mb-px flex items-center gap-2 whitespace-nowrap border-b-2 pb-3 text-sm {{ $activeTab === 'report' ? 'border-zinc-900 font-semibold text-zinc-900 dark:border-white dark:text-white' : 'border-transparent text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}"
                @if ($activeTab === 'report') aria-current="page" @endif
            >
                Bilan
                @if ($activity->report)
                    <flux:badge size="sm" :color="$activity->report->decision->color()">
                        {{ $activity->report->decision->label() }}
                    </flux:badge>
                @endif
            </button>
            @can('viewParticipants', $activity)
                <flux:link
                    :href="route('activities.participants', $activity)"
                    class="-mb-px whitespace-nowrap border-b-2 border-transparent pb-3 text-sm"
                    wire:navigate
                >
                    Participants
                </flux:link>
            @endcan
            @can('viewValidationHistory', $activity)
                <button
                    type="button"
                    wire:click="$set('activeTab', 'history')"
                    class="-mb-px flex items-center gap-2 whitespace-nowrap border-b-2 pb-3 text-sm {{ $activeTab === 'history' ? 'border-zinc-900 font-semibold text-zinc-900 dark:border-white dark:text-white' : 'border-transparent text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' }}"
                    @if ($activeTab === 'history') aria-current="page" @endif
                >
                    Historique des decisions
                    <flux:badge size="sm" color="zinc">{{ $activity->validations->count() }}</flux:badge>
                </button>
            @endcan
        </nav>
    </div>

    {{-- Content --}}
    @if ($activeTab === 'presentation')
    <div class="grid gap-6 lg:grid-cols-5">
        {{-- Description --}}
        <flux:card class="space-y-4 lg:col-span-3">
            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon.document-text class="size-5" />
                </span>
                <flux:heading size="lg">À propos de l'activité</flux:heading>
            </div>

            @if ($activity->description)
                <flux:text class="whitespace-pre-line leading-7">
                    {{ $activity->description }}
                </flux:text>
            @else
                <flux:text variant="subtle">Aucune description renseignée pour le moment.</flux:text>
            @endif
        </flux:card>

        {{-- Details --}}
        <flux:card class="space-y-5 lg:col-span-2">
            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon.information-circle class="size-5" />
                </span>
                <flux:heading size="lg">Détails</flux:heading>
            </div>

            <dl class="space-y-4">
                <div class="flex items-start gap-3">
                    <flux:icon.calendar-days class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Début</flux:description>
                        <flux:text variant="strong">{{ $activity->start_at->format('d/m/Y à H:i') }}</flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:icon.clock class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Fin</flux:description>
                        <flux:text variant="strong">
                            {{ $activity->end_at?->format('d/m/Y à H:i') ?? '—' }}
                        </flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:icon.ticket class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Inscriptions</flux:description>
                        <flux:text variant="strong">
                            @if ($activity->registration_starts_at || $activity->registration_ends_at)
                                {{ $activity->registration_starts_at?->format('d/m/Y H:i') ?? '—' }}
                                →
                                {{ $activity->registration_ends_at?->format('d/m/Y H:i') ?? '—' }}
                            @else
                                —
                            @endif
                        </flux:text>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <flux:icon.users class="mt-0.5 size-4 text-zinc-400" />
                    <div>
                        <flux:description>Capacité</flux:description>
                        <flux:text variant="strong">
                            {{ $activity->capacity ? $activity->capacity.' places' : 'Illimitée' }}
                        </flux:text>
                    </div>
                </div>
            </dl>

            {{-- Reservation action --}}
            @can('create', [\App\Models\Reservation::class, $activity])
                <flux:separator />

                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-zinc-500 dark:text-zinc-400">
                        <flux:icon.building-office class="size-4" />
                        <flux:description>Réservation</flux:description>
                    </div>

                    <flux:button
                        size="sm"
                        variant="primary"
                        icon="plus"
                        :href="route('reservations.create', ['activity' => $activity])"
                        wire:navigate
                    >
                        Demander un emplacement
                    </flux:button>
                </div>
            @endcan

            {{-- Workflow actions --}}
            @canany(['submit', 'resubmit', 'archive'], $activity)
                <flux:separator />

                <div class="space-y-3">
                    <div class="flex items-center gap-2 text-zinc-500 dark:text-zinc-400">
                        <flux:icon.bolt class="size-4" />
                        <flux:description>Actions</flux:description>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @can('submit', $activity)
                            <flux:button
                                size="sm"
                                variant="primary"
                                icon="paper-airplane"
                                wire:click="submit"
                                wire:loading.attr="disabled"
                                wire:target="submit"
                            >
                                Soumettre
                            </flux:button>
                        @endcan

                        @can('resubmit', $activity)
                            <flux:button
                                size="sm"
                                variant="primary"
                                icon="arrow-path"
                                wire:click="resubmit"
                                wire:loading.attr="disabled"
                                wire:target="resubmit"
                            >
                                Resoumettre
                            </flux:button>
                        @endcan

                        @can('archive', $activity)
                            <flux:button
                                size="sm"
                                icon="archive-box"
                                wire:click="archive"
                                wire:loading.attr="disabled"
                                wire:target="archive"
                            >
                                Archiver
                            </flux:button>
                        @endcan
                    </div>
                </div>
            @endcanany

            {{-- Activity validation --}}
            @canany(['approve', 'reject'], $activity)
                <flux:separator />

                <form class="space-y-3">
                    <div class="flex items-center gap-2 text-zinc-500 dark:text-zinc-400">
                        <flux:icon.clipboard-document-check class="size-4" />
                        <flux:description>Décision de validation</flux:description>
                    </div>

                    <flux:textarea
                        wire:model="decisionForm.comments"
                        label="Commentaire"
                        placeholder="Expliquez votre décision..."
                        rows="3"
                    />
                    @error('decisionForm.comments')
                        <flux:text class="text-red-600">{{ $message }}</flux:text>
                    @enderror

                    <div class="flex flex-wrap gap-2">
                        @can('approve', $activity)
                            <flux:button
                                type="button"
                                size="sm"
                                variant="primary"
                                icon="check"
                                wire:click="approve"
                                wire:loading.attr="disabled"
                                wire:target="approve"
                            >
                                Approuver
                            </flux:button>
                        @endcan

                        @can('reject', $activity)
                            <flux:button
                                type="button"
                                size="sm"
                                variant="danger"
                                icon="x-mark"
                                wire:click="reject"
                                wire:loading.attr="disabled"
                                wire:target="reject"
                            >
                                Rejeter
                            </flux:button>
                        @endcan
                    </div>
                </form>
            @endcanany
        </flux:card>

        {{-- Reservations --}}
        <flux:card class="space-y-5 lg:col-span-5">
            <div class="flex items-center gap-2">
                <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                    <flux:icon.building-office class="size-5" />
                </span>
                <flux:heading size="lg">Réservations</flux:heading>
            </div>

            <div class="space-y-4">
            @forelse ($reservations as $reservation)
                <div class="space-y-3 rounded-xl border border-zinc-200 bg-zinc-50/40 p-4 dark:border-zinc-700 dark:bg-zinc-800/20">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <flux:text variant="strong">{{ $reservation->salle->name }}</flux:text>
                            <flux:badge
                                size="sm"
                                :color="$reservation->status->color()"
                                :icon="$reservation->status->icon()"
                            >
                                {{ $reservation->status->label() }}
                            </flux:badge>
                        </div>

                        <flux:text class="text-sm">
                            {{ $reservation->start_at->format('d/m/Y à H:i') }} — {{ $reservation->end_at->format('d/m/Y à H:i') }}
                        </flux:text>
                    </div>

                    <div class="flex items-center gap-1">
                        @can('update', $reservation)
                            <flux:button
                                size="sm"
                                variant="subtle"
                                icon="pencil-square"
                                tooltip="Modifier la réservation"
                                :href="route('reservations.edit', $reservation)"
                                wire:navigate
                            />
                        @endcan

                        @can('cancel', $reservation)
                            <livewire:reservations.cancel-reservation
                                :reservation="$reservation"
                                :key="'cancel-reservation-'.$reservation->id"
                            />
                        @endcan
                    </div>
                </div>

                @canany(['approve', 'reject'], $reservation)
                    <div class="space-y-3 rounded-xl border border-zinc-200 bg-zinc-50/70 p-4 dark:border-zinc-700 dark:bg-zinc-800/40">
                        <div>
                            <flux:heading size="sm">Décision de réservation</flux:heading>
                            <flux:description>Un commentaire est requis pour approuver ou rejeter la demande.</flux:description>
                        </div>

                        <flux:textarea
                            wire:model="reservationDecisionForm.comments"
                            label="Commentaire"
                            placeholder="Expliquez votre décision..."
                            rows="3"
                        />
                        @error('reservationDecisionForm.comments')
                            <flux:text class="text-red-600">{{ $message }}</flux:text>
                        @enderror

                        <div class="flex flex-wrap gap-2">
                            @can('approve', $reservation)
                                <flux:button
                                    size="sm"
                                    variant="primary"
                                    icon="check"
                                    wire:click="approveReservation({{ $reservation->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="approveReservation({{ $reservation->id }})"
                                >
                                    Approuver la réservation
                                </flux:button>
                            @endcan

                            @can('reject', $reservation)
                                <flux:button
                                    size="sm"
                                    variant="danger"
                                    icon="x-mark"
                                    wire:click="rejectReservation({{ $reservation->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="rejectReservation({{ $reservation->id }})"
                                >
                                    Rejeter la réservation
                                </flux:button>
                            @endcan
                        </div>
                    </div>
                @endcanany

                @if ($reservation->decision_comment)
                    <div class="rounded-lg border border-zinc-200 bg-white px-3 py-2 dark:border-zinc-700 dark:bg-zinc-900/60">
                        <flux:description>Commentaire de décision</flux:description>
                        <flux:text class="whitespace-pre-line">{{ $reservation->decision_comment }}</flux:text>
                    </div>
                @endif
                </div>
            @empty
                <flux:text variant="subtle">Aucune réservation pour cette activité.</flux:text>
            @endforelse
            </div>
        </flux:card>
    </div>

    @elseif ($activeTab === 'report')
        @php
            $report = $activity->report;
            $canEditReport = $report
                ? auth()->user()->can('update', $report)
                : auth()->user()->can('create', [\App\Models\ActivityReport::class, $activity]);
        @endphp

        <div class="grid gap-6">
            <flux:card class="space-y-4">
                <div class="flex items-center gap-2">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                        <flux:icon.document-text class="size-5" />
                    </span>
                    <div>
                        <flux:heading size="lg">Bilan de l'activité</flux:heading>
                        <flux:description>Compte rendu de la réalisation de l'activité.</flux:description>
                    </div>
                </div>

                @if ($report)
                    <div class="flex flex-wrap items-center gap-2">
                        <flux:badge size="sm" :color="$report->decision->color()" :icon="$report->decision->icon()">
                            {{ $report->decision->label() }}
                        </flux:badge>
                        <flux:text variant="subtle">
                            Rédigé par {{ $report->author?->full_name ?? '—' }}
                            @if ($report->created_at)
                                · {{ $report->created_at->format('d/m/Y à H:i') }}
                            @endif
                        </flux:text>
                    </div>

                    @php
                        $reportHtml = \Illuminate\Support\Str::markdown($report->content, [
                            'html_input' => 'strip',
                            'allow_unsafe_links' => false,
                            'renderer' => ['soft_break' => "<br>\n"],
                        ]);
                    @endphp

                    <div class="markdown-body rounded-xl border border-zinc-200 bg-zinc-50/70 p-4 dark:border-zinc-700 dark:bg-zinc-800/40">
                        {!! $reportHtml !!}
                    </div>

                    @if ($report->decided_at)
                        <div class="rounded-xl border border-zinc-200 bg-white p-4 dark:border-zinc-700 dark:bg-zinc-900/60">
                            <div class="mb-2 flex flex-wrap items-center gap-2">
                                <flux:badge size="sm" :color="$report->decision->color()" :icon="$report->decision->icon()">
                                    {{ $report->decision->label() }}
                                </flux:badge>
                                <flux:text variant="subtle">
                                    {{ $report->validator?->full_name ?? 'Responsable' }} · {{ $report->decided_at->format('d/m/Y à H:i') }}
                                </flux:text>
                            </div>
                            @if ($report->comments)
                                <flux:text class="whitespace-pre-line">{{ $report->comments }}</flux:text>
                            @endif
                        </div>
                    @endif
                @else
                    <flux:text variant="subtle">
                        Aucun bilan n'a encore été rédigé pour cette activité.
                    </flux:text>
                @endif

                @if ($canEditReport)
                    <flux:separator />

                    <form wire:submit="saveReport" class="space-y-3">
                        <div>
                            <div wire:ignore class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
                                <div
                                    data-bilan-editor
                                    data-input="bilan-editor-input"
                                    data-initial="{{ $reportContent }}"
                                ></div>
                            </div>

                            <textarea
                                id="bilan-editor-input"
                                wire:model="reportContent"
                                class="hidden"
                                aria-hidden="true"
                            >{{ $reportContent }}</textarea>

                        </div>
                        @error('reportContent')
                            <flux:text class="text-red-600">{{ $message }}</flux:text>
                        @enderror

                        <div class="flex justify-end">
                            <flux:button
                                type="submit"
                                size="sm"
                                variant="primary"
                                icon="check"
                                wire:loading.attr="disabled"
                                wire:target="saveReport"
                            >
                                {{ $report ? 'Mettre à jour le bilan' : 'Soumettre le bilan' }}
                            </flux:button>
                        </div>
                    </form>
                @endif
            </flux:card>

            @if ($report && $report->isPending())
                @canany(['approve', 'reject'], $report)
                    <flux:card class="space-y-4">
                        <div>
                            <flux:heading size="lg">Validation du bilan</flux:heading>
                            <flux:description>Un commentaire est requis pour approuver ou rejeter le bilan.</flux:description>
                        </div>

                        <flux:textarea
                            wire:model="reportDecisionForm.comments"
                            label="Commentaire"
                            placeholder="Expliquez votre décision..."
                            rows="3"
                        />
                        @error('reportDecisionForm.comments')
                            <flux:text class="text-red-600">{{ $message }}</flux:text>
                        @enderror

                        <div class="flex flex-wrap gap-2">
                            @can('approve', $report)
                                <flux:button
                                    type="button"
                                    size="sm"
                                    variant="primary"
                                    icon="check"
                                    wire:click="approveReport"
                                    wire:loading.attr="disabled"
                                    wire:target="approveReport"
                                >
                                    Approuver le bilan
                                </flux:button>
                            @endcan

                            @can('reject', $report)
                                <flux:button
                                    type="button"
                                    size="sm"
                                    variant="danger"
                                    icon="x-mark"
                                    wire:click="rejectReport"
                                    wire:loading.attr="disabled"
                                    wire:target="rejectReport"
                                >
                                    Rejeter le bilan
                                </flux:button>
                            @endcan
                        </div>
                    </flux:card>
                @endcanany
            @endif
        </div>

    @elseif ($activeTab === 'history')
        @can('viewValidationHistory', $activity)
            {{-- Validation history --}}
            @if ($activity->validations->isNotEmpty())
                <flux:card class="space-y-4">
                    <flux:heading size="lg">Historique des décisions</flux:heading>

                    <div class="flex items-center justify-between border-b border-zinc-200 px-6 py-4 dark:border-zinc-700">
                        <flux:description>Suivi des decisions pour cette activite</flux:description>
                        <flux:badge size="sm" color="zinc" icon="clock">
                            {{ $activity->validations->count() }} {{ \Illuminate\Support\Str::plural('decision', $activity->validations->count()) }}
                        </flux:badge>
                    </div>

                    <ol class="space-y-4 px-6 py-5">
                    @foreach ($activity->validations->sortByDesc('decided_at') as $validation)
                        <li class="rounded-xl border border-zinc-200 bg-zinc-50/70 p-4 dark:border-zinc-700 dark:bg-zinc-800/40">
                            <div class="flex flex-wrap items-center gap-2">
                                <flux:badge size="sm" :color="$validation->decision->color()" :icon="$validation->decision->icon()">
                                    {{ $validation->decision->label() }}
                                </flux:badge>
                                <flux:text variant="subtle">
                                    {{ $validation->validator?->full_name ?? 'Responsable' }}
                                    @if ($validation->decided_at)
                                        · {{ $validation->decided_at->format('d/m/Y à H:i') }}
                                    @endif
                                </flux:text>
                            </div>
                            @if ($validation->comments)
                                <div class="mt-3 rounded-lg border border-zinc-200/80 bg-white px-3 py-2.5 dark:border-zinc-700 dark:bg-zinc-900/60">
                                    <div class="mb-1 flex items-center gap-1.5 text-xs font-medium text-zinc-500 dark:text-zinc-400">
                                        <flux:icon.chat-bubble-left-ellipsis class="size-3.5" />
                                        Commentaire
                                    </div>
                                    <flux:text class="whitespace-pre-line leading-relaxed">{{ $validation->comments }}</flux:text>
                                </div>
                            @endif
                        </li>
                    @endforeach
                    </ol>
                </flux:card>
            @else
                <flux:card>
                    <div class="py-10 text-center">
                        <flux:icon.clipboard-document-check class="mx-auto mb-3 size-10 text-zinc-400" />
                        <flux:heading size="lg">Aucune decision enregistree</flux:heading>
                        <flux:text class="mt-1">Les decisions prises sur cette activite apparaitront ici.</flux:text>
                    </div>
                </flux:card>
            @endif
        @endcan
    @endif
</div>
