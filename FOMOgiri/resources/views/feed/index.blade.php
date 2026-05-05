@extends('layouts.app')
@section('title', 'Your Feed')

@section('content')

{{-- Ticker bar --}}
<div class="ticker-wrap mb-6 py-2 rounded-xl overflow-hidden" style="background: rgba(168,85,247,0.1); border: 1px solid rgba(168,85,247,0.2);">
    <div class="ticker-content animate-ticker text-sm text-purple-300 font-medium">
        🎉 Events happening near you &nbsp;·&nbsp; 🔥 Trending this week &nbsp;·&nbsp; 🎵 Music festivals &nbsp;·&nbsp; 🍕 Food events &nbsp;·&nbsp; 💻 Tech meetups &nbsp;·&nbsp; 🌿 Outdoor adventures &nbsp;·&nbsp; 🎨 Art exhibitions &nbsp;·&nbsp; 🤝 Networking nights &nbsp;·&nbsp;
        🎉 Events happening near you &nbsp;·&nbsp; 🔥 Trending this week &nbsp;·&nbsp; 🎵 Music festivals &nbsp;·&nbsp; 🍕 Food events &nbsp;·&nbsp; 💻 Tech meetups &nbsp;·&nbsp; 🌿 Outdoor adventures &nbsp;·&nbsp; 🎨 Art exhibitions &nbsp;·&nbsp; 🤝 Networking nights &nbsp;·&nbsp;
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Main feed --}}
    <div class="lg:col-span-2 space-y-5">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-bold text-white">Your Feed</h2>
            <div class="flex gap-2">
                <a href="{{ route('feed.index', ['sort' => 'latest']) }}"
                   class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $sort === 'latest' ? 'btn-shimmer text-white' : 'text-gray-400 hover:text-white' }}"
                   style="{{ $sort !== 'latest' ? 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);' : '' }}">
                    ⏰ Latest
                </a>
                <a href="{{ route('feed.index', ['sort' => 'trending']) }}"
                   class="px-4 py-1.5 rounded-xl text-xs font-semibold transition-all {{ $sort === 'trending' ? 'btn-shimmer text-white' : 'text-gray-400 hover:text-white' }}"
                   style="{{ $sort !== 'trending' ? 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);' : '' }}">
                    🔥 Trending
                </a>
            </div>
        </div>

        @forelse($feedEvents as $event)
            <div class="animate-slide-up" style="animation-delay: {{ $loop->index * 0.05 }}s; opacity: 0;">
                <x-event-card :event="$event" />
            </div>
        @empty
            <div class="rounded-2xl p-12 text-center" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
                <div class="text-5xl mb-4 animate-float inline-block">😴</div>
                <p class="text-gray-400 font-medium">Your feed is quiet...</p>
                <p class="text-gray-600 text-sm mt-1">Follow people to see their events here</p>
                <a href="{{ route('users.suggested') }}" class="mt-4 inline-block btn-shimmer text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:scale-105 transition-all">
                    Find people to follow →
                </a>
            </div>
        @endforelse

        @if($feedEvents->hasPages())
            <div class="mt-4">{{ $feedEvents->links() }}</div>
        @endif
    </div>

    {{-- Sidebar --}}
    <div class="space-y-5">

        {{-- Nearby events --}}
        @if($nearbyEvents->isNotEmpty())
        <div class="rounded-2xl p-5" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <h3 class="font-bold text-sm text-white mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs" style="background: rgba(6,182,212,0.2);">📍</span>
                Nearby Events
            </h3>
            <div class="space-y-3">
                @foreach($nearbyEvents as $event)
                <a href="{{ route('events.show', $event) }}" class="flex gap-3 rounded-xl p-2 hover:bg-white/5 transition-all group">
                    <img src="{{ $event->image_url }}" class="w-12 h-12 rounded-xl object-cover shrink-0" alt="">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-200 truncate group-hover:text-purple-300 transition-colors">{{ $event->title }}</p>
                        <p class="text-xs text-gray-500 mt-0.5">{{ $event->starts_at->format('M d') }} · {{ $event->category->icon }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Trending --}}
        <div class="rounded-2xl p-5" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <h3 class="font-bold text-sm text-white mb-4 flex items-center gap-2">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs" style="background: rgba(239,68,68,0.2);">🔥</span>
                Trending Now
            </h3>
            <div class="space-y-3">
                @foreach($trendingEvents as $i => $event)
                <a href="{{ route('events.show', $event) }}" class="flex gap-3 items-center rounded-xl p-2 hover:bg-white/5 transition-all group">
                    <span class="text-2xl font-black w-7 shrink-0 text-center" style="color: rgba(255,255,255,{{ 0.08 + (5 - $i) * 0.04 }});">{{ $i + 1 }}</span>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-200 truncate group-hover:text-purple-300 transition-colors">{{ $event->title }}</p>
                        <p class="text-xs text-gray-500">❤️ {{ $event->likes_count }} · 💬 {{ $event->comments_count }}</p>
                    </div>
                </a>
                @endforeach
            </div>
        </div>

        {{-- Suggested users --}}
        <div class="rounded-2xl p-5" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-sm text-white flex items-center gap-2">
                    <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs" style="background: rgba(168,85,247,0.2);">✨</span>
                    People to Follow
                </h3>
                <a href="{{ route('users.suggested') }}" class="text-xs text-purple-400 hover:text-purple-300 transition-colors">See all</a>
            </div>
            @php
                $suggested = \App\Models\User::whereNotIn('id', auth()->user()->following()->pluck('users.id'))
                    ->where('id', '!=', auth()->id())
                    ->where('is_blocked', false)
                    ->withCount('followers')
                    ->orderByDesc('followers_count')
                    ->limit(4)->get();
            @endphp
            <div class="space-y-3">
                @foreach($suggested as $suggestedUser)
                <div class="flex items-center gap-3">
                    <a href="{{ route('profile.show', $suggestedUser) }}" class="shrink-0">
                        <img src="{{ $suggestedUser->profile_picture_url }}" class="w-9 h-9 rounded-xl object-cover" alt="">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('profile.show', $suggestedUser) }}" class="text-sm font-semibold text-gray-200 truncate block hover:text-purple-300 transition-colors">{{ $suggestedUser->name }}</a>
                        <p class="text-xs text-gray-500">{{ $suggestedUser->followers_count }} followers</p>
                    </div>
                    <button onclick="toggleFollow({{ $suggestedUser->id }}, this)"
                        class="text-xs font-semibold px-3 py-1.5 rounded-lg transition-all hover:scale-105 active:scale-95"
                        style="background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.25);">
                        Follow
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
async function toggleFollow(userId, btn) {
    const res = await fetch(`/users/${userId}/follow`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (data.following) {
        btn.textContent = 'Unfollow';
        btn.style.cssText = 'background: rgba(255,255,255,0.06); color: #9ca3af; border: 1px solid rgba(255,255,255,0.1); font-size: 0.75rem; font-weight: 600; padding: 0.375rem 0.75rem; border-radius: 0.5rem; transition: all 0.2s;';
    } else {
        btn.textContent = 'Follow';
        btn.style.cssText = 'background: rgba(168,85,247,0.15); color: #c084fc; border: 1px solid rgba(168,85,247,0.25); font-size: 0.75rem; font-weight: 600; padding: 0.375rem 0.75rem; border-radius: 0.5rem; transition: all 0.2s;';
    }
}
</script>
@endpush
