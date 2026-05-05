@extends('layouts.app')
@section('title', 'Search')

@section('content')
<div class="max-w-3xl mx-auto">
    <form method="GET" action="{{ route('search.index') }}" class="mb-6">
        <div class="flex gap-2">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search events or people..." autofocus
                class="flex-1 border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm hover:bg-indigo-700">Search</button>
        </div>
        <div class="flex gap-3 mt-3">
            <a href="{{ route('search.index', array_merge(request()->query(), ['type' => 'events'])) }}"
               class="text-sm px-3 py-1 rounded-full {{ $type === 'events' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Events</a>
            <a href="{{ route('search.index', array_merge(request()->query(), ['type' => 'users'])) }}"
               class="text-sm px-3 py-1 rounded-full {{ $type === 'users' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">People</a>
        </div>
    </form>

    @if($query)
        @if($type !== 'users' && $events->isNotEmpty())
            <h2 class="font-semibold text-gray-700 mb-3">Events</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                @foreach($events as $event)
                    <x-event-card :event="$event" />
                @endforeach
            </div>
            {{ $events->links() }}
        @endif

        @if($type !== 'events' && $users->isNotEmpty())
            <h2 class="font-semibold text-gray-700 mb-3">People</h2>
            <div class="space-y-3">
                @foreach($users as $user)
                <div class="bg-white rounded-xl border border-gray-100 p-4 flex items-center gap-3">
                    <a href="{{ route('profile.show', $user) }}">
                        <img src="{{ $user->profile_picture_url }}" class="w-10 h-10 rounded-full object-cover" alt="">
                    </a>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('profile.show', $user) }}" class="font-medium text-gray-900 hover:text-indigo-600 block truncate">{{ $user->name }}</a>
                        @if($user->username)<p class="text-xs text-gray-400">@{{ $user->username }}</p>@endif
                        @if($user->bio)<p class="text-xs text-gray-500 truncate">{{ $user->bio }}</p>@endif
                    </div>
                    @auth
                        @if(auth()->id() !== $user->id)
                        <button onclick="toggleFollow({{ $user->id }}, this)"
                            class="text-sm px-3 py-1.5 rounded-lg font-medium {{ auth()->user()->isFollowing($user) ? 'bg-gray-100 text-gray-700' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                            {{ auth()->user()->isFollowing($user) ? 'Unfollow' : 'Follow' }}
                        </button>
                        @endif
                    @endauth
                </div>
                @endforeach
            </div>
            {{ $users->links() }}
        @endif

        @if(($type === 'events' && $events->isEmpty()) || ($type === 'users' && $users->isEmpty()) || ($type === 'all' && $events->isEmpty() && $users->isEmpty()))
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">🔍</p>
                <p class="text-sm">No results for "{{ $query }}"</p>
            </div>
        @endif
    @else
        <div class="text-center py-16 text-gray-400">
            <p class="text-4xl mb-3">🔍</p>
            <p class="text-sm">Search for events, people, or places</p>
        </div>
    @endif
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
    btn.textContent = data.following ? 'Unfollow' : 'Follow';
    btn.className = data.following
        ? 'text-sm px-3 py-1.5 rounded-lg font-medium bg-gray-100 text-gray-700'
        : 'text-sm px-3 py-1.5 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700';
}
</script>
@endpush
