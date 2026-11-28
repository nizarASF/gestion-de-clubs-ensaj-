<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    /** Agenda public : événements validés à venir, tous clubs confondus. */
    public function __invoke()
    {
        $events = Event::approved()->upcoming()
            ->whereHas('club', fn ($q) => $q->where('is_active', true))
            ->with('club')
            ->orderBy('starts_at')
            ->paginate(12);

        return view('public.events.index', compact('events'));
    }
}
