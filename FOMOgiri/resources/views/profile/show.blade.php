@extends('layouts.app')
@section('title', $user->name)

@section('content')
<div class="max-w-3xl mx-auto space-y-5">
    {{-- Profile header --}}
    <div class="bg-white rounded-xl border border-gray-100 p-6">
        <div class="flex items-start gap-5">
            <img src="{{ $user->profile_picture_url }}" class="w-20 h-20 rounded-full object-cover flex-shrink-0" alt="{{ $user->name }}">
            <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
                        @if($user->username)<p class="text-sm text-gray-500">@{{ $user->username }}</p>@endif
                    </div>
                    @auth
                        @if(auth()->id() === $user->id)
                            <a href="{{ route('profile.edit') }}" class="text-sm border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50">Edit Profile</a>
                        @else
                            <button id="follow-btn" onclick="toggleFollow({{ $user->id }})"
                                class="text-sm px-4 py-1.5 rounded-lg font-medium transition {{ $isFollowing ? 'bg-gray-100 text-gray-700 hover:bg-gray-200' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                                {{ $isFollowing ? 'Unfollow' : 'Follow' }}
                            </button>
                            <a href="{{ route('messages.show', $user) }}" class="text-sm border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50">Message</a>
                        @endif
                    @endauth
                </div>

                @if($user->bio)<p class="text-sm text-gray-600 mt-2">{{ $user->bio }}</p>@endif
                @if($user->location)
                    <p class="text-xs text-gray-400 mt-1 flex items-center gap-1">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
                        {{ $user->location }}
                    </p>
                @endif

                <div class="flex gap-5 mt-3 text-sm">
                    <a href="{{ route('profile.followers', $user) }}" class="hover:text-indigo-600">
                        <span class="font-bold text-gray-900">{{ $user->followers_count }}</span>
                        <span class="text-gray-500"> followers</span>
                    </a>
                    <a href="{{ route('profile.following', $user) }}" class="hover:text-indigo-600">
                        <span class="font-bold text-gray-900">{{ $user->following_count }}</span>
                        <span class="text-gray-500"> following</span>
                    </a>
                    <span>
                        <span class="font-bold text-gray-900">{{ $user->events_count }}</span>
                        <span class="text-gray-500"> events</span>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Events --}}
    <h2 class="font-semibold text-gray-700">Events by {{ $user->name }}</h2>

    @if($events->isEmpty())
        <p class="text-sm text-gray-400 text-center py-8">No events yet.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($events as $event)
                <x-event-card :event="$event" />
            @endforeach
        </div>
        {{ $events->links() }}
    @endif
</div>
@endsection

@push('scripts')
<script>
async function toggleFollow(userId) {
    const res = await fetch(`/users/${userId}/follow`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' }
    });
    const data = await res.json();
    const btn = document.getElementById('follow-btn');
    btn.textContent = data.following ? 'Unfollow' : 'Follow';
    btn.className = data.following
        ? 'text-sm px-4 py-1.5 rounded-lg font-medium transition bg-gray-100 text-gray-700 hover:bg-gray-200'
        : 'text-sm px-4 py-1.5 rounded-lg font-medium transition bg-indigo-600 text-white hover:bg-indigo-700';
}
</script>
@endpush
