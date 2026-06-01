<x-app-layout title="Admin Dashboard">
    <div class="space-y-6">
        <!-- Page Header -->
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25] mb-2">Admin Dashboard</h1>
            <p class="text-sm text-[#6B7280]">Manage parts, kits, vendor listings, and system approvals</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Total Parts</p>
                <p class="mt-1 text-2xl font-bold text-[#0A1A25]">{{ number_format($stats['total_parts']) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Pending</p>
                <p class="mt-1 text-2xl font-bold text-[#F59E0B]">{{ number_format($stats['pending_parts']) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Published</p>
                <p class="mt-1 text-2xl font-bold text-[#10B981]">{{ number_format($stats['published_parts']) }}</p>
            </div>
            <div class="bg-white rounded-xl border border-[#E5E9F0] p-4 shadow-sm">
                <p class="text-[10px] uppercase text-[#9AA6B6] font-bold tracking-wider">Vendor Listings</p>
                <p class="mt-1 text-2xl font-bold text-[#0A1A25]">{{ number_format($stats['total_vendor_parts']) }}</p>
            </div>
        </div>

        <!-- Kits Summary Strip -->
        <div class="bg-teal-50 border border-teal-200 rounded-xl p-4 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap gap-6">
                <div>
                    <p class="text-[10px] uppercase text-teal-600 font-bold tracking-wider">Total Kits</p>
                    <p class="text-xl font-bold text-teal-900">{{ $stats['total_kits'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase text-teal-600 font-bold tracking-wider">Published</p>
                    <p class="text-xl font-bold text-green-700">{{ $stats['published_kits'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] uppercase text-teal-600 font-bold tracking-wider">Draft</p>
                    <p class="text-xl font-bold text-gray-600">{{ $stats['draft_kits'] }}</p>
                </div>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.kits.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-teal-600 text-white text-sm font-bold rounded-xl hover:bg-teal-700 transition shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Create Kit
                </a>
                <a href="{{ route('admin.kits.index') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-teal-300 text-teal-700 text-sm font-bold rounded-xl hover:bg-teal-50 transition">
                    View All Kits
                </a>
            </div>
        </div>

        <!-- Search -->
        <div class="bg-white rounded-xl border border-[#E5E9F0] p-5 shadow-sm">
            <form method="GET" action="{{ route('admin.dashboard') }}" class="w-full">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-[#6B7280]">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text"
                           name="q"
                           value="{{ old('q', $searchQuery ?? '') }}"
                           placeholder="Search parts by name, part number, SKU, keyword, or vendor listing..."
                           class="w-full pl-12 pr-4 py-3 bg-white border border-[#E5E9F0] rounded-xl text-[#0A1A25] text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]">
                    <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 px-4 py-2 bg-[#0B2B4A] text-white text-sm font-bold rounded-lg hover:bg-[#0a2340] transition">
                        Search
                    </button>
                </div>
            </form>
        </div>

        @if(isset($searchQuery) && strlen(trim($searchQuery)) >= 2)
            <!-- Search Results -->
            <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                <div class="border-b border-[#E5E9F0] px-5 py-3 flex items-center justify-between">
                    <h2 class="text-base font-bold text-[#0A1A25]">Search results for "{{ e($searchQuery) }}"</h2>
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-[#0B2B4A] hover:underline font-medium">Clear</a>
                </div>
                <div class="p-5 space-y-6">
                    @if($searchParts->isNotEmpty())
                        <div>
                            <h3 class="text-sm font-bold text-[#6B7280] uppercase tracking-wider mb-3">Library Parts ({{ $searchParts->count() }})</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                @foreach($searchParts as $part)
                                    @php $imagePath = resolve_part_image($part); @endphp
                                    <div class="border border-[#E5E9F0] rounded-xl overflow-hidden hover:shadow-md transition-shadow">
                                        <div class="p-3 flex gap-3">
                                            <div class="w-16 h-16 bg-gray-50 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                                                @if($imagePath)
                                                    <img src="{{ $imagePath }}" alt="" class="w-full h-full object-contain" onerror="this.parentElement.innerHTML='<span class=\'text-[10px] text-gray-400\'>No photo</span>'">
                                                @else
                                                    <span class="text-[10px] text-gray-400">No photo</span>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[10px] uppercase text-[#6B7280] font-medium">{{ $part->part_number }}</p>
                                                <p class="text-sm font-semibold text-[#0A1A25] line-clamp-4" title="{{ $part->name }}">{{ $part->name }}</p>
                                                <span class="inline-flex mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium
                                                    @if($part->status === 'published') bg-green-100 text-green-800
                                                    @elseif($part->status === 'pending') bg-amber-100 text-amber-800
                                                    @else bg-gray-100 text-gray-700
                                                    @endif">{{ ucfirst($part->status) }}</span>
                                                <div class="flex flex-wrap gap-1 mt-2">
                                                    <a href="{{ $part->full_url }}" class="text-[10px] font-bold text-[#0B2B4A] hover:underline">View</a>
                                                    @if($part->status === 'pending')
                                                        <a href="{{ route('admin.parts.review', $part) }}" class="text-[10px] font-bold text-blue-600 hover:underline">Review</a>
                                                    @endif
                                                    <a href="{{ route('parts.edit', $part) }}" class="text-[10px] font-bold text-violet-600 hover:underline">Edit</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if($searchVendorParts->isNotEmpty())
                        <div>
                            <h3 class="text-sm font-bold text-[#6B7280] uppercase tracking-wider mb-3">Vendor Listings ({{ $searchVendorParts->count() }})</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                                @foreach($searchVendorParts as $vp)
                                    @php
                                        $part = $vp->part;
                                        $imagePath = $part ? resolve_part_image($part) : null;
                                    @endphp
                                    <div class="border border-[#E5E9F0] rounded-xl overflow-hidden hover:shadow-md transition-shadow">
                                        <div class="p-3 flex gap-3">
                                            <div class="w-16 h-16 bg-gray-50 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                                                @if($imagePath)
                                                    <img src="{{ $imagePath }}" alt="" class="w-full h-full object-contain" onerror="this.parentElement.innerHTML='<span class=\'text-[10px] text-gray-400\'>No photo</span>'">
                                                @else
                                                    <span class="text-[10px] text-gray-400">No photo</span>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="text-[10px] uppercase text-[#6B7280] font-medium">{{ $part ? $part->part_number : '—' }}</p>
                                                <p class="text-sm font-semibold text-[#0A1A25] line-clamp-4" title="{{ $part ? $part->name : '' }}">{{ $part ? $part->name : 'Part' }}</p>
                                                @if($vp->vendor)
                                                    <p class="text-[10px] text-[#6B7280] truncate">{{ $vp->vendor->name }}</p>
                                                @endif
                                                <span class="inline-flex mt-1 px-1.5 py-0.5 rounded text-[10px] font-medium
                                                    @if($vp->status === 'approved') bg-green-100 text-green-800
                                                    @elseif($vp->status === 'pending') bg-amber-100 text-amber-800
                                                    @else bg-gray-100 text-gray-700
                                                    @endif">{{ ucfirst($vp->status) }}</span>
                                                <div class="flex flex-wrap gap-1 mt-2">
                                                    @if($part)
                                                        <a href="{{ $part->full_url }}" class="text-[10px] font-bold text-[#0B2B4A] hover:underline">View part</a>
                                                    @endif
                                                    <a href="{{ route('admin.vendor-parts.edit', $vp) }}" class="text-[10px] font-bold text-violet-600 hover:underline">Edit</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @if($searchParts->isEmpty() && $searchVendorParts->isEmpty())
                        <p class="text-[#6B7280] text-center py-8">No library parts or vendor listings match your search.</p>
                    @endif
                </div>
            </div>
        @endif

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl border border-[#E5E9F0] p-6 shadow-sm overflow-visible">
            <h2 class="text-base font-bold text-[#0A1A25] mb-4">Quick Actions</h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-3">
                <a href="{{ route('parts.create') }}"
                   class="w-full px-4 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add Standard Part
                </a>
                <a href="{{ route('admin.kits.create') }}"
                   class="w-full px-4 py-2.5 bg-teal-600 text-white text-sm font-bold rounded-xl hover:bg-teal-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    Create Kit
                </a>
                <a href="{{ route('admin.kits.index') }}"
                   class="w-full px-4 py-2.5 bg-cyan-600 text-white text-sm font-bold rounded-xl hover:bg-cyan-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                    Manage Kits
                </a>
                <a href="{{ route('admin.categories.index') }}"
                   class="w-full px-4 py-2.5 bg-slate-600 text-white text-sm font-bold rounded-xl hover:bg-slate-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    Categories
                </a>
                <a href="{{ route('admin.pending') }}"
                   class="w-full px-4 py-2.5 bg-amber-500 text-white text-sm font-bold rounded-xl hover:bg-amber-600 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Pending Queue
                </a>
                <a href="{{ route('admin.approved') }}"
                   class="w-full px-4 py-2.5 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Approved Parts
                </a>
                <a href="{{ route('admin.rejected') }}"
                   class="w-full px-4 py-2.5 bg-red-600 text-white text-sm font-bold rounded-xl hover:bg-red-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    Rejected Parts
                </a>
                <a href="{{ route('admin.feedback') }}"
                   class="w-full px-4 py-2.5 bg-sky-600 text-white text-sm font-bold rounded-xl hover:bg-sky-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-8 4h5m-9 5l-3-3m0 0a9 9 0 1118 0 9 9 0 01-18 0z"/></svg>
                    Feedback
                </a>
                <a href="{{ route('admin.suggestions') }}"
                   class="w-full px-4 py-2.5 bg-purple-600 text-white text-sm font-bold rounded-xl hover:bg-purple-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-3-3v6m8-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Suggestions
                </a>

                <a href="{{ route('admin.role-requests') }}"
                   class="w-full px-4 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V10H2v10h5m10 0v-6a3 3 0 00-6 0v6m6 0h-6"/></svg>
                    Role Applications
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="w-full px-4 py-2.5 bg-gray-600 text-white text-sm font-bold rounded-xl hover:bg-gray-700 transition shadow-sm flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5V10H2v10h5m10 0v-6a3 3 0 00-6 0v6m6 0h-6"/></svg>
                    Manage Users
                </a>
            </div>
        </div>
    </div>
</x-app-layout>

