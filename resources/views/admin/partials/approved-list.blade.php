        @if(!$filterType || $filterType === 'parts')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0A1A25]">Approved Part Submissions</h2>
                @if($approvedParts->total() > 0)
                    <p class="text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">
                        {{ $approvedParts->firstItem() ?? 0 }}-{{ $approvedParts->lastItem() ?? 0 }} of {{ $approvedParts->total() }} results
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                @forelse($approvedParts as $part)
                    <div class="bg-white rounded-xl border border-green-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col p-4 relative">
                        <!-- Success Badge -->
                        <div class="absolute top-3 right-3">
                            <span class="flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                        </div>

                        <!-- Header: Category -->
                        @if($part->category)
                            <div class="flex items-center gap-1.5 mb-3 flex-shrink-0">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#155724] bg-green-50 rounded-full">
                                    {{ $part->category?->display_name }}
                                </span>
                                @if($part->subcategory_name)
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#0B2B4A] bg-blue-50 rounded-full">
                                        {{ $part->subcategory_name }}
                                    </span>
                                @endif
                            </div>
                        @else
                            <div class="mb-3 h-5"></div>
                        @endif

                        <!-- Part Image Thumbnail -->
                        <div class="w-full h-32 bg-gray-50 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0 border border-[#E5E9F0] mb-3">
                            @php
                                $imagePath = resolve_part_image($part);
                            @endphp
                            @if($imagePath)
                                <img src="{{ $imagePath }}" 
                                     alt="{{ $part->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-contain p-2 part-image"
                                     onerror="this.parentElement.innerHTML='<div class=\'text-[#9AA6B6] text-[10px]\'>No Photo</div>'">
                            @else
                                <div class="text-[#9AA6B6] text-[10px]">No Photo</div>
                            @endif
                        </div>
                        
                        <div class="flex-grow flex flex-col min-h-0">
                            <div class="flex-shrink-0 mb-3">
                                <div class="flex items-center gap-2 mb-1">
                                    <p class="text-[10px] uppercase text-[#6B7280] font-medium leading-none">{{ $part->part_number }}</p>
                                    <span class="text-[10px] text-[#9AA6B6] leading-none">•</span>
                                    <p class="text-[10px] uppercase text-[#6B7280] font-medium leading-none">ID: {{ $part->serial_id ?? $part->id }}</p>
                                </div>
                                <h3 class="text-sm font-bold text-[#0A1A25] mb-1 line-clamp-4 leading-snug h-20">{{ $part->name }}</h3>
                                <div class="space-y-0.5">
                                    <p class="text-[10px] text-[#9AA6B6]">
                                        Approved {{ $part->approved_at ? $part->approved_at->diffForHumans() : 'Recently' }} 
                                        @if($part->approver) by <span class="font-bold text-[#6B7280]">{{ $part->approver->name }}</span> @endif
                                    </p>
                                    <p class="text-[10px] text-[#9AA6B6]">
                                        By <span class="font-bold text-[#6B7280]">{{ $part->creator->name ?? 'Unknown' }}</span>
                                    </p>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-auto pt-2 grid grid-cols-2 gap-1.5">
                                <a href="{{ route('admin.parts.review', $part) }}" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition">
                                    Review
                                </a>
                                <a href="{{ route('parts.edit', ['part' => $part, 'source' => 'approved']) }}" 
                                   style="background-color: #8B5CF6; color: white;" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 text-[10px] font-bold rounded-lg">
                                    Edit
                                </a>

                                @if($part->re_rejected_at)
                                    <form method="POST" action="{{ route('admin.parts.re-approve', $part) }}" onsubmit="return confirm('Re-approve this part?');" class="col-span-2">
                                        @csrf
                                        <button type="submit" class="w-full px-2 py-1.5 bg-green-600 text-white text-[10px] font-bold rounded-lg hover:bg-green-700 transition">
                                            Re-approve
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                        <p class="text-[#6B7280] text-sm">No approved parts found.</p>
                    </div>
                @endforelse
            </div>
            
            @if($approvedParts->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $approvedParts->appends(request()->except('parts_page'))->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        @endif

        @if(!$filterType || $filterType === 'vendor')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0A1A25]">Approved Vendor Listings</h2>
                @if($approvedVendorParts->total() > 0)
                    <p class="text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">
                        {{ $approvedVendorParts->firstItem() ?? 0 }}-{{ $approvedVendorParts->lastItem() ?? 0 }} of {{ $approvedVendorParts->total() }} results
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                @forelse($approvedVendorParts as $vendor)
                    <div class="bg-white rounded-xl border border-green-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col p-4 relative">
                        <div class="absolute top-3 right-3">
                            <span class="flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                            </span>
                        </div>
                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#155724] bg-green-50 rounded-full mb-3 flex-shrink-0 w-fit">
                            {{ $vendor->vendor->name ?? 'N/A' }}
                        </span>
                        <div class="w-full h-32 bg-gray-50 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0 border border-[#E5E9F0] mb-3">
                            @php
                                $vImagePath = $vendor->part ? resolve_part_image($vendor->part) : null;
                            @endphp
                            @if($vImagePath)
                                <img src="{{ $vImagePath }}" alt="{{ $vendor->part->name ?? 'Vendor Part' }}" class="w-full h-full object-contain p-2 part-image" onerror="this.parentElement.innerHTML='<div class=\'text-[#9AA6B6] text-[10px]\'>No Photo</div>'">
                            @else
                                <div class="text-[#9AA6B6] text-[10px]">No Photo</div>
                            @endif
                        </div>
                        <div class="flex-grow flex flex-col min-h-0">
                            @if($vendor->product_url)
                            <p class="text-[10px] uppercase text-[#6B7280] font-medium leading-none mb-1 truncate">
                                <a href="{{ $vendor->product_url }}" target="_blank" rel="noopener noreferrer" class="hover:underline">{{ $vendor->vendor_company_name ?: ($vendor->vendor->name ?? 'Vendor link') }}</a>
                            </p>
                            @endif
                            <h3 class="text-sm font-bold text-[#0A1A25] mb-1 line-clamp-4 leading-snug h-20">{{ $vendor->part ? $vendor->part->name : 'Part Not Found' }}</h3>
                            <p class="text-[10px] text-[#9AA6B6] mb-3">
                                Approved {{ $vendor->approved_at ? $vendor->approved_at->diffForHumans() : 'Recently' }}
                            </p>
                            <div class="mt-auto pt-2 grid grid-cols-2 gap-1.5">
                                <a href="{{ route('admin.vendor-parts.edit', $vendor) }}" style="background-color: #8B5CF6; color: white;" class="inline-flex items-center justify-center px-2 py-1.5 text-[10px] font-bold rounded-lg">Edit</a>
                                @if($vendor->part)
                                    <a href="{{ $vendor->part->full_url }}" target="_blank" class="inline-flex items-center justify-center px-2 py-1.5 border border-[#E5E9F0] text-[#0A1A25] text-[10px] font-bold rounded-lg hover:bg-gray-50 transition">View</a>
                                @else
                                    <div class="inline-flex items-center justify-center px-2 py-1.5 bg-gray-100 text-gray-400 text-[10px] font-bold rounded-lg cursor-not-allowed">View</div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                        <p class="text-[#6B7280] text-sm">No approved vendor listings found.</p>
                    </div>
                @endforelse
            </div>
            @if($approvedVendorParts->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $approvedVendorParts->appends(request()->except('vendors_page'))->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        @endif
