<x-app-layout title="Suggestions">
    <div class="mb-6">
        <a href="{{ route('reviewer.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Reviewer Dashboard
        </a>
    </div>
    <x-page-title title="Suggestions" subtitle="Part number and general suggestions from contributors" />

    @if(session('info'))
        <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl text-sm text-blue-800">
            {{ session('info') }}
        </div>
    @endif

    <x-card class="space-y-6 p-6">
        <form method="GET" action="{{ route('reviewer.suggestions') }}" class="flex flex-wrap gap-3 mb-6">
            <div class="relative flex-1 min-w-[300px] group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                    <svg class="h-5 w-5 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search by message, subject, name, or email..."
                       class="w-full pl-12 pr-28 py-3 bg-white border border-[#E5E9F0] rounded-xl shadow-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25] text-sm transition-all outline-none">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                    Search
                </button>
            </div>
            <select name="status" class="py-3 px-4 bg-white border border-[#E5E9F0] rounded-xl text-sm text-[#0A1A25]">
                <option value="">All statuses</option>
                <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#E5E9F0]">
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">From</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Role</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Subject / Type</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Message</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Status</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Date</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suggestions as $s)
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50">
                            <td class="py-3 px-2">
                                <span class="font-medium text-[#0F172A]">{{ $s->from_name }}</span>
                                @if($s->from_email)
                                    <span class="block text-xs text-[#64748B]">{{ $s->from_email }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                @if($s->user_id && $s->user)
                                    <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium bg-[#0B2B4A]/10 text-[#0B2B4A]">{{ $s->user->getRoleNames()->join(', ') ?: '—' }}</span>
                                @else
                                    <span class="text-[#64748B]">Guest</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                @if($s->subject)
                                    <span class="font-medium text-[#0F172A]">{{ $s->subject }}</span>
                                    <span class="block text-xs text-[#64748B]">{{ $s->type === 'part_number' ? 'Part name' : ucfirst(str_replace('_', ' ', $s->type ?? 'part_name')) }}</span>
                                @else
                                    <span class="text-[#64748B]">{{ $s->type === 'part_number' ? 'Part name' : ucfirst(str_replace('_', ' ', $s->type ?? 'part_name')) }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-2 text-[#0F172A] max-w-xs">{{ Str::limit($s->message, 120) }}</td>
                            <td class="py-3 px-2">
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium
                                    @if($s->status === 'new') bg-amber-100 text-amber-800
                                    @elseif($s->status === 'read') bg-gray-100 text-gray-700
                                    @else bg-gray-200 text-gray-600
                                    @endif">
                                    {{ ucfirst($s->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-2 text-[#64748B] whitespace-nowrap">{{ $s->created_at->format('M j, Y H:i') }}</td>
                            <td class="py-3 px-2">
                                @if($suggestionIdsWithPart->contains($s->id))
                                    <span class="text-xs text-[#64748B]">Part created</span>
                                @else
                                    <a href="{{ route('reviewer.parts.create', ['suggestion_id' => $s->id]) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#0B2B4A] text-white text-xs font-medium rounded-lg hover:bg-[#0a2340] transition">
                                        Create part
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-[#64748B]">No suggestions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($suggestions->hasPages())
            <div class="pt-4">
                {{ $suggestions->withQueryString()->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </x-card>
</x-app-layout>
