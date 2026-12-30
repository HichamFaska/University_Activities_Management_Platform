<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Services\MemberService;
use Illuminate\Contracts\View\View;

class ClubTrombinoscopeController extends Controller {
    public function __invoke(Club $club, MemberService $memberService): View {
        $club->load('parrain');

        return view('clubs.trombinoscope', [
            'club' => $club,
            'members' => $memberService->trombinoscopeMembers($club),
            'officeMembers' => $memberService->trombinoscopeOfficeMembers($club),
            'generatedAt' => now(),
        ]);
    }
}
