@extends('layouts.app')
@section('title', $user->name . ' — Following')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('profile.show', $user) }}" class="text-gray-400 hover:text-gray-600">←</a>
        <h1 class="text-xl font-bold">{{ $user->name }} is Following</h1>
    </div>

    <div class="space-y-3">
        @forelse($following as $followedUser)
        <div class="bg-white rounded-xl border border-gray-100 p-4 flex items-center gap-3">
            <a href="{{ route('profile.show', $followedUser) }}">
                <img src="{{ $followedUser->profile_picture_url }}" class="w-10 h-10 rounded-full object-cover" alt="">
            </a>
            <div class="flex-1 min-w-0">
                <a href="{{ route('profile.show', $followedUser) }}" class="font-medium text-gray-900 hover:text-indigo-600 block truncate">{{ $followedUser->name }}</a>
                @if($followedUser->username)<p class="text-xs text-gray-400">@{{ $followedUser->username }}</p>@endif
            </div>
            @auth
                @if(auth()->id() !== $followedUser->id)
                <button onclick="toggleFollow({{ $followedUser->id }}, this)"
                    class="text-sm px-3 py-1.5 rounded-lg font-medium {{ auth()->user()->isFollowing($followedUser) ? 'bg-gray-100 text-gray-700' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                    {{ auth()->user()->isFollowing($followedUser) ? 'Unfollow' : 'Follow' }}
                </button>
                @endif
            @endauth
        </div>
        @empty
            <p class="text-center text-gray-400 py-10">Not following anyone yet.</p>
        @endforelse
    </div>
    {{ $following->links() }}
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
