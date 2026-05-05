@extends('layouts.admin')
@section('admin-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Total Users</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['users']) }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Total Events</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ number_format($stats['events']) }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Categories</p>
        <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['categories'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <p class="text-sm text-gray-500">Blocked Users</p>
        <p class="text-3xl font-bold text-red-600 mt-1">{{ $stats['blocked_users'] }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold mb-4">Recent Users</h3>
        <div class="space-y-3">
            @foreach($recentUsers as $user)
            <div class="flex items-center gap-3">
                <img src="{{ $user->profile_picture_url }}" class="w-8 h-8 rounded-full object-cover" alt="">
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ $user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $user->email }}</p>
                </div>
                <span class="text-xs text-gray-400">{{ $user->created_at->diffForHumans() }}</span>
            </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="font-semibold mb-4">Recent Events</h3>
        <div class="space-y-3">
            @foreach($recentEvents as $event)
            <div class="flex items-center gap-3">
                <div class="flex-1 min-w-0">
                    <a href="{{ route('events.show', $event) }}" class="text-sm font-medium hover:text-indigo-600 truncate block">{{ $event->title }}</a>
                    <p class="text-xs text-gray-400">by {{ $event->user->name }} · {{ $event->starts_at->format('M d') }}</p>
                </div>
                <span class="text-xs {{ $event->is_published ? 'text-green-600' : 'text-red-500' }}">{{ $event->is_published ? 'Live' : 'Hidden' }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
