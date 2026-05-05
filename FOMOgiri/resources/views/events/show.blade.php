@extends('layouts.app')
@section('title', $event->title)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main content --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Hero image --}}
        <div class="relative rounded-2xl overflow-hidden">
            <img src="{{ $event->image_url }}" alt="{{ $event->title }}" class="w-full h-72 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
            <div class="absolute bottom-4 left-4 right-4">
                <span class="text-xs font-bold px-3 py-1 rounded-full"
                    style="background: {{ $event->category->color }}33; color: {{ $event->category->color }}; border: 1px solid {{ $event->category->color }}44;">
                    {{ $event->category->icon }} {{ $event->category->name }}
                </span>
                <h1 class="text-2xl font-extrabold text-white mt-2 leading-tight">{{ $event->title }}</h1>
            </div>
        </div>

        {{-- Event details card --}}
        <div class="rounded-2xl p-6" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $event->user) }}" class="flex items-center gap-2 group">
                        <img src="{{ $event->user->profile_picture_url }}" class="w-10 h-10 rounded-xl object-cover ring-2 ring-purple-500/30" alt="">
                        <div>
                            <p class="text-sm font-semibold text-white group-hover:text-purple-300 transition-colors">{{ $event->user->name }}</p>
                            <p class="text-xs text-gray-500">Event organizer</p>
                        </div>
                    </a>
                </div>
                @auth
                    @if(auth()->id() === $event->user_id || auth()->user()->is_admin)
                    <div class="flex gap-2 shrink-0">
                        <a href="{{ route('events.edit', $event) }}"
                           class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-all hover:scale-105"
                           style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #9ca3af;">
                            ✏️ Edit
                        </a>
                        <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">
                            @csrf @method('DELETE')
                            <button class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-all hover:scale-105"
                                style="background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.2); color: #f87171;">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>
                    @endif
                @endauth
            </div>

            {{-- Info grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                <div class="flex items-center gap-3 rounded-xl p-3" style="background: rgba(168,85,247,0.08); border: 1px solid rgba(168,85,247,0.15);">
                    <span class="text-xl">📅</span>
                    <div>
                        <p class="text-xs text-gray-500">Date & Time</p>
                        <p class="text-sm font-semibold text-white">{{ $event->starts_at->format('M d, Y') }}</p>
                        <p class="text-xs text-gray-400">{{ $event->starts_at->format('g:i A') }}{{ $event->ends_at ? ' – ' . $event->ends_at->format('g:i A') : '' }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl p-3" style="background: rgba(6,182,212,0.08); border: 1px solid rgba(6,182,212,0.15);">
                    <span class="text-xl">📍</span>
                    <div>
                        <p class="text-xs text-gray-500">Location</p>
                        <p class="text-sm font-semibold text-white">{{ Str::limit($event->location, 30) }}</p>
                        @if($event->latitude && $event->longitude)
                            <a href="https://maps.google.com/?q={{ $event->latitude }},{{ $event->longitude }}" target="_blank" class="text-xs text-cyan-400 hover:underline">View on map →</a>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="flex gap-4 mb-5">
                <div class="text-center">
                    <p class="text-xl font-black text-white">{{ $event->likes_count }}</p>
                    <p class="text-xs text-gray-500">Likes</p>
                </div>
                <div class="text-center">
                    <p class="text-xl font-black text-white">{{ $event->comments_count }}</p>
                    <p class="text-xs text-gray-500">Comments</p>
                </div>
                <div class="text-center">
                    <p class="text-xl font-black text-white">{{ $event->attendees_count }}</p>
                    <p class="text-xs text-gray-500">Attending</p>
                </div>
            </div>

            {{-- Description --}}
            <div class="text-sm text-gray-300 leading-relaxed">
                {!! nl2br(e($event->description)) !!}
            </div>

            {{-- Action buttons --}}
            @auth
            <div class="flex flex-wrap gap-3 mt-6 pt-5" style="border-top: 1px solid rgba(255,255,255,0.06);">
                <button id="like-btn" onclick="toggleLike({{ $event->id }})"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all hover:scale-105 active:scale-95 {{ $isLiked ? '' : '' }}"
                    style="{{ $isLiked ? 'background: rgba(236,72,153,0.2); border: 1px solid rgba(236,72,153,0.4); color: #f472b6;' : 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #9ca3af;' }}">
                    ❤️ <span id="likes-count">{{ $event->likes_count }}</span>
                </button>

                <form method="POST" action="{{ route('events.attend', $event) }}" class="flex gap-2">
                    @csrf
                    <button name="status" value="interested"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all hover:scale-105 active:scale-95"
                        style="{{ $attendanceStatus === 'interested' ? 'background: rgba(234,179,8,0.2); border: 1px solid rgba(234,179,8,0.4); color: #fbbf24;' : 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #9ca3af;' }}">
                        ⭐ Interested
                    </button>
                    <button name="status" value="going"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all hover:scale-105 active:scale-95"
                        style="{{ $attendanceStatus === 'going' ? 'background: rgba(34,197,94,0.2); border: 1px solid rgba(34,197,94,0.4); color: #4ade80;' : 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #9ca3af;' }}">
                        ✅ Going
                    </button>
                </form>

                @if($attendanceStatus)
                <form method="POST" action="{{ route('events.unattend', $event) }}">
                    @csrf @method('DELETE')
                    <button class="px-4 py-2.5 rounded-xl text-sm text-gray-500 hover:text-gray-300 transition-all"
                        style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07);">
                        Remove
                    </button>
                </form>
                @endif
            </div>
            @endauth
        </div>

        {{-- Comments --}}
        <div class="rounded-2xl p-6" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <h3 class="font-bold text-white mb-5 flex items-center gap-2">
                💬 Comments <span class="text-sm font-normal text-gray-500">({{ $event->comments_count }})</span>
            </h3>

            @auth
            <form method="POST" action="{{ route('comments.store', $event) }}" class="mb-6 flex gap-3">
                @csrf
                <img src="{{ auth()->user()->profile_picture_url }}" class="w-9 h-9 rounded-xl object-cover shrink-0 mt-1" alt="">
                <div class="flex-1">
                    <textarea name="body" rows="2" placeholder="Share your thoughts..." required
                        class="w-full rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 resize-none focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all"
                        style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);"></textarea>
                    <button type="submit" class="mt-2 btn-shimmer text-white text-xs font-semibold px-4 py-2 rounded-lg hover:scale-105 transition-all">
                        Post Comment
                    </button>
                </div>
            </form>
            @endauth

            <div class="space-y-4">
                @forelse($event->comments as $comment)
                <div class="flex gap-3 animate-fade-in">
                    <a href="{{ route('profile.show', $comment->user) }}" class="shrink-0">
                        <img src="{{ $comment->user->profile_picture_url }}" class="w-9 h-9 rounded-xl object-cover" alt="">
                    </a>
                    <div class="flex-1 rounded-xl px-4 py-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);">
                        <div class="flex items-center justify-between mb-1">
                            <a href="{{ route('profile.show', $comment->user) }}" class="text-sm font-semibold text-gray-200 hover:text-purple-300 transition-colors">{{ $comment->user->name }}</a>
                            <div class="flex items-center gap-2">
                                <span class="text-xs text-gray-600">{{ $comment->created_at->diffForHumans() }}</span>
                                @auth
                                    @if(auth()->id() === $comment->user_id || auth()->user()->is_admin)
                                    <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                                        @csrf @method('DELETE')
                                        <button class="text-xs text-gray-600 hover:text-red-400 transition-colors">✕</button>
                                    </form>
                                    @endif
                                @endauth
                            </div>
                        </div>
                        <p class="text-sm text-gray-400">{{ $comment->body }}</p>
                    </div>
                </div>
                @empty
                    <div class="text-center py-8">
                        <p class="text-gray-600 text-sm">No comments yet. Start the conversation!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Sidebar --}}
    <div class="space-y-5">
        {{-- Attendees --}}
        <div class="rounded-2xl p-5" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <h3 class="font-bold text-sm text-white mb-4">👥 Attendees ({{ $event->attendees_count }})</h3>
            @if($event->attendees->isNotEmpty())
                <div class="flex flex-wrap gap-2">
                    @foreach($event->attendees->take(15) as $attendee)
                    <a href="{{ route('profile.show', $attendee) }}" title="{{ $attendee->name }} — {{ $attendee->pivot->status }}">
                        <img src="{{ $attendee->profile_picture_url }}"
                            class="w-10 h-10 rounded-xl object-cover ring-2 transition-transform hover:scale-110"
                            style="ring-color: {{ $attendee->pivot->status === 'going' ? '#4ade80' : '#fbbf24' }}; border: 2px solid {{ $attendee->pivot->status === 'going' ? '#4ade8066' : '#fbbf2466' }};"
                            alt="{{ $attendee->name }}">
                    </a>
                    @endforeach
                    @if($event->attendees->count() > 15)
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xs font-bold text-gray-400"
                             style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">
                            +{{ $event->attendees->count() - 15 }}
                        </div>
                    @endif
                </div>
                <div class="flex gap-3 mt-3 text-xs text-gray-500">
                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-green-400 inline-block"></span> Going</span>
                    <span class="flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-yellow-400 inline-block"></span> Interested</span>
                </div>
            @else
                <p class="text-xs text-gray-600">Be the first to attend!</p>
            @endif
        </div>

        {{-- Share --}}
        <div class="rounded-2xl p-5" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <h3 class="font-bold text-sm text-white mb-3">📤 Share Event</h3>
            <button onclick="navigator.clipboard.writeText(window.location.href).then(() => alert('Link copied!'))"
                class="w-full py-2.5 rounded-xl text-sm font-semibold text-gray-300 hover:text-white transition-all hover:scale-[1.02]"
                style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">
                🔗 Copy Link
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function toggleLike(eventId) {
    const res = await fetch(`/events/${eventId}/like`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    });
    const data = await res.json();
    document.getElementById('likes-count').textContent = data.likes_count;
    const btn = document.getElementById('like-btn');
    if (data.liked) {
        btn.style.cssText = 'background: rgba(236,72,153,0.2); border: 1px solid rgba(236,72,153,0.4); color: #f472b6; display: flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; transition: all 0.2s; cursor: pointer;';
    } else {
        btn.style.cssText = 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #9ca3af; display: flex; align-items: center; gap: 0.5rem; padding: 0.625rem 1.25rem; border-radius: 0.75rem; font-size: 0.875rem; font-weight: 600; transition: all 0.2s; cursor: pointer;';
    }
}
</script>
@endpush
