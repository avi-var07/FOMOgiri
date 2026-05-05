@extends('layouts.app')
@section('title', 'Notifications')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="flex items-center justify-between mb-5">
        <h1 class="text-xl font-bold">Notifications</h1>
        @if(auth()->user()->unreadNotifications->count() > 0)
        <form method="POST" action="{{ route('notifications.markAllRead') }}">
            @csrf
            <button class="text-sm text-indigo-600 hover:underline">Mark all as read</button>
        </form>
        @endif
    </div>

    <div class="space-y-2">
        @forelse($notifications as $notification)
        @php $data = $notification->data; @endphp
        <div class="bg-white rounded-xl border {{ $notification->read_at ? 'border-gray-100' : 'border-indigo-200 bg-indigo-50' }} p-4 flex items-start gap-3">
            <div class="text-2xl flex-shrink-0">
                @if($data['type'] === 'new_follower') 👤
                @elseif($data['type'] === 'new_message') 💬
                @elseif($data['type'] === 'event_reminder') 📅
                @else 🔔
                @endif
            </div>
            <div class="flex-1 min-w-0">
                @if($data['type'] === 'new_follower')
                    <p class="text-sm text-gray-800">
                        <a href="{{ route('profile.show', \App\Models\User::find($data['follower_id'])) }}" class="font-medium hover:text-indigo-600">{{ $data['follower_name'] }}</a>
                        started following you.
                    </p>
                @elseif($data['type'] === 'new_message')
                    <p class="text-sm text-gray-800">
                        <a href="{{ route('messages.show', \App\Models\User::find($data['sender_id'])) }}" class="font-medium hover:text-indigo-600">{{ $data['sender_name'] }}</a>
                        sent you a message: "{{ $data['message_preview'] }}"
                    </p>
                @elseif($data['type'] === 'event_reminder')
                    <p class="text-sm text-gray-800">
                        Reminder: <a href="{{ route('events.show', $data['event_id']) }}" class="font-medium hover:text-indigo-600">{{ $data['event_title'] }}</a>
                        starts at {{ $data['starts_at'] }}.
                    </p>
                @endif
                <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
            </div>
            @if(!$notification->read_at)
            <form method="POST" action="{{ route('notifications.markRead', $notification->id) }}">
                @csrf
                <button class="text-xs text-gray-400 hover:text-gray-600 flex-shrink-0">✓</button>
            </form>
            @endif
        </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">🔔</p>
                <p class="text-sm">No notifications yet.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $notifications->links() }}</div>
</div>
@endsection
