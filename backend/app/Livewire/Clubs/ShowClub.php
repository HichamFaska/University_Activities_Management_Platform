<?php

namespace App\Livewire\Clubs;

use App\Enums\MemberStatus;
use App\Models\Club;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app', ['title' => 'Détails du club'])]
class ShowClub extends Component {

    private const SOCIALS = [
        'facebook' => ['label' => 'Facebook', 'icon' => 'share'],
        'instagram' => ['label' => 'Instagram', 'icon' => 'camera'],
        'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'phone'],
        'linkedin' => ['label' => 'LinkedIn', 'icon' => 'briefcase'],
    ];

    public Club $club;

    public function mount(Club $club): void {
        $this->authorize('view', $club);

        $this->club = $club
            ->load('parrain')
            ->loadCount(['users' => fn ($query) => $query
                ->where('club_user.status', '!=', MemberStatus::PENDING->value)]);
    }

    public function render(): View {
        return view('livewire.clubs.show-club', [
            'socials' => collect(self::SOCIALS)->filter(
                fn (array $social, string $key) => filled($this->club->social_links[$key] ?? null)
            ),
        ]);
    }
}
