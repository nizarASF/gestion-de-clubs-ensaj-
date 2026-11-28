<?php

namespace App\Http\Controllers\Manage;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Models\ClubMembership;
use App\Notifications\InfoNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Côté club : les membres du bureau acceptent ou refusent les adhésions. */
class MembershipController extends Controller
{
    public function index(Request $request)
    {
        $club = Auth::user()->club;
        $tab = $request->query('tab') === 'approved' ? 'approved' : 'pending';

        $memberships = $club->memberships()
            ->where('status', $tab === 'approved' ? Status::Approved->value : Status::Pending->value)
            ->with('user')->latest()->paginate(15);

        $counts = [
            'pending' => $club->memberships()->pending()->count(),
            'approved' => $club->memberships()->approved()->count(),
        ];

        return view('manage.memberships.index', compact('club', 'memberships', 'tab', 'counts'));
    }

    public function approve(int $membership)
    {
        $membership = $this->myMembership($membership);
        $this->decide($membership, Status::Approved, null);

        return back()->with('status', 'Adhésion acceptée.');
    }

    public function reject(Request $request, int $membership)
    {
        $membership = $this->myMembership($membership);
        $data = $request->validate(['rejection_reason' => ['nullable', 'string', 'max:1000']]);
        $this->decide($membership, Status::Rejected, $data['rejection_reason'] ?? null);

        return back()->with('status', 'Adhésion refusée.');
    }

    public function destroy(int $membership)
    {
        // Retirer un adhérent déjà accepté.
        $membership = $this->myMembership($membership, Status::Approved);
        $membership->delete();

        return back()->with('status', 'Adhérent retiré du club.');
    }

    private function decide(ClubMembership $membership, Status $status, ?string $reason): void
    {
        $membership->status = $status;
        $membership->rejection_reason = $reason;
        $membership->decided_by = Auth::id();
        $membership->decided_at = now();
        $membership->save();

        $club = $membership->club;
        $message = $status === Status::Approved
            ? "Votre adhésion à {$club->name} a été acceptée. Bienvenue !"
            : "Votre demande d'adhésion à {$club->name} a été refusée." . ($reason ? " Motif : {$reason}" : '');
        $membership->user->notify(new InfoNotification($message, route('clubs.show', $club)));
    }

    private function myMembership(int $id, Status $expected = Status::Pending): ClubMembership
    {
        $club = Auth::user()->club;
        abort_if(! $club, 403);

        $membership = ClubMembership::where('status', $expected->value)->findOrFail($id);
        abort_unless($membership->club_id === $club->id, 403);

        return $membership;
    }
}
