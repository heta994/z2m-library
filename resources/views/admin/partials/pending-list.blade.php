        @if(!$filterType || $filterType === 'parts')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0A1A25]">Part Submissions</h2>
                @if($pendingParts->total() > 0)
                    <p class="text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">
                        {{ $pendingParts->firstItem() ?? 0 }}-{{ $pendingParts->lastItem() ?? 0 }} of {{ $pendingParts->total() }} results
                    </p>
                @endif
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                @forelse($pendingParts as $part)
                    <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col p-4">
                        <!-- Header: Category -->
                        @if($part->category)
                            <div class="flex items-center gap-1.5 mb-3 flex-shrink-0">
                                <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#0A1A25] bg-[#EAF3FF] rounded-full">
                                    {{ $part->category?->display_name }}
                                </span>
                                @if($part->subcategory)
                                    <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#0B2B4A] bg-blue-50 rounded-full">
                                        {{ $part->subcategory->name }}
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
                                <div class="flex items-center gap-1 text-[10px] text-[#9AA6B6]">
                                    <span>By <span class="font-bold text-[#6B7280]">{{ $part->creator->name ?? 'Unknown' }}</span></span>
                                    <span>•</span>
                                    <span>{{ optional($part->submitted_at)->diffForHumans() }}</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-auto pt-2 grid grid-cols-2 gap-1.5">
                                <a href="{{ route('admin.parts.review', $part) }}" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition">
                                    Review
                                </a>
                                <a href="{{ route('parts.edit', ['part' => $part, 'source' => 'pending']) }}" 
                                   style="background-color: #8B5CF6; color: white;" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 text-[10px] font-bold rounded-lg">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.parts.approve', $part) }}" onsubmit="return confirm('Approve this part?');" class="col-span-1">
                                    @csrf
                                    <button type="submit" class="w-full px-2 py-1.5 bg-green-600 text-white text-[10px] font-bold rounded-lg hover:bg-green-700 transition">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.parts.reject', $part) }}" onsubmit="return confirm('Reject this part?');" class="col-span-1">
                                    @csrf
                                    <input type="hidden" name="rejection_reason" value="Rejected by admin">
                                    <button type="submit" class="w-full px-2 py-1.5 bg-red-600 text-white text-[10px] font-bold rounded-lg hover:bg-red-700 transition">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                        <p class="text-[#6B7280] text-sm">No part submissions awaiting review.</p>
                    </div>
                @endforelse
            </div>
            
            @if($pendingParts->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $pendingParts->appends(request()->except('parts_page'))->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        @endif

        @if(!$filterType || $filterType === 'vendor')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0A1A25]">Vendor Listings</h2>
                @if($pendingVendorParts->total() > 0)
                    <p class="text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">
                        {{ $pendingVendorParts->firstItem() ?? 0 }}-{{ $pendingVendorParts->lastItem() ?? 0 }} of {{ $pendingVendorParts->total() }} results
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                @forelse($pendingVendorParts as $vendor)
                    <div class="bg-white rounded-xl border border-[#E5E9F0] shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col p-4">
                        <!-- Vendor Badge -->
                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#0A1A25] bg-blue-50 rounded-full mb-3 flex-shrink-0 w-fit">
                            {{ $vendor->vendor->name ?? 'N/A' }}
                        </span>

                        <!-- Part Image Thumbnail -->
                        <div class="w-full h-32 bg-gray-50 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0 border border-[#E5E9F0] mb-3">
                            @php
                                $vImagePath = $vendor->part ? resolve_part_image($vendor->part) : null;
                            @endphp
                            @if($vImagePath)
                                <img src="{{ $vImagePath }}" 
                                     alt="{{ $vendor->part->name ?? 'Vendor Part' }}"
                                     class="w-full h-full object-contain p-2 part-image"
                                     onerror="this.parentElement.innerHTML='<div class=\'text-[#9AA6B6] text-[10px]\'>No Photo</div>'">
                            @else
                                <div class="text-[#9AA6B6] text-[10px]">No Photo</div>
                            @endif
                        </div>
                        
                        <div class="flex-grow flex flex-col min-h-0">
                            <div class="flex-shrink-0 mb-3">
                                @if($vendor->product_url)
                                <p class="text-[10px] uppercase text-[#6B7280] font-medium leading-none mb-1 truncate">
                                    <a href="{{ $vendor->product_url }}" target="_blank" rel="noopener noreferrer" class="hover:underline">{{ $vendor->vendor_company_name ?: ($vendor->vendor->name ?? 'Vendor link') }}</a>
                                </p>
                                @endif
                                <h3 class="text-sm font-bold text-[#0A1A25] mb-1 line-clamp-4 leading-snug h-20">{{ $vendor->part ? $vendor->part->name : 'Part Not Found' }}</h3>
                                <div class="flex items-center gap-1 text-[10px] text-[#9AA6B6]">
                                    <span>By <span class="font-bold text-[#6B7280]">{{ $vendor->submittedBy->name ?? 'Unknown' }}</span></span>
                                    <span>•</span>
                                    <span>{{ optional($vendor->submitted_at)->diffForHumans() }}</span>
                                </div>
                            </div>

                            <!-- Price/Stock Info -->
                            <div class="grid grid-cols-3 gap-2 py-2 border-y border-[#E5E9F0] mb-3 flex-shrink-0">
                                <div>
                                    <span class="text-[9px] uppercase text-[#9AA6B6] block font-bold">Price</span>
                                    <span class="text-xs font-bold text-[#0A1A25]">{{ $vendor->currency }} {{ $vendor->price ?? 'N/A' }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase text-[#9AA6B6] block font-bold">Stock</span>
                                    <span class="text-xs font-bold text-[#0A1A25]">{{ $vendor->stock ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-[9px] uppercase text-[#9AA6B6] block font-bold">Region</span>
                                    <span class="text-xs font-bold text-[#0A1A25]">{{ $vendor->region ?? 'N/A' }}</span>
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-auto pt-2 grid grid-cols-2 gap-1.5">
                                <a href="{{ route('admin.vendor-parts.edit', $vendor) }}" 
                                   style="background-color: #8B5CF6; color: white;" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 text-[10px] font-bold rounded-lg">
                                    Edit
                                </a>
                                @if($vendor->part)
                                    <a href="{{ $vendor->part->full_url }}" target="_blank"
                                       class="inline-flex items-center justify-center px-2 py-1.5 border border-[#E5E9F0] text-[#0A1A25] text-[10px] font-bold rounded-lg hover:bg-gray-50 transition">
                                        View
                                    </a>
                                @else
                                    <div class="inline-flex items-center justify-center px-2 py-1.5 bg-gray-100 text-gray-400 text-[10px] font-bold rounded-lg cursor-not-allowed">
                                        View
                                    </div>
                                @endif
                                <form method="POST" action="{{ route('admin.vendor-parts.approve', $vendor) }}" onsubmit="return confirm('Approve this?');" class="col-span-1">
                                    @csrf
                                    <button type="submit" class="w-full px-2 py-1.5 bg-green-600 text-white text-[10px] font-bold rounded-lg hover:bg-green-700 transition">
                                        Approve
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.vendor-parts.reject', $vendor) }}" onsubmit="return confirm('Reject this?');" class="col-span-1">
                                    @csrf
                                    <input type="hidden" name="rejection_reason" value="Rejected by admin">
                                    <button type="submit" class="w-full px-2 py-1.5 bg-red-600 text-white text-[10px] font-bold rounded-lg hover:bg-red-700 transition">
                                        Reject
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                        <p class="text-[#6B7280] text-sm">No vendor submissions awaiting review.</p>
                    </div>
                @endforelse
            </div>
            
            @if($pendingVendorParts->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $pendingVendorParts->appends(request()->except('vendors_page'))->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        @endif
