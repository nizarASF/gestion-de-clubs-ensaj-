<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Club;
use Illuminate\Support\Facades\Auth;

class ClubController extends Controller
{
    /** Un seul gabarit sert les 11 clubs. */
    public function show(Club $club)
    {
        abort_unless($club->is_active, 404);

        $media = $club->media()->approved()->latest()->get();
        $user = Auth::user();
        $posts = $club->posts()->approved()
            ->with(['images', 'author', 'comments.user'])
            ->withCount('likes')
            ->withExists(['likes as liked_by_me' => fn ($q) => $q->where('user_id', $user?->id ?? 0)])
            ->orderByDesc('published_at')
            ->paginate(10);

        $events = $club->events()->approved()->upcoming()->orderBy('starts_at')->limit(5)->get();
        $membersCount = $club->memberships()->approved()->count();
        $membership = $user ? $club->memberships()->where('user_id', $user->id)->first() : null;

        return view('public.clubs.show', compact('club', 'media', 'posts', 'events', 'membersCount', 'membership'));
    }
}
