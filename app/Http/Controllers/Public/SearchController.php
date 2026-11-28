<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Club;
use App\Models\Event;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 100));
        $clubs = $posts = $events = collect();

        if (mb_strlen($q) >= 2) {
            // On échappe % et _ pour que la saisie soit cherchée telle quelle.
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $match = fn (array $columns) => function (Builder $w) use ($columns, $like) {
                foreach ($columns as $column) {
                    $w->orWhere($column, 'like', $like);
                }
            };

            $clubs = Club::active()
                ->where($match(['name', 'short_description', 'description']))
                ->orderBy('name')->limit(20)->get();

            $posts = Post::approved()
                ->whereHas('club', fn ($c) => $c->where('is_active', true))
                ->where($match(['title', 'body']))
                ->with('club')->orderByDesc('published_at')->limit(20)->get();

            $events = Event::approved()
                ->whereHas('club', fn ($c) => $c->where('is_active', true))
                ->where($match(['title', 'description', 'location']))
                ->with('club')->orderByDesc('starts_at')->limit(20)->get();
        }

        $total = $clubs->count() + $posts->count() + $events->count();

        return view('public.search', compact('q', 'clubs', 'posts', 'events', 'total'));
    }
}
