<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(User $user): View
    {
        $user->loadCount(['followers', 'following', 'events']);

        $events = $user->events()
            ->with('category')
            ->published()
            ->latest()
            ->paginate(12);

        $isFollowing = Auth::check() && Auth::user()->isFollowing($user);

        return view('profile.show', compact('user', 'events', 'isFollowing'));
    }

    public function edit(): View
    {
        return view('profile.edit', ['user' => Auth::user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:users,username,'.$user->id],
            'bio' => ['nullable', 'string', 'max:500'],
            'location' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'profile_picture' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $path = $request->file('profile_picture')->store('profile-pictures', 'public');
            $validated['profile_picture'] = $path;
        }

        $user->update($validated);

        return redirect()->route('profile.show', $user)->with('success', 'Profile updated.');
    }

    public function followers(User $user): View
    {
        $followers = $user->followers()->paginate(20);

        return view('profile.followers', compact('user', 'followers'));
    }

    public function following(User $user): View
    {
        $following = $user->following()->paginate(20);

        return view('profile.following', compact('user', 'following'));
    }

    public function suggestedUsers(): View
    {
        $currentUser = Auth::user();

        $followingIds = $currentUser->following()->pluck('users.id');

        $suggestedUsers = User::whereNotIn('id', $followingIds)
            ->where('id', '!=', $currentUser->id)
            ->where('is_blocked', false)
            ->withCount('followers')
            ->orderByDesc('followers_count')
            ->limit(10)
            ->get();

        return view('profile.suggested', compact('suggestedUsers'));
    }
}
