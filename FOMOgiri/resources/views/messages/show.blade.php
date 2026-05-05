@extends('layouts.app')
@section('title', 'Chat with ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto flex flex-col" style="height: calc(100vh - 120px)">
    {{-- Header --}}
    <div class="bg-white rounded-t-xl border border-gray-100 px-4 py-3 flex items-center gap-3">
        <a href="{{ route('messages.index') }}" class="text-gray-400 hover:text-gray-600">←</a>
        <div class="relative">
            <img src="{{ $user->profile_picture_url }}" class="w-9 h-9 rounded-full object-cover" alt="">
            @if($user->isOnline())
                <span class="absolute bottom-0 right-0 w-2.5 h-2.5 bg-green-400 rounded-full border-2 border-white"></span>
            @endif
        </div>
        <div>
            <a href="{{ route('profile.show', $user) }}" class="font-medium text-gray-900 hover:text-indigo-600">{{ $user->name }}</a>
            <p class="text-xs text-gray-400">{{ $user->isOnline() ? 'Online' : ($user->last_seen_at ? 'Last seen ' . $user->last_seen_at->diffForHumans() : 'Offline') }}</p>
        </div>
    </div>

    {{-- Messages --}}
    <div id="messages-container" class="flex-1 overflow-y-auto bg-gray-50 border-x border-gray-100 p-4 space-y-3">
        @forelse($messages as $message)
            @php $isMine = $message->sender_id === auth()->id(); @endphp
            <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                <div class="max-w-xs lg:max-w-md">
                    <div class="px-4 py-2 rounded-2xl text-sm {{ $isMine ? 'bg-indigo-600 text-white rounded-br-sm' : 'bg-white border border-gray-200 text-gray-800 rounded-bl-sm' }}">
                        {{ $message->body }}
                    </div>
                    <p class="text-xs text-gray-400 mt-1 {{ $isMine ? 'text-right' : '' }}">
                        {{ $message->created_at->format('g:i A') }}
                        @if($isMine && $message->isRead()) · Seen @endif
                    </p>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-400 text-sm py-8">Start the conversation!</p>
        @endforelse
    </div>

    {{-- Input --}}
    <div class="bg-white rounded-b-xl border border-gray-100 p-3">
        <form method="POST" action="{{ route('messages.store', $user) }}" class="flex gap-2">
            @csrf
            <input type="text" name="body" placeholder="Type a message..." required autofocus
                class="flex-1 border border-gray-300 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-full text-sm hover:bg-indigo-700">Send</button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const container = document.getElementById('messages-container');
    container.scrollTop = container.scrollHeight;
</script>
@endpush
