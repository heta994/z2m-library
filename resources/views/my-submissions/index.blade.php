<x-app-layout title="My Submissions">
    <div class="space-y-6">
        <!-- Page Header -->
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25] mb-2">My Submissions</h1>
            <p class="text-sm text-[#6B7280]">View and track your submitted parts and vendor listings</p>
        </div>

        <!-- Parts Submissions Table -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                <h2 class="text-xl font-bold text-[#0A1A25]">Parts Submitted</h2>
                
                <!-- Search Form -->
                <form method="GET" action="{{ route('my-submissions.index') }}" class="flex w-full md:w-auto">
                    <div class="relative w-full md:w-80 group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none transition-colors group-focus-within:text-[#0B2B4A]">
                            <svg class="h-4 w-4 text-[#9AA6B6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}" 
                               placeholder="Search parts..."
                               class="w-full pl-9 pr-32 py-2.5 bg-gray-50 border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] text-[#0A1A25] transition-all outline-none">
                        
                        <div class="absolute inset-y-0 right-1 flex items-center gap-1">
                            @if(request('q'))
                                <a href="{{ route('my-submissions.index') }}" 
                                   class="p-1 text-[#6B7280] hover:text-red-500 transition"
                                   title="Clear search">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                </a>
                            @endif
                            <button type="submit" class="px-4 py-1.5 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                                Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            @if($parts->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E9F0]">
                        <thead class="bg-[#F5F7FA]">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Part Number</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Part Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Category</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Manufacturer</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Submitted</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#E5E9F0]">
                            @foreach($parts as $part)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-[#0A1A25]">{{ $part->part_number }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="text-sm font-semibold text-[#0A1A25]">{{ $part->name }}</p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-sm text-[#6B7280]">
                                            @if($part->subtitle)
                                                <span class="text-[11px] text-gray-400 font-normal">{{ $part->subtitle }}</span><br>
                                            @endif
                                            {{ $part->category?->display_name ?? 'N/A' }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-sm text-[#6B7280]">
                                            @php
                                                $displayMfr = 'N/A';
                                                if ($part->partManufacturers->count() > 0) {
                                                    $primary = $part->partManufacturers->where('is_primary', true)->first() ?? $part->partManufacturers->first();
                                                    $displayMfr = $primary->manufacturer_name;
                                                } elseif ($part->manufacturer) {
                                                    $displayMfr = $part->manufacturer->name;
                                                }
                                            @endphp
                                            {{ $displayMfr }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if($part->status === 'published')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                                Approved
                                            </span>
                                        @elseif($part->status === 'pending')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-orange-700 bg-orange-100 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                Pending
                                            </span>
                                        @elseif($part->status === 'draft' && $part->rejected_at)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-red-700 bg-red-100 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                </svg>
                                                Rejected
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-gray-700 bg-gray-100 rounded-full">
                                                Draft
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-xs text-[#6B7280]">
                                            {{ $part->submitted_at ? $part->submitted_at->diffForHumans() : 'Not submitted' }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <a href="{{ $part->full_url }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-[#0B2B4A] text-white text-xs font-medium rounded-lg hover:bg-[#0a2340] transition">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $parts->links() }}
                </div>
            @else
                <p class="text-sm text-[#6B7280] text-center py-8">No parts submitted yet. @if(auth()->user()->hasRole('reviewer') || auth()->user()->hasRole('admin'))<a href="{{ route('parts.create') }}" class="text-[#0B2B4A] hover:underline">Add your first part</a>@else—@endif</p>
            @endif
        </div>

        <!-- Vendor Parts Submissions Table (if vendor) -->
        @if(auth()->user()->hasRole('vendor') && isset($vendorParts))
            <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
                <h2 class="text-xl font-bold text-[#0A1A25] mb-4">Vendor Listings Submitted</h2>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E5E9F0]">
                        <thead class="bg-[#F5F7FA]">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Vendor</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Part Name</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">SKU</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Submitted</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-[#4E5A66] uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-[#E5E9F0]">
                            @foreach($vendorParts as $vendorPart)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-sm font-medium text-[#0A1A25]">{{ $vendorPart->vendor->name ?? 'N/A' }}</p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="text-sm font-semibold text-[#0A1A25]">{{ $vendorPart->part ? $vendorPart->part->name : 'N/A' }}</p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-sm text-[#6B7280]">{{ $vendorPart->vendor_part_number ?? 'N/A' }}</p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if($vendorPart->status === 'approved')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                                Approved
                                            </span>
                                        @elseif($vendorPart->status === 'pending')
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-orange-700 bg-orange-100 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                Pending
                                            </span>
                                        @elseif($vendorPart->status === 'rejected' || ($vendorPart->status === 'pending' && $vendorPart->notes))
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium text-red-700 bg-red-100 rounded-full">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                </svg>
                                                Rejected
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <p class="text-xs text-[#6B7280]">
                                            {{ $vendorPart->submitted_at ? $vendorPart->submitted_at->diffForHumans() : 'N/A' }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @if($vendorPart->part)
                                            <a href="{{ $vendorPart->part->full_url }}" 
                                               class="inline-flex items-center px-3 py-1.5 bg-[#0B2B4A] text-white text-xs font-medium rounded-lg hover:bg-[#0a2340] transition">
                                                View
                                            </a>
                                        @else
                                            <span class="text-xs text-[#6B7280]">N/A</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($vendorParts->hasPages())
                    <div class="mt-4">
                        {{ $vendorParts->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>

