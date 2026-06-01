@forelse($notifications as $notification)
    <a href="{{ $notification->data['url'] ?? '#' }}" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-50 last:border-0 transition-colors">
        <div class="flex items-start gap-3">
            <div class="flex-shrink-0 mt-1">
                @if(isset($notification->type) && str_contains($notification->type, 'Rejected'))
                    <div class="w-2 h-2 rounded-full bg-red-500"></div>
                @elseif(isset($notification->type) && str_contains($notification->type, 'Approved'))
                    <div class="w-2 h-2 rounded-full bg-green-500"></div>
                @else
                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                @endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-sm text-gray-800 font-medium line-clamp-2">{{ $notification->data['message'] ?? 'New notification' }}</p>
                @if(isset($notification->data['part_number']))
                    <p class="text-xs text-gray-500 mt-0.5">Part: {{ $notification->data['part_number'] }}</p>
                @endif
                @if(isset($notification->data['rejection_reason']))
                    <p class="text-xs text-red-600 mt-1 line-clamp-2 bg-red-50 p-1 rounded">{{ $notification->data['rejection_reason'] }}</p>
                @endif
                <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
            </div>
        </div>
    </a>
@empty
    <div class="px-4 py-8 text-center text-gray-500 text-sm">
        <div class="mx-auto w-8 h-8 text-gray-300 mb-2">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
        </div>
        No new notifications
    </div>
@endforelse
