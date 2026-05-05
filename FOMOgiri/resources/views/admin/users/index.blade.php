@extends('layouts.admin')
@section('admin-title', 'Users')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b border-gray-200">
            <tr>
                <th class="text-left px-4 py-3 font-medium text-gray-600">User</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Email</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Events</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Followers</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Status</th>
                <th class="text-left px-4 py-3 font-medium text-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($users as $user)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3">
                    <div class="flex items-center gap-2">
                        <img src="{{ $user->profile_picture_url }}" class="w-7 h-7 rounded-full object-cover" alt="">
                        <span class="font-medium">{{ $user->name }}</span>
                        @if($user->is_admin)<span class="text-xs bg-indigo-100 text-indigo-700 px-1.5 py-0.5 rounded ml-1">Admin</span>@endif
                    </div>
                </td>
                <td class="px-4 py-3 text-gray-500">{{ $user->email }}</td>
                <td class="px-4 py-3">{{ $user->events_count }}</td>
                <td class="px-4 py-3">{{ $user->followers_count }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-0.5 rounded-full {{ $user->is_blocked ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                        {{ $user->is_blocked ? 'Blocked' : 'Active' }}
                    </span>
                </td>
                <td class="px-4 py-3">
                    <div class="flex gap-2">
                        @if(!$user->is_admin)
                            @if($user->is_blocked)
                            <form method="POST" action="{{ route('admin.users.unblock', $user) }}">
                                @csrf
                                <button class="text-xs text-green-600 hover:underline">Unblock</button>
                            </form>
                            @else
                            <form method="POST" action="{{ route('admin.users.block', $user) }}">
                                @csrf
                                <button class="text-xs text-orange-600 hover:underline">Block</button>
                            </form>
                            @endif
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete user?')">
                                @csrf @method('DELETE')
                                <button class="text-xs text-red-600 hover:underline">Delete</button>
                            </form>
                        @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
