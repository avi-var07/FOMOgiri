<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Like;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle(Event $event): JsonResponse
    {
        $user = Auth::user();
        $existingLike = Like::where('event_id', $event->id)->where('user_id', $user->id)->first();

        if ($existingLike) {
            $existingLike->delete();
            $event->decrement('likes_count');
            $liked = false;
        } else {
            Like::create(['event_id' => $event->id, 'user_id' => $user->id]);
            $event->increment('likes_count');
            $liked = true;
        }

        return response()->json([
            'liked' => $liked,
            'likes_count' => $event->fresh()->likes_count,
        ]);
    }
}
