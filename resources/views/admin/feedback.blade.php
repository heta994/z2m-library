<x-app-layout title="Part Feedback">
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Admin Dashboard
        </a>
    </div>
    <x-page-title title="Part Feedback" subtitle="All feedback submitted by contributors" />

    <x-card class="space-y-6 p-6">
        <form method="GET" action="{{ route('admin.feedback') }}" class="mb-6">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                    <svg class="h-5 w-5 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search by message, name, email, or part..."
                       class="w-full pl-12 pr-24 py-3 bg-white border border-[#E5E9F0] rounded-xl shadow-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25] text-sm transition-all outline-none">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                    Search
                </button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#E5E9F0]">
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Part</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">From</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Role</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Message</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Date</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($feedbackList as $fb)
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50">
                            <td class="py-3 px-2">
                                @if($fb->part)
                                    <a href="{{ $fb->part->full_url }}" target="_blank" class="text-[#0B2B4A] hover:underline font-medium">
                                        {{ $fb->part->part_number }}
                                    </a>
                                    <span class="block text-xs text-[#64748B]">{{ $fb->part->name }}</span>
                                @else
                                    <span class="text-[#64748B]">—</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                <span class="font-medium text-[#0F172A]">{{ $fb->name ?? $fb->user?->name ?? '—' }}</span>
                                @if($fb->email ?? $fb->user?->email)
                                    <span class="block text-xs text-[#64748B]">{{ $fb->email ?? $fb->user?->email }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                @if($fb->user_id && $fb->user)
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-[#0B2B4A]/10 text-[#0B2B4A]">{{ $fb->user->getRoleNames()->join(', ') ?: '—' }}</span>
                                @else
                                    <span class="text-[#64748B]">Guest</span>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-[#0F172A] max-w-xs">{{ Str::limit($fb->message, 120) }}</td>
                            <td class="py-3 px-2 text-[#64748B] whitespace-nowrap">{{ $fb->created_at->format('M j, Y H:i') }}</td>
                            <td class="py-3 px-2">
                                <div class="flex items-center gap-3">
                                    @if($fb->part)
                                        <a href="{{ route('parts.edit', $fb->part) }}"
                                           class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B2B4A] hover:text-blue-700 hover:underline transition">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            Edit Part
                                        </a>
                                    @endif
                                    <form method="POST" action="{{ route('admin.feedback.destroy', $fb) }}" class="inline" onsubmit="return confirm('Delete this feedback?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800 text-xs font-medium">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#64748B]">No feedback yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($feedbackList->hasPages())
            <div class="pt-4">
                {{ $feedbackList->withQueryString()->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </x-card>
</x-app-layout>
