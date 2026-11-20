<?php

namespace App\Http\Controllers;

use App\Enums\TeamGroup;
use App\Models\TeamMember;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function __invoke(): View
    {
        $members = TeamMember::active()->ordered()->get()->groupBy(fn (TeamMember $member) => $member->group->value);

        return view('pages.team', [
            'board' => $members->get(TeamGroup::Board->value, collect()),
            'management' => $members->get(TeamGroup::Management->value, collect()),
        ]);
    }
}
