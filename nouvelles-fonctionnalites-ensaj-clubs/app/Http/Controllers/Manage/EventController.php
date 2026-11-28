<?php

namespace App\Http\Controllers\Manage;

use App\Enums\Status;
use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class EventController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', Event::class);
        $events = Auth::user()->club->events()
            ->orderByDesc('starts_at')
            ->paginate(15);

        return view('manage.events.index', compact('events'));
    }

    public function create()
    {
        Gate::authorize('create', Event::class);

        return view('manage.events.create');
    }

    public function store(EventRequest $request)
    {
        Gate::authorize('create', Event::class);

        // Un événement part directement en validation chez le BDE.
        $event = Auth::user()->club->events()->make($request->validated());
        $event->author_id = Auth::id();
        $event->status = Status::Pending;
        $event->save();

        return redirect()->route('manage.events.index')->with('status', 'Événement envoyé au BDE pour validation.');
    }

    public function edit(int $event)
    {
        $event = $this->myEvent($event);
        Gate::authorize('update', $event);

        return view('manage.events.edit', compact('event'));
    }

    public function update(EventRequest $request, int $event)
    {
        $event = $this->myEvent($event);
        Gate::authorize('update', $event);

        $event->fill($request->validated());
        // Même règle que les fiches : un événement refusé repasse en attente s'il est modifié.
        if ($event->status === Status::Rejected) {
            $event->status = Status::Pending;
            $event->rejection_reason = null;
        }
        $event->save();

        return redirect()->route('manage.events.index')->with('status', 'Événement mis à jour.');
    }

    private function myEvent(int $id): Event
    {
        $club = Auth::user()->club;
        abort_if(! $club, 403);

        $event = Event::findOrFail($id);
        abort_unless($event->club_id === $club->id, 403);

        return $event;
    }
}
