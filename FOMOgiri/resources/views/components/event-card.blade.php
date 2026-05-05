<div class="card-hover rounded-2xl overflow-hidden group" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
    <div class="relative overflow-hidden">
        <a href="{{ route('events.show', $event) }}">
            <img src="{{ $event->image_url }}" alt="{{ $event->title }}"
                class="w-full h-44 object-cover transition-transform duration-500 group-hover:scale-110">
        </a>
        {{-- Category badge --}}
        <div class="absolute top-3 left-3">
            <span class="text-xs font-bold px-3 py-1 rounded-full backdrop-blur-md"
                style="background: {{ $event->category->color }}33; color: {{ $event->category->color }}; border: 1px solid {{ $event->category->color }}44;">
                {{ $event->category->icon }} {{ $event->category->name }}
            </span>
        </div>
        {{-- Date badge --}}
        <div class="absolute top-3 right-3 glass rounded-xl px-2.5 py-1.5 text-center">
            <p class="text-xs font-bold text-white leading-none">{{ $event->starts_at->format('d') }}</p>
            <p class="text-xs text-gray-300 uppercase leading-none mt-0.5">{{ $event->starts_at->format('M') }}</p>
        </div>
        {{-- Gradient overlay --}}
        <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
    </div>

    <div class="p-4">
        <a href="{{ route('events.show', $event) }}" class="font-bold text-white hover:text-purple-300 transition-colors line-clamp-2 block text-sm leading-snug">
            {{ $event->title }}
        </a>
        <p class="text-xs text-gray-500 mt-1.5 flex items-center gap-1">
            <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/></svg>
            {{ Str::limit($event->location, 28) }}
        </p>

        <div class="flex items-center justify-between mt-3 pt-3" style="border-top: 1px solid rgba(255,255,255,0.06);">
            <div class="flex items-center gap-3 text-xs text-gray-500">
                <span class="flex items-center gap-1 hover:text-pink-400 transition-colors">❤️ {{ $event->likes_count }}</span>
                <span class="flex items-center gap-1">💬 {{ $event->comments_count }}</span>
                <span class="flex items-center gap-1">👥 {{ $event->attendees_count }}</span>
            </div>
            <a href="{{ route('profile.show', $event->user) }}" class="flex items-center gap-1.5 hover:opacity-80 transition-opacity">
                <img src="{{ $event->user->profile_picture_url }}" class="w-5 h-5 rounded-full object-cover" alt="">
                <span class="text-xs text-gray-400">{{ $event->user->name }}</span>
            </a>
        </div>
    </div>
</div>
