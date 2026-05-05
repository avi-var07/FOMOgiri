@extends('layouts.app')
@section('title', 'Discover Events')

@section('content')

{{-- Hero header --}}
<div class="relative rounded-3xl overflow-hidden mb-8 p-8 md:p-12" style="background: linear-gradient(135deg, #1a0533 0%, #0f0a2e 50%, #0a1a2e 100%);">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 rounded-full opacity-20 animate-float" style="background: radial-gradient(circle, #ec4899, transparent 70%);"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 rounded-full opacity-15 animate-float delay-300" style="background: radial-gradient(circle, #7c3aed, transparent 70%);"></div>
    </div>
    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-2">Discover Events 🗺️</h1>
            <p class="text-gray-400">Find what's happening around you right now</p>
        </div>
        @auth
        <a href="{{ route('events.create') }}" class="btn-shimmer text-white font-bold px-6 py-3 rounded-xl hover:scale-105 active:scale-95 transition-all shadow-lg shadow-purple-500/25 shrink-0">
            ✨ Create Event
        </a>
        @endauth
    </div>
</div>

{{-- Category pills --}}
<div class="flex gap-2 flex-wrap mb-5 overflow-x-auto pb-1">
    <a href="{{ route('events.index') }}"
       class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold transition-all hover:scale-105 {{ !request('category') ? 'btn-shimmer text-white' : 'text-gray-400 hover:text-white' }}"
       style="{{ request('category') ? 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);' : '' }}">
        🌐 All
    </a>
    @foreach($categories as $category)
        <a href="{{ route('events.index', ['category' => $category->slug]) }}"
           class="shrink-0 px-4 py-2 rounded-xl text-sm font-semibold transition-all hover:scale-105 {{ request('category') === $category->slug ? 'text-white' : 'text-gray-400 hover:text-white' }}"
           style="{{ request('category') === $category->slug ? 'background: ' . $category->color . '33; border: 1px solid ' . $category->color . '55; color: ' . $category->color . ';' : 'background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.08);' }}">
            {{ $category->icon }} {{ $category->name }}
        </a>
    @endforeach
</div>

{{-- Search & filter bar --}}
<form method="GET" action="{{ route('events.index') }}" class="flex flex-wrap gap-3 mb-8 p-4 rounded-2xl" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.07);">
    <div class="relative flex-1 min-w-48">
        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search events..."
            class="w-full pl-9 pr-4 py-2.5 rounded-xl text-sm text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all"
            style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">
    </div>
    <input type="hidden" name="category" value="{{ request('category') }}">
    <input type="date" name="date" value="{{ request('date') }}"
        class="px-4 py-2.5 rounded-xl text-sm text-gray-300 focus:outline-none focus:ring-2 focus:ring-purple-500/50 transition-all"
        style="background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1);">
    <button type="submit" class="btn-shimmer text-white font-semibold px-5 py-2.5 rounded-xl text-sm hover:scale-105 transition-all">
        Filter
    </button>
    @if(request()->hasAny(['search', 'date']))
        <a href="{{ route('events.index', request('category') ? ['category' => request('category')] : []) }}"
           class="px-4 py-2.5 rounded-xl text-sm text-gray-400 hover:text-white transition-all"
           style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07);">
            ✕ Clear
        </a>
    @endif
</form>

@if($events->isEmpty())
    <div class="text-center py-20">
        <div class="text-6xl mb-4 animate-float inline-block">🔍</div>
        <p class="text-gray-400 font-medium text-lg">No events found</p>
        <p class="text-gray-600 text-sm mt-1">Try different filters or <a href="{{ route('events.index') }}" class="text-purple-400 hover:underline">browse all events</a></p>
    </div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach($events as $event)
            <div class="animate-slide-up" style="animation-delay: {{ $loop->index * 0.04 }}s; opacity: 0;">
                <x-event-card :event="$event" />
            </div>
        @endforeach
    </div>
    <div class="mt-8">{{ $events->links() }}</div>
@endif
@endsection
