<?php

namespace App\Http\Controllers;

use App\Enums\Status;
use App\Models\Club;
use App\Models\ClubMembership;
use App\Notifications\InfoNotification;
use Illuminate\Http\Request;

/** Côté étudiant : demander à rejoindre un club, annuler, voir ses adhésions. */
class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $memberships = $request->user()->memberships()->with('club')->latest()->get();

        return view('memberships.index', compact('memberships'));
    }

    public function store(Request $request, Club $club)
    {
        abort_unless($club->is_active, 404);
        $user = $request->user();
        abort_if($user->isBde() || $user->managesClub($club), 403, 'Vous ne pouvez pas adhérer à ce club.');

        $data = $request->validate(['motivation' => ['nullable', 'string', 'max:1000']]);

        $membership = ClubMembership::where('club_id', $club->id)->where('user_id', $user->id)->first();
        if ($membership && $membership->status !== Status::Rejected) {
            return back()->with('error', 'Vous avez déjà une demande pour ce club.');
        }

        // Une demande refusée peut être relancée : elle repasse en attente.
        if (! $membership) {
            $membership = new ClubMembership();
            $membership->club_id = $club->id;
            $membership->user_id = $user->id;
        }
        $membership->motivation = $data['motivation'] ?? null;
        $membership->status = Status::Pending;
        $membership->rejection_reason = null;
        $membership->decided_by = null;
        $membership->decided_at = null;
        $membership->save();

        foreach ($club->users()->where('role', 'club_member')->get() as $manager) {
            $manager->notify(new InfoNotification(
                "{$user->full_name} demande à rejoindre {$club->name}.",
                route('manage.memberships.index')
            ));
        }

        return back()->with('status', 'Demande d\'adhésion envoyée au club.');
    }

    public function destroy(Request $request, Club $club)
    {
        $membership = ClubMembership::where('club_id', $club->id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();
        $membership->delete();

        return back()->with('status', $membership->status === Status::Approved
            ? "Vous avez quitté {$club->name}."
            : 'Demande d\'adhésion annulée.');
    }
}
