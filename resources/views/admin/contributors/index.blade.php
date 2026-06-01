<x-app-layout title="Contributors">
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Admin Dashboard
        </a>
    </div>
    <x-page-title title="Contributors" subtitle="People who submitted suggestions or feedback – sorted by approved contributions" />

    <x-card class="space-y-6 p-6">
        <form method="GET" action="{{ route('admin.contributors.index') }}" class="mb-6">
            <div class="relative max-w-md group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                    <svg class="h-5 w-5 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by name or email..." class="w-full pl-12 pr-28 py-3 bg-white border border-[#E5E9F0] rounded-xl shadow-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25] text-sm transition-all outline-none">
                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                    Search
                </button>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-[#E5E9F0]">
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Contributor</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Suggestions</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Feedback</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Approved</th>
                        <th class="text-left py-3 px-2 font-bold text-[#334155] uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contributors as $c)
                        <tr class="border-b border-gray-100 hover:bg-gray-50/50">
                            <td class="py-3 px-2">
                                @php
                                    $fullName = trim((string) ($c['name'] ?? ''));
                                    $firstName = trim((string) (preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY)[0] ?? ''));
                                    $displayName = $firstName !== '' ? $firstName : $fullName;
                                @endphp
                                <a href="{{ route('contributors.show', $c['key']) }}" class="font-medium text-[#0B2B4A] hover:underline" title="{{ $fullName }}">{{ $displayName }}</a>
                                @if($c['email'])
                                    <span class="block text-xs text-[#64748B]">{{ $c['email'] }}</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                <span class="text-[#0F172A]">{{ $c['suggestions_count'] }}</span>
                                @if($c['approved_suggestions'] > 0)
                                    <span class="text-xs text-green-600">({{ $c['approved_suggestions'] }} approved)</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                <span class="text-[#0F172A]">{{ $c['feedback_count'] }}</span>
                                @if($c['approved_feedback'] > 0)
                                    <span class="text-xs text-green-600">({{ $c['approved_feedback'] }} approved)</span>
                                @endif
                            </td>
                            <td class="py-3 px-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $c['approved_total'] > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">{{ $c['approved_total'] }}</span>
                            </td>
                            <td class="py-3 px-2">
                                <a href="{{ route('contributors.show', $c['key']) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-[#0B2B4A] text-white text-xs font-medium rounded-lg hover:bg-[#0a2340] transition">View details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-[#64748B]">No contributors yet. Suggestions and feedback will appear here.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-card>
</x-app-layout>
