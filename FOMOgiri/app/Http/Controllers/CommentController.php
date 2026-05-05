<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        $event->comments()->create([
            'user_id' => Auth::id(),
            'body' => $validated['body'],
        ]);

        $event->increment('comments_count');

        return back()->with('success', 'Comment posted.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $this->authorize('delete', $comment);

        $comment->event->decrement('comments_count');
        $comment->delete();

        return back()->with('success', 'Comment deleted.');
    }
}
