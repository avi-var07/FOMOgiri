<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $users = User::withCount(['events', 'followers'])->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function block(User $user): RedirectResponse
    {
        $user->update(['is_blocked' => true]);

        return back()->with('success', "User {$user->name} has been blocked.");
    }

    public function unblock(User $user): RedirectResponse
    {
        $user->update(['is_blocked' => false]);

        return back()->with('success', "User {$user->name} has been unblocked.");
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
