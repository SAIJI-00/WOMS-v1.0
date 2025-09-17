@props(['location' => 'in', 'totalUnread' => 0])

@if ($totalUnread > 0)
    <div class="{{ $location === 'out' ? 'absolute top-0 right-0' : 'relative' }} h-2.5 w-2.5 rounded-full">
        <span class="relative flex h-3.5 w-3.5">
            <span
                class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
            <span
                class="relative inline-flex items-center justify-center rounded-full h-3.5 w-3.5 bg-red-600 text-white text-xs">
                {{ $totalUnread }}
            </span>
        </span>
    </div>
@endif
