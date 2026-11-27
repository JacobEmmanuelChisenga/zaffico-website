<?php

namespace App\Http\Controllers;

use App\Enums\TeamGroup;
use App\Models\TeamMember;
use Illuminate\View\View;

class GovernanceController extends Controller
{
    public function __invoke(): View
    {
        $members = TeamMember::query()
            ->active()
            ->ordered()
            ->get()
            ->groupBy(fn (TeamMember $member) => $member->group->value);

        return view('pages.governance', [
            'page' => config('about.governance_page'),
            'board' => $members->get(TeamGroup::Board->value, collect()),
            'management' => $members->get(TeamGroup::Management->value, collect()),
        ]);
    }
}
