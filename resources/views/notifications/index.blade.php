<x-app-layout title="Notifications">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-3xl font-bold text-[#0A1A25] mb-1">Notifications</h1>
                <p class="text-sm text-[#6B7280]">View and manage all your notifications</p>
            </div>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.mark-read') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-semibold rounded-xl hover:bg-[#0a2340] transition shadow-sm">
                        Mark all read
                    </button>
                </form>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm overflow-hidden">
            @if($notifications->isEmpty())
                <div class="px-6 py-16 text-center">
                    <div class="w-16 h-16 mx-auto rounded-full bg-gray-100 flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                    </div>
                    <p class="text-base font-medium text-[#64748B]">No notifications yet</p>
                    <p class="text-sm text-[#94a3b8] mt-1">You're all caught up</p>
                </div>
            @else
                <ul class="divide-y divide-gray-100">
                    @foreach($notifications as $notification)
                        @php
                            $data = $notification->data ?? [];
                            $type = $data['type'] ?? '';
                            $accent = match($type) {
                                'vendor_part_submitted' => 'bg-emerald-500',
                                'part_feedback' => 'bg-amber-500',
                                'suggestion' => 'bg-violet-500',
                                'role_application' => 'bg-sky-500',
                                'role_user_login' => 'bg-teal-500',
                                'part_submitted' => 'bg-[#0B2B4A]',
                                'part_approved' => 'bg-green-500',
                                'part_rejected' => 'bg-red-500',
                                'new_part_approved' => 'bg-emerald-500',
                                'vendor_part_approved' => 'bg-green-500',
                                'vendor_part_rejected' => 'bg-red-500',
                                default => 'bg-[#0B2B4A]',
                            };
                            $isUnread = $notification->read_at === null;
                        @endphp
                        <li class="{{ $isUnread ? 'bg-blue-50/50' : '' }}">
                            <a href="{{ route('notifications.read-redirect', $notification->id) }}"
                                class="flex gap-4 px-6 py-4 hover:bg-gray-50/80 text-left transition-colors group">
                                <span class="shrink-0 w-1 rounded-full {{ $accent }} mt-1.5 self-start" aria-hidden="true"></span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-medium text-[#0F172A] leading-snug group-hover:text-[#0B2B4A]">
                                        {{ $data['message'] ?? 'New activity' }}
                                    </p>
                                    @if(!empty($data['part_number']) || !empty($data['part_name']))
                                        <p class="text-xs text-[#64748B] mt-1 line-clamp-2">
                                            {{ $data['part_number'] ?? '' }}@if(!empty($data['part_number']) && !empty($data['part_name'])) · @endif{{ $data['part_name'] ?? '' }}
                                        </p>
                                    @endif
                                    @if(!empty($data['subject']) && $type === 'suggestion')
                                        <p class="text-xs text-[#64748B] mt-1 line-clamp-2">{{ $data['subject'] }}</p>
                                    @endif
                                    <p class="text-[11px] text-[#94a3b8] mt-1.5 flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        {{ $notification->created_at->diffForHumans() }}
                                        @if($isUnread)
                                            <span class="ml-2 inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-medium bg-blue-100 text-blue-800">New</span>
                                        @endif
                                    </p>
                                </div>
                                <svg class="w-5 h-5 text-gray-300 shrink-0 self-center group-hover:text-[#0B2B4A] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
                @if($notifications->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50">
                        {{ $notifications->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
