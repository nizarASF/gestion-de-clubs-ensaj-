<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::with(['club', 'author'])->orderByDesc('starts_at')->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return back()->with('status', 'Événement supprimé.');
    }
}
