@extends('layouts.app')
@section('title', 'Messages')

@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-xl font-bold mb-5">Messages</h1>

    @if($conversations->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 p-10 text-center">
            <p class="text-gray-400 text-sm">No conversations yet.</p>
            <a href="{{ route('events.index') }}" class="mt-3 inline-block text-indigo-600 text-sm hover:underline">Discover events and connect with people →</a>
        </div>
    @else
        <div class="space-y-2">
            @foreach($conversations as $person)
            <a href="{{ route('messages.show', $person) }}" class="flex items-center gap-3 bg-white rounded-xl border border-gray-100 p-4 hover:border-indigo-200 transition">
                <div class="relative">
                    <img src="{{ $person->profile_picture_url }}" class="w-11 h-11 rounded-full object-cover" alt="">
                    @if($person->isOnline())
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-400 rounded-full border-2 border-white"></span>
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium text-gray-900 truncate">{{ $person->name }}</p>
                    @if($person->username)<p class="text-xs text-gray-400">@{{ $person->username }}</p>@endif
                </div>
                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
