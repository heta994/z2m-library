        @if(!$filterType || $filterType === 'parts')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0A1A25]">Rejected Part Submissions</h2>
                @if($rejectedParts->total() > 0)
                    <p class="text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">
                        {{ $rejectedParts->firstItem() ?? 0 }}-{{ $rejectedParts->lastItem() ?? 0 }} of {{ $rejectedParts->total() }} results
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                @forelse($rejectedParts as $part)
                    <div class="bg-white rounded-xl border border-red-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col p-4">
                        <!-- Header: Category -->
                        @if($part->category)
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#721c24] bg-red-50 rounded-full mb-3 flex-shrink-0 w-fit">
                                {{ $part->category?->display_name }}
                            </span>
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
                                
                                <div class="space-y-1 mb-3">
                                    <div class="flex items-center gap-1 text-[10px] text-[#9AA6B6]">
                                        <span>Rejected {{ ($part->re_rejected_at ?: $part->rejected_at) ? ($part->re_rejected_at ?: $part->rejected_at)->diffForHumans() : 'Recently' }}</span>
                                    </div>
                                    @if($part->rejection_reason || $part->re_rejection_reason)
                                        <div class="bg-red-50 border border-red-100 rounded-lg p-2 mt-2">
                                            <p class="text-[9px] uppercase font-bold text-red-800 mb-0.5">Reason:</p>
                                            <p class="text-[10px] text-red-700 line-clamp-3 leading-tight">
                                                {{ $part->re_rejection_reason ?: $part->rejection_reason }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Actions -->
                            <div class="mt-auto pt-2 grid grid-cols-2 gap-1.5">
                                <a href="{{ route('admin.parts.review', $part) }}" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition text-center">
                                    Review
                                </a>
                                <a href="{{ route('parts.edit', ['part' => $part, 'source' => 'rejected']) }}" 
                                   style="background-color: #8B5CF6; color: white;" 
                                   class="inline-flex items-center justify-center px-2 py-1.5 text-[10px] font-bold rounded-lg text-center">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.parts.approve', $part) }}" onsubmit="return confirm('Approve this part?');" class="col-span-2">
                                    @csrf
                                    <button type="submit" class="w-full px-2 py-1.5 bg-green-600 text-white text-[10px] font-bold rounded-lg hover:bg-green-700 transition text-center">
                                        Approve
                                    </button>
                                </form>
                                <a href="{{ $part->full_url }}" target="_blank"
                                   class="col-span-2 inline-flex items-center justify-center px-2 py-1.5 border border-[#E5E9F0] text-[#0A1A25] text-[10px] font-bold rounded-lg hover:bg-gray-50 transition text-center">
                                    View Draft
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                        <p class="text-[#6B7280] text-sm">No rejected parts found.</p>
                    </div>
                @endforelse
            </div>
            
            @if($rejectedParts->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $rejectedParts->appends(request()->except('parts_page'))->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        @endif

        @if(!$filterType || $filterType === 'vendor')
        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-bold text-[#0A1A25]">Rejected Vendor Listings</h2>
                @if($rejectedVendorParts->total() > 0)
                    <p class="text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">
                        {{ $rejectedVendorParts->firstItem() ?? 0 }}-{{ $rejectedVendorParts->lastItem() ?? 0 }} of {{ $rejectedVendorParts->total() }} results
                    </p>
                @endif
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 items-stretch">
                @forelse($rejectedVendorParts as $vendor)
                    <div class="bg-white rounded-xl border border-red-200 shadow-sm overflow-hidden hover:shadow-md transition-shadow flex flex-col p-4">
                        <span class="inline-block px-2 py-0.5 text-[10px] font-bold text-[#721c24] bg-red-50 rounded-full mb-3 flex-shrink-0 w-fit">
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
                            @if($vendor->re_rejection_reason)
                                <div class="bg-red-50 border border-red-100 rounded-lg p-2 mt-2 flex-shrink-0">
                                    <p class="text-[9px] uppercase font-bold text-red-800 mb-0.5">Reason:</p>
                                    <p class="text-[10px] text-red-700 line-clamp-3 leading-tight">{{ $vendor->re_rejection_reason }}</p>
                                </div>
                            @endif
                            <p class="text-[10px] text-[#9AA6B6] mt-2">
                                Rejected {{ $vendor->re_rejected_at ? $vendor->re_rejected_at->diffForHumans() : 'Recently' }}
                            </p>
                            <div class="mt-auto pt-2 grid grid-cols-2 gap-1.5">
                                <a href="{{ route('admin.vendor-parts.edit', $vendor) }}" style="background-color: #8B5CF6; color: white;" class="inline-flex items-center justify-center px-2 py-1.5 text-[10px] font-bold rounded-lg text-center">Edit</a>
                                @if($vendor->part)
                                    <a href="{{ $vendor->part->full_url }}" target="_blank" class="inline-flex items-center justify-center px-2 py-1.5 border border-[#E5E9F0] text-[#0A1A25] text-[10px] font-bold rounded-lg hover:bg-gray-50 transition text-center">View</a>
                                @else
                                    <div class="inline-flex items-center justify-center px-2 py-1.5 bg-gray-100 text-gray-400 text-[10px] font-bold rounded-lg cursor-not-allowed text-center">View</div>
                                @endif
                                <form method="POST" action="{{ route('admin.vendor-parts.re-approve', $vendor) }}" onsubmit="return confirm('Re-approve this listing?');" class="col-span-2">
                                    @csrf
                                    <button type="submit" class="w-full px-2 py-1.5 bg-green-600 text-white text-[10px] font-bold rounded-lg hover:bg-green-700 transition text-center">Re-approve</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-gray-50 rounded-xl border border-dashed border-[#E5E9F0]">
                        <p class="text-[#6B7280] text-sm">No rejected vendor listings found.</p>
                    </div>
                @endforelse
            </div>
            @if($rejectedVendorParts->hasPages())
                <div class="mt-8 flex justify-center">
                    {{ $rejectedVendorParts->appends(request()->except('vendors_page'))->links('vendor.pagination.tailwind') }}
                </div>
            @endif
        </div>
        @endif
