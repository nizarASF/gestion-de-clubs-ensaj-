<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Event;

class HomeController extends Controller
{
    public function __invoke()
    {
        // with() n'est pas nécessaire ici (pas de relation affichée) ; tri simple.
        $clubs = Club::active()->orderBy('name')->get();

        $events = Event::approved()->upcoming()
            ->whereHas('club', fn ($q) => $q->where('is_active', true))
            ->with('club')->orderBy('starts_at')->limit(4)->get();

        return view('public.home', compact('clubs', 'events'));
    }
}
