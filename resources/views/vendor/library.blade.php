<x-app-layout title="Global Library - Available Parts">
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-100 rounded-2xl p-6 relative overflow-hidden">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-indigo-600 rounded-xl shadow-lg shadow-indigo-200">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-[#0A1A25]">Available in Library</h1>
                        <p class="text-sm text-[#6B7280] mt-1 font-medium">Browse published parts and add your marketplace listing</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <div class="bg-white/80 backdrop-blur-sm px-4 py-2 rounded-xl border border-indigo-100 shadow-sm">
                        <p class="text-[10px] uppercase tracking-wider text-indigo-600 font-bold">Ready to List</p>
                        <p class="text-xl font-bold text-[#0A1A25]">{{ $totalAvailable }} <span class="text-xs font-medium text-gray-400">Parts</span></p>
                    </div>
                    <a href="{{ route('vendor.dashboard') }}" class="px-5 py-2.5 bg-white border border-gray-200 text-[#0A1A25] text-sm font-bold rounded-xl hover:bg-gray-50 transition shadow-sm">
                        &larr; Dashboard
                    </a>
                </div>
            </div>
        </div>

        <!-- Search & Info Bar -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex-1 max-w-2xl">
                    <form method="GET" action="{{ route('vendor.library') }}" class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" 
                               name="q" 
                               value="{{ request('q') }}" 
                               placeholder="Search by name or part number..."
                               class="w-full pl-11 pr-24 py-2.5 bg-gray-50 border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 text-[#0A1A25]">
                        <div class="absolute inset-y-0 right-0 flex items-center pr-1.5">
                            <button type="submit" class="px-4 py-1.5 bg-indigo-600 text-white text-xs font-bold rounded-lg hover:bg-indigo-700 transition">
                                Search
                            </button>
                        </div>
                    </form>
                </div>
                
                @if(request('q'))
                    <a href="{{ route('vendor.library') }}" class="text-sm text-indigo-600 hover:underline font-medium">Clear Search</a>
                @endif
            </div>
        </div>

        <!-- Parts Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($availableParts as $part)
                <div class="group bg-white rounded-2xl border border-[#E5E9F0] shadow-sm hover:shadow-md hover:border-indigo-300 transition-all overflow-hidden flex flex-col">
                    <!-- Image Wrapper -->
                    <div class="aspect-square bg-gray-50 flex items-center justify-center p-6 relative group-hover:bg-white transition">
                        @php $imagePath = resolve_part_image($part); @endphp
                        @if($imagePath)
                            <img src="{{ $imagePath }}" class="max-w-full max-h-full object-contain filter drop-shadow-sm group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="flex flex-col items-center text-gray-300">
                                <svg class="w-12 h-12 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span class="text-[10px] font-bold uppercase tracking-wider">No Image</span>
                            </div>
                        @endif
                        
                        <!-- Quick Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-indigo-100 text-indigo-700 text-[9px] font-bold px-2 py-0.5 rounded-full border border-indigo-200 uppercase tracking-tighter">Published</span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="p-4 flex-1 flex flex-col">
                        <div class="mb-3">
                            <p class="text-[10px] font-bold text-indigo-600 uppercase tracking-widest mb-1">{{ $part->part_number }}</p>
                            <h3 class="font-bold text-[#0A1A25] leading-snug group-hover:text-indigo-600 transition line-clamp-4" title="{{ $part->name }}">
                                {{ $part->name }}
                            </h3>
                            <p class="text-[11px] text-gray-500 mt-1 truncate">
                                @if($part->subtitle)
                                    {{ $part->subtitle }}
                                    @if($part->category) &bull; @endif
                                @endif
                                @if($part->category)
                                    {{ $part->category?->display_name }}
                                @endif
                            </p>
                        </div>

                        <div class="mt-auto pt-4 border-t border-gray-50 flex items-center justify-between gap-3">
                            <a href="{{ $part->full_url }}" class="text-xs font-bold text-gray-400 hover:text-[#0B2B4A] transition">Details &rarr;</a>
                            <a href="{{ route('vendor-parts.create', ['part_id' => $part->id]) }}" 
                               class="px-4 py-2 bg-indigo-600 text-white text-xs font-bold rounded-xl hover:bg-indigo-700 transition shadow-sm hover:shadow-indigo-100 flex items-center gap-2">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                Add Listing
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center">
                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2 2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-[#0A1A25]">No parts available to list</h3>
                    <p class="text-gray-500 text-sm mt-1">You have already listed all available library parts or no match found.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $availableParts->links() }}
        </div>
    </div>
    <script>
        // Live Search Implementation
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.querySelector('input[name="q"]');
            const searchForm = searchInput ? searchInput.closest('form') : null;
            let searchTimeout;

            if (searchInput && searchForm) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    const query = this.value.trim();
                    
                    if (query.length >= 2 || query.length === 0) {
                        searchTimeout = setTimeout(() => {
                            searchForm.submit();
                        }, 700);
                    }
                });

                if (searchInput.value.length > 0) {
                    searchInput.focus();
                    searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
                }
            }
        });
    </script>
</x-app-layout>
