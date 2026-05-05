<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\EventAttendee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $query = Event::with(['user', 'category'])
            ->published()
            ->latest();

        if ($request->filled('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->date);
        }

        $events = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('events.index', compact('events', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::all();

        return view('events.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('event-images', 'public');
        }

        $event = Auth::user()->events()->create($validated);

        return redirect()->route('events.show', $event)->with('success', 'Event created!');
    }

    public function show(Event $event): View
    {
        $event->load(['user', 'category', 'comments.user', 'attendees']);

        $attendanceStatus = Auth::check() ? $event->attendanceStatusFor(Auth::user()) : null;
        $isLiked = Auth::check() && $event->isLikedBy(Auth::user());

        return view('events.show', compact('event', 'attendanceStatus', 'isLiked'));
    }

    public function edit(Event $event): View
    {
        $this->authorize('update', $event);

        $categories = Category::all();

        return view('events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $this->authorize('update', $event);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'category_id' => ['required', 'exists:categories,id'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'image' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('event-images', 'public');
        }

        $event->update($validated);

        return redirect()->route('events.show', $event)->with('success', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $this->authorize('delete', $event);

        $event->delete();

        return redirect()->route('events.index')->with('success', 'Event deleted.');
    }

    public function attend(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:interested,going'],
        ]);

        EventAttendee::updateOrCreate(
            ['event_id' => $event->id, 'user_id' => Auth::id()],
            ['status' => $validated['status']]
        );

        $event->update(['attendees_count' => $event->attendees()->count()]);

        return back()->with('success', 'Attendance updated.');
    }

    public function unattend(Event $event): RedirectResponse
    {
        EventAttendee::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->delete();

        $event->update(['attendees_count' => $event->attendees()->count()]);

        return back()->with('success', 'Removed from attendees.');
    }
}
