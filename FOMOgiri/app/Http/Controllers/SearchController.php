<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function index(Request $request): View
    {
        $query = $request->get('q', '');
        $type = $request->get('type', 'events');
        $categorySlug = $request->get('category');
        $date = $request->get('date');

        $events = collect();
        $users = collect();

        if ($type === 'events' || $type === 'all') {
            $eventQuery = Event::with(['user', 'category'])
                ->published()
                ->where('title', 'like', "%{$query}%");

            if ($categorySlug) {
                $eventQuery->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
            }

            if ($date) {
                $eventQuery->whereDate('starts_at', $date);
            }

            $events = $eventQuery->latest()->paginate(12, ['*'], 'events_page')->withQueryString();
        }

        if ($type === 'users' || $type === 'all') {
            $users = User::where('is_blocked', false)
                ->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                        ->orWhere('username', 'like', "%{$query}%");
                })
                ->paginate(12, ['*'], 'users_page')
                ->withQueryString();
        }

        $categories = Category::all();

        return view('search.index', compact('events', 'users', 'query', 'type', 'categories'));
    }
}
