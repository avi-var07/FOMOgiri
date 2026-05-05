@extends('layouts.admin')
@section('admin-title', 'Events')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Event</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Host</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Category</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Date</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($events as $event)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <a href="{{ route('events.show', $event) }}" class="font-medium hover:text-indigo-600 line-clamp-1">{{ $event->title }}</a>
                </td>
                <td class="px-4 py-3 text-gray-500">{{ $event->user->name }}</td>
                <td class="px-4 py-3">{{ $event->category->icon }} {{ $event->category->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $event->starts_at->format('M d, Y') }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $event->is_published ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                        {{ $event->is_published ? 'Published' : 'Hidden' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        <form method="POST" action="{{ route('admin.events.toggle', $event) }}">
                            @csrf
                            <button class="text-xs text-indigo-600 hover:underline">{{ $event->is_published ? 'Hide' : 'Publish' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete event?')">
                            @csrf @method('DELETE')
                            <button class="text-xs text-red-600 hover:underline">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $events->links() }}</div>
@endsection
