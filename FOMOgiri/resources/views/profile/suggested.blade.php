@extends('layouts.app')
@section('title', 'Suggested Users')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-xl font-bold mb-5">People You Might Know</h1>

    <div class="space-y-3">
        @forelse($suggestedUsers as $suggestedUser)
        <div class="bg-white rounded-xl border border-gray-100 p-4 flex items-center gap-3">
            <a href="{{ route('profile.show', $suggestedUser) }}">
                <img src="{{ $suggestedUser->profile_picture_url }}" class="w-12 h-12 rounded-full object-cover" alt="">
            </a>
            <div class="flex-1 min-w-0">
                <a href="{{ route('profile.show', $suggestedUser) }}" class="font-medium text-gray-900 hover:text-indigo-600 block truncate">{{ $suggestedUser->name }}</a>
                @if($suggestedUser->username)<p class="text-xs text-gray-400">@{{ $suggestedUser->username }}</p>@endif
                @if($suggestedUser->bio)<p class="text-xs text-gray-500 truncate mt-0.5">{{ $suggestedUser->bio }}</p>@endif
                <p class="text-xs text-gray-400 mt-0.5">{{ $suggestedUser->followers_count }} followers</p>
            </div>
            <button onclick="toggleFollow({{ $suggestedUser->id }}, this)"
                class="text-sm px-4 py-1.5 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700">
                Follow
            </button>
        </div>
        @empty
            <p class="text-center text-gray-400 py-10">No suggestions right now.</p>
        @endforelse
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
    btn.textContent = data.following ? 'Unfollow' : 'Follow';
    btn.className = data.following
        ? 'text-sm px-4 py-1.5 rounded-lg font-medium bg-gray-100 text-gray-700'
        : 'text-sm px-4 py-1.5 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700';
}
</script>
@endpush
