<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Event;
use App\Models\User;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $stats = [
            'users' => User::count(),
            'events' => Event::count(),
            'categories' => Category::count(),
            'blocked_users' => User::where('is_blocked', true)->count(),
        ];

        $recentUsers = User::latest()->limit(5)->get();
        $recentEvents = Event::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentEvents'));
    }
}
