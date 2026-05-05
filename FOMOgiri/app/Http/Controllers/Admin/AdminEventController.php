<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminEventController extends Controller
{
    public function index(): View
    {
        $events = Event::with(['user', 'category'])->latest()->paginate(20);

        return view('admin.events.index', compact('events'));
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event deleted.');
    }

    public function togglePublished(Event $event): RedirectResponse
    {
        $event->update(['is_published' => ! $event->is_published]);

        return back()->with('success', 'Event visibility updated.');
    }
}
