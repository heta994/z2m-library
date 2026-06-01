<x-app-layout title="Pending Approvals">
    <div class="mb-6">
        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back to Admin Dashboard
        </a>
    </div>
    <x-page-title title="Pending Approvals" subtitle="Approve or reject recent submissions" />

    <x-card class="space-y-8 p-6">
        <!-- Filter: Parts / Vendor -->
        <div class="flex flex-wrap items-center gap-2 mb-6">
            @php
                $basePending = ['q' => request('q')];
            @endphp
            <a href="{{ route('admin.pending', $basePending) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ (!$filterType || $filterType === 'all') ? 'bg-[#0B2B4A] text-white' : 'bg-white border border-[#E5E9F0] text-[#0A1A25] hover:bg-gray-50' }}">
                All
            </a>
            <a href="{{ route('admin.pending', array_merge($basePending, ['type' => 'parts'])) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ ($filterType === 'parts') ? 'bg-[#0B2B4A] text-white' : 'bg-white border border-[#E5E9F0] text-[#0A1A25] hover:bg-gray-50' }}">
                Parts
            </a>
            <a href="{{ route('admin.pending', array_merge($basePending, ['type' => 'vendor'])) }}"
               class="px-4 py-2.5 rounded-xl text-sm font-bold transition {{ ($filterType === 'vendor') ? 'bg-[#0B2B4A] text-white' : 'bg-white border border-[#E5E9F0] text-[#0A1A25] hover:bg-gray-50' }}">
                Vendor
            </a>
        </div>

        <!-- Search Bar -->
        <form method="GET" action="{{ route('admin.pending') }}" class="mb-6">
            <div class="relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                    <svg class="h-5 w-5 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                @if(request('type'))
                    <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
                <input type="text" 
                       name="q" 
                       value="{{ request('q') }}" 
                       placeholder="Search parts by name, part number, SKU, or keyword..."
                       class="w-full pl-12 pr-32 py-3 bg-white border border-[#E5E9F0] rounded-xl shadow-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25] text-sm transition-all outline-none">
                
                <div class="absolute inset-y-0 right-2 flex items-center gap-2">
                    @if(request('q'))
                        <a href="{{ route('admin.pending') }}" 
                           class="p-1 text-[#6B7280] hover:text-[#0A1A25] transition"
                           title="Clear search">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </a>
                    @endif
                    <button type="submit" class="px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                        Search
                    </button>
                </div>
            </div>
        </form>
        
        @if(request('q') && (!$filterType || $filterType === 'parts'))
            <div class="mb-4 flex items-center justify-between">
                <p class="text-sm text-[#6B7280]">
                    Search results for "<span class="font-medium text-[#0A1A25]">{{ request('q') }}</span>" - {{ $pendingParts->total() }} part(s) found
                </p>
                <a href="{{ route('admin.pending', ['type' => $filterType]) }}" class="text-sm text-[#0B2B4A] hover:underline">Clear search</a>
            </div>
        @endif

        <div id="pending-list-container"
             x-data="{
                pollPending() {
                    fetch(window.location.href, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.text())
                    .then(html => {
                        this.$el.innerHTML = html;
                    })
                    .catch(err => console.error('Polling error:', err));
                }
             }"
             x-init="setInterval(() => pollPending(), 5000)">
            @include('admin.partials.pending-list')
        </div>
    </x-card>
</x-app-layout>

