<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FeedController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $sort = $request->get('sort', 'latest');

        $followingIds = $user->following()->pluck('users.id');

        $feedEvents = Event::with(['user', 'category'])
            ->published()
            ->whereIn('user_id', $followingIds)
            ->when($sort === 'trending', fn ($q) => $q->trending())
            ->when($sort === 'latest', fn ($q) => $q->latest())
            ->paginate(10, ['*'], 'feed_page');

        $nearbyEvents = collect();
        if ($user->latitude && $user->longitude) {
            $nearbyEvents = Event::with(['user', 'category'])
                ->published()
                ->nearby($user->latitude, $user->longitude, 100)
                ->limit(6)
                ->get();
        }

        $trendingEvents = Event::with(['user', 'category'])
            ->published()
            ->trending()
            ->limit(5)
            ->get();

        return view('feed.index', compact('feedEvents', 'nearbyEvents', 'trendingEvents', 'sort'));
    }
}
