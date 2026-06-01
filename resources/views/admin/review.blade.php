<x-app-layout :title="'Review: ' . $part->name">
    <div class="space-y-6">
        <!-- Product Header: Image + Details -->
        <div class="grid gap-6 lg:grid-cols-3">
            <!-- Left: Product Image -->
            <div class="lg:col-span-1 space-y-3">
                <!-- Review New Images -->
                @if($part->partImages->where('status', 'pending')->count() > 0)
                <div class="bg-white rounded-2xl border border-amber-200 shadow-sm overflow-hidden ring-4 ring-amber-50 mb-3">
                    <div class="bg-amber-50 px-4 py-2 border-b border-amber-100 flex items-center justify-between">
                        <h3 class="text-xs font-bold text-amber-800 uppercase tracking-wide">New Images Uploaded</h3>
                        <span class="bg-amber-200 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $part->partImages->where('status', 'pending')->count() }} New</span>
                    </div>
                    <div class="p-4 grid grid-cols-3 gap-3">
                        @foreach($part->partImages->where('status', 'pending') as $img)
                            <div class="relative group aspect-square rounded-lg border border-amber-100 bg-white overflow-hidden shadow-sm">
                                <img src="{{ $img->image_url }}" class="w-full h-full object-contain p-2">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-2">
                                     <a href="{{ $img->image_url }}" target="_blank" class="text-white hover:text-amber-200">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                     </a>
                                </div>
                                <div class="absolute top-1 right-1">
                                    <span class="bg-amber-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">NEW</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Main/Existing Image Display -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                    <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                         <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wide">Primary Image</h3>
                    </div>
                    @php
                        // Use the centralized image resolver helper
                        // This ensures consistent behavior across the application
                        $imagePath = resolve_part_image($part);
                    @endphp
                    <div class="bg-white flex items-center justify-center h-64 p-4">
                        @if($imagePath)
                            <img src="{{ $imagePath }}" alt="{{ $part->name }}" class="max-w-full max-h-full object-contain part-image" onerror="this.parentElement.innerHTML='<div class=&quot;text-[#9AA6B6] text-sm&quot;>No image available</div>'">
                        @else
                            <div class="text-[#9AA6B6] text-sm">No image available</div>
                        @endif
                    </div>

                    <!-- Other Existing Images Gallery -->
                     @php
                        $existingImages = $part->partImages->where('status', '!=', 'pending');
                     @endphp
                     @if($existingImages->count() > 0)
                        <div class="p-3 bg-gray-50 border-t border-gray-100">
                             <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Existing Gallery</p>
                             <div class="grid grid-cols-4 gap-2">
                                 @foreach($existingImages as $img)
                                     <div class="aspect-square rounded border border-gray-200 bg-white overflow-hidden hover:border-blue-400 transition cursor-pointer group relative">
                                         <img src="{{ $img->image_url }}" class="w-full h-full object-contain p-1">
                                         <a href="{{ $img->image_url }}" target="_blank" class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition"></a>
                                     </div>
                                 @endforeach
                             </div>
                        </div>
                     @endif
                </div>

                <!-- Datasheets & Technical Documents (name + link) -->
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3">
                    <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-2">Datasheets & Technical Documents</p>
                    <div class="space-y-2">
                        @foreach($part->partDatasheets as $ds)
                            @if(!empty($ds->url))
                            <a href="{{ $ds->url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-2 bg-gray-50 border border-[#E5E9F0] rounded-lg hover:bg-white transition">
                                <span class="text-xs font-semibold text-[#0A1A25] truncate">{{ $ds->source_name ?: 'Document' }}</span>
                                <svg class="w-3 h-3 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            @endif
                        @endforeach
                        @foreach($part->partFiles->where('type', 'datasheet') as $file)
                            @php
                                $fileUrl = $file->source_url && filter_var(trim($file->source_url), FILTER_VALIDATE_URL) ? trim($file->source_url) : null;
                                if (!$fileUrl && $file->path && $file->path !== 'external' && $file->disk) {
                                    $fileUrl = \Illuminate\Support\Facades\Storage::disk($file->disk)->url($file->path);
                                }
                            @endphp
                            @if($fileUrl)
                            <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-2 bg-gray-50 border border-[#E5E9F0] rounded-lg hover:bg-white transition">
                                <span class="text-xs font-semibold text-[#0A1A25] truncate">{{ $file->original_name ?: 'Document' }}</span>
                                <svg class="w-3 h-3 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                            @endif
                        @endforeach
                        @if($part->partDatasheets->isEmpty() && $part->partFiles->where('type', 'datasheet')->isEmpty())
                            <p class="text-xs text-[#6B7280]">No documents available.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right: Product Details -->
            <div class="lg:col-span-2 space-y-3">
                <div class="mb-4">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <div class="flex items-center gap-3 mb-1">
                                <p class="text-xs uppercase tracking-wide text-[#6B7280]">{{ $part->part_number }}</p>
                                    <span class="text-xs text-[#9AA6B6]">•</span>
                                    <p class="text-xs uppercase tracking-wide text-[#6B7280]">Entry ID: {{ $part->serial_id ?? $part->id }}</p>
                            </div>
                            <h1 class="text-3xl font-bold text-[#0A1A25] mb-3">{{ $part->name }}</h1>
                        </div>
                        @if($part->status === 'published')
                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-green-700 bg-green-100 rounded-full">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                </svg>
                                Approved
                            </span>
                        @elseif($part->status === 'draft' && $part->rejected_at)
                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-red-700 bg-red-100 rounded-full">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                                Rejected
                            </span>
                        @else
                        <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-medium text-orange-700 bg-orange-100 rounded-full">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                            </svg>
                            Pending Approval
                        </span>
                        @endif
                    </div>
                    <div class="flex items-center gap-3 flex-wrap">
                        @if($part->category)
                            <span class="inline-block px-3 py-1 text-xs font-bold text-[#0A1A25] bg-gray-100 rounded-full">
                                {{ $part->category?->display_name }}
                            </span>
                        @endif
                        @if($part->subcategory)
                            <span class="inline-block px-3 py-1 text-xs font-bold text-[#0B2B4A] bg-blue-50 rounded-full">
                                {{ $part->subcategory->name }}
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Information Blocks -->
                <div class="grid gap-3 grid-cols-1 md:grid-cols-2">
                    <!-- Category -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3">
                        <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Category</p>
                        <p class="text-sm font-semibold text-[#0A1A25] break-words">
                            @if($part->category)
                                {{ $part->category?->display_name }}
                            @else
                                N/A
                            @endif
                        </p>
                    </div>

                    <!-- Subcategory -->
                    @if($part->subcategory)
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3">
                        <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Subcategory</p>
                        <p class="text-sm font-semibold text-[#0A1A25] break-words">{{ $part->subcategory->name }}</p>
                        @if($part->subcategory->long_name)
                            <p class="text-xs text-[#6B7280] mt-0.5">{{ $part->subcategory->long_name }}</p>
                        @endif
                    </div>
                    @endif

                    <!-- Manufacturer -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3">
                        <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Manufacturer</p>
                        @if($part->partManufacturers->count() > 0)
                            <div class="space-y-1">
                                @foreach($part->partManufacturers as $pm)
                                    <p class="text-sm font-semibold text-[#0A1A25] break-words">
                                        {{ $pm->manufacturer_name }}
                                        <span class="text-xs text-[#6B7280] font-normal">({{ $pm->manufacturer_part_number }})</span>
                                    </p>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm font-semibold text-[#0A1A25] break-words">{{ $part->manufacturer->name ?? 'N/A' }}</p>
                        @endif
                    </div>

                    <!-- Internal Entry ID -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3">
                        <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1">Internal Entry ID</p>
                        <p class="text-sm font-semibold text-[#0A1A25] break-words">{{ $part->serial_id ?? $part->id }}</p>
                    </div>

                    <!-- Learning Objectives -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3 md:col-span-2">
                        <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Learning Objectives</p>
                        @if($part->tags->count())
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($part->tags as $tag)
                                    <span class="inline-block rounded-full bg-[#EAF3FF] px-2.5 py-0.5 text-xs font-medium text-[#0B2B4A] whitespace-nowrap">{{ $tag->name }}</span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-[#6B7280]">—</p>
                        @endif
                    </div>

                    <!-- Description -->
                    @if($part->description)
                        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3 md:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Description</p>
                            <div class="text-sm text-[#0A1A25] leading-relaxed break-words prose prose-sm max-w-none">
                                {!! $part->description !!}
                            </div>
                        </div>
                    @endif

                    <!-- Application Note -->
                    @if($part->application_note)
                        <div class="bg-white rounded-2xl border border-blue-100 shadow-sm p-3 md:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Application Note</p>
                            <div class="text-sm text-[#0A1A25] leading-relaxed break-words">
                                {{ $part->application_note }}
                            </div>
                        </div>
                    @endif

                    <!-- Application Resources -->
                    <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3 md:col-span-2">
                        <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Application Resources</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                            @forelse($part->partApplicationResources as $res)
                                <a href="{{ $res->url }}" target="_blank" class="flex items-center justify-between p-2 bg-gray-50 border border-[#E5E9F0] rounded-lg hover:bg-white transition">
                                    <span class="text-xs font-semibold text-[#0A1A25] truncate">{{ $res->description }}</span>
                                    <svg class="w-3 h-3 text-[#6B7280]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                            @empty
                                <p class="text-xs text-[#6B7280]">No application resources.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Specification -->
                    @if($part->specification && !empty(trim($part->specification)))
                        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3 md:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Specification</p>
                            @php
                                // Try to parse specification as key-value pairs
                                // First, strip HTML tags for parsing, but keep original for display
                                $plainText = strip_tags($part->specification);
                                $specLines = explode("\n", trim($plainText));
                                $hasStructuredData = false;
                                $specData = [];
                                
                                foreach ($specLines as $line) {
                                    $line = trim($line);
                                    if (empty($line)) continue;
                                    
                                    // Check if line contains colon or dash separator (key: value or key - value)
                                    if (preg_match('/^(.+?)[:\-]\s*(.+)$/', $line, $matches)) {
                                        $hasStructuredData = true;
                                        $specData[] = [
                                            'key' => trim($matches[1]),
                                            'value' => trim($matches[2])
                                        ];
                                    } else {
                                        // If any line doesn't match, treat as plain text
                                        $hasStructuredData = false;
                                        break;
                                    }
                                }
                            @endphp

                            @if($hasStructuredData && count($specData) > 0)
                                <!-- Display as table -->
                                <div class="overflow-x-auto mt-3">
                                    <table class="w-full">
                                        <tbody class="divide-y divide-[#E5E9F0]">
                                            @foreach($specData as $index => $item)
                                                <tr class="transition-colors {{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
                                                    <td class="py-2.5 px-3 text-sm font-bold text-[#0A1A25] align-top w-1/3">
                                                        {!! strip_tags($item['key']) !!}
                                                    </td>
                                                    <td class="py-2.5 px-3 text-sm text-[#6B7280] align-top">
                                                        {!! $item['value'] !!}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <!-- Display as formatted HTML if not structured -->
                                <div class="text-sm text-[#0A1A25] leading-relaxed break-words prose prose-sm max-w-none mt-3">
                                    {!! $part->specification !!}
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Vendor Listings (Show all for admin review) -->
                    @if($part->partVendors->count())
                        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3 md:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Vendor Listings</p>
                            <div class="space-y-2">
                                @foreach($part->partVendors as $vendor)
                                    <div class="flex flex-col p-4 bg-gray-50 rounded-xl border border-[#E5E9F0]">
                                        <div class="flex items-start justify-between gap-4 mb-3">
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center gap-2 flex-wrap mb-1">
                                                    <span class="text-sm font-bold text-[#0A1A25]">{{ $vendor->vendor->name }}</span>
                                                    @if($vendor->status === 'approved')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-green-100 text-green-800">Approved</span>
                                                    @elseif($vendor->status === 'pending')
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-orange-100 text-orange-800">Pending</span>
                                                    @endif
                                                </div>
                                                @if($vendor->vendor_part_number)
                                                    <p class="text-xs text-[#6B7280]">Vendor PN: <span class="font-medium text-[#0A1A25]">{{ $vendor->vendor_part_number }}</span></p>
                                                @endif
                                                @if($vendor->product_url)
                                                    <p class="text-xs text-[#6B7280]">Link: <a href="{{ $vendor->product_url }}" target="_blank" rel="noopener noreferrer" class="font-medium text-[#0B2B4A] hover:underline">{{ $vendor->product_url }}</a></p>
                                                @endif
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm font-bold text-[#0A1A25]">{{ $vendor->currency ?? 'INR' }} {{ number_format($vendor->price, 2) }}</p>
                                                @if($vendor->moq)
                                                    <p class="text-[10px] text-[#6B7280]">MOQ: {{ $vendor->moq }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Detailed information grid --}}
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 bg-white p-3 rounded-lg border border-[#E5E9F0] mb-3">
                                            <div>
                                                <span class="text-[10px] text-[#6B7280] uppercase tracking-wider block font-bold">Stock</span>
                                                <span class="text-xs font-semibold text-[#0A1A25]">{{ $vendor->stock ?? 'N/A' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-[#6B7280] uppercase tracking-wider block font-bold">Condition</span>
                                                <span class="text-xs font-semibold text-[#0A1A25]">{{ ucfirst($vendor->condition) }}</span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-[#6B7280] uppercase tracking-wider block font-bold">Lead Time</span>
                                                <span class="text-xs font-semibold text-[#0A1A25]">{{ $vendor->lead_time ? $vendor->lead_time . ' Days' : 'N/A' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-[10px] text-[#6B7280] uppercase tracking-wider block font-bold">Region</span>
                                                <span class="text-xs font-semibold text-[#0A1A25]">{{ $vendor->region ?? 'N/A' }}</span>
                                            </div>
                                        </div>

                                        @if($vendor->remarks)
                                            <div class="mb-3">
                                                <span class="text-[10px] text-[#6B7280] uppercase tracking-wider block font-bold">Remarks</span>
                                                <p class="text-xs text-[#0A1A25]">{{ $vendor->remarks }}</p>
                                            </div>
                                        @endif

                                        <div class="flex items-center gap-2 border-t border-[#E5E9F0] pt-3">
                                            @if($vendor->status === 'pending')
                                                <form method="POST" action="{{ route('admin.vendor-parts.approve', $vendor) }}" class="inline" onsubmit="return confirm('Approve this vendor listing?');">
                                                    @csrf
                                                    <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-[11px] font-bold uppercase rounded-lg hover:bg-green-700 transition">
                                                        Approve
                                                    </button>
                                                </form>
                                                <button type="button" onclick="showVendorRejectModal({{ $vendor->id }})" class="px-3 py-1.5 bg-red-600 text-white text-[11px] font-bold uppercase rounded-lg hover:bg-red-700 transition">
                                                    Reject
                                                </button>
                                            @elseif($vendor->status === 'approved')
                                                @if($vendor->re_rejected_at)
                                                    <form method="POST" action="{{ route('admin.vendor-parts.re-approve', $vendor) }}" class="inline" onsubmit="return confirm('Re-approve this vendor listing?');">
                                                        @csrf
                                                        <button type="submit" class="px-3 py-1.5 bg-green-600 text-white text-[11px] font-bold uppercase rounded-lg hover:bg-green-700 transition">
                                                            Re-approve
                                                        </button>
                                                    </form>
                                                @endif
                                                <button type="button" onclick="showVendorReRejectModal({{ $vendor->id }})" class="px-3 py-1.5 bg-red-600 text-white text-[11px] font-bold uppercase rounded-lg hover:bg-red-700 transition">
                                                    Re-reject
                                                </button>
                                            @endif
                                            <a href="{{ route('admin.vendor-parts.edit', $vendor) }}" class="px-3 py-1.5 bg-white border border-[#E5E9F0] text-[#0A1A25] text-[11px] font-bold uppercase rounded-lg hover:bg-gray-50 transition ml-auto">
                                                Edit Listing
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Submitted By -->
                    @if($part->creator)
                        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-3 md:col-span-2">
                            <p class="text-xs uppercase tracking-wide text-[#9AA6B6] mb-1.5">Submitted By</p>
                            <p class="text-xs font-semibold text-[#0A1A25]">
                                {{ $part->creator->name }}
                                @if($part->creator->roles->count())
                                    <span class="text-[#6B7280] font-normal">({{ $part->creator->roles->first()->name }})</span>
                                @endif
                            </p>
                            @if($part->submitted_at)
                                <p class="text-xs text-[#6B7280] mt-1">Submitted {{ $part->submitted_at->diffForHumans() }}</p>
                            @endif
                            @if($part->approved_at && $part->approver)
                                <p class="text-xs text-green-600 mt-1">✓ Approved by {{ $part->approver->name }} {{ $part->approved_at->diffForHumans() }}</p>
                            @endif
                            @if($part->rejected_at)
                                <p class="text-xs text-red-600 mt-1">✗ Rejected {{ $part->rejected_at->diffForHumans() }}</p>
                                @if($part->rejection_reason)
                                    <p class="text-xs text-red-500 mt-1 italic">Reason: {{ $part->rejection_reason }}</p>
                                @endif
                            @endif
                            @if($part->re_approved_at && $part->reApprover)
                                <p class="text-xs text-green-600 mt-1">✓ Re-approved by {{ $part->reApprover->name }} {{ $part->re_approved_at->diffForHumans() }}</p>
                            @endif
                            @if($part->re_rejected_at && $part->reRejector)
                                <p class="text-xs text-red-600 mt-1">✗ Re-rejected by {{ $part->reRejector->name }} {{ $part->re_rejected_at->diffForHumans() }}</p>
                                @if($part->re_rejection_reason)
                                    <p class="text-xs text-red-500 mt-1 italic">Reason: {{ $part->re_rejection_reason }}</p>
                                @endif
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-6">
            <h2 class="text-xl font-bold text-[#0A1A25] mb-4">Actions</h2>
            <div class="flex flex-wrap gap-3">
                @if($part->status === 'pending')
                    <form method="POST" action="{{ route('admin.parts.approve', $part) }}" onsubmit="return confirm('Approve this part?');" class="inline">
                        @csrf
                        <button type="submit" class="px-6 py-2.5 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 transition">
                            Approve
                        </button>
                    </form>
                    <button type="button" onclick="showRejectModal()" class="px-6 py-2.5 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                        Reject
                    </button>
                @elseif($part->status === 'published')
                    @if($part->re_rejected_at)
                        <form method="POST" action="{{ route('admin.parts.re-approve', $part) }}" onsubmit="return confirm('Re-approve this part?');" class="inline">
                            @csrf
                            <button type="submit" class="px-6 py-2.5 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 transition">
                                Re-approve
                            </button>
                        </form>
                    @endif
                    <button type="button" onclick="showReRejectModal()" class="px-6 py-2.5 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                        Re-reject
                    </button>
                @elseif($part->status === 'draft' && ($part->rejected_at || $part->re_rejected_at))
                    <form method="POST" action="{{ route('admin.parts.approve', $part) }}" onsubmit="return confirm('Approve this part?');" class="inline">
                        @csrf
                        <button type="submit" class="px-6 py-2.5 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 transition">
                            Approve
                        </button>
                    </form>
                    <button type="button" onclick="showRejectModal()" class="px-6 py-2.5 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                        Reject
                    </button>
                @endif
                
                <!-- Always visible buttons -->
                <a href="{{ route('parts.edit', $part) }}" class="px-6 py-2.5 bg-blue-600 text-white text-sm font-medium rounded-xl inline-block no-underline cursor-pointer">
                    Edit Part
                </a>
                <a href="{{ $part->full_url }}" target="_blank" class="px-6 py-2.5 bg-white border-2 border-gray-300 text-gray-700 text-sm font-medium rounded-xl inline-block no-underline cursor-pointer hover:bg-gray-50 transition" style="display: inline-block !important; visibility: visible !important;">
                    View Part
                </a>
                <a href="{{ route('admin.approved') }}" class="px-6 py-2.5 bg-green-600 text-white text-sm font-medium rounded-xl hover:bg-green-700 transition inline-block no-underline">
                    View Approved
                </a>
                <a href="{{ route('admin.rejected') }}" class="px-6 py-2.5 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition inline-block no-underline">
                    View Rejected
                </a>
            </div>
        </div>

        <!-- Reject Modal -->
        <div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold text-[#0A1A25] mb-4">Reject Part</h3>
                <form method="POST" action="{{ route('admin.parts.reject', $part) }}">
                    @csrf
                    <div class="mb-4">
                        <label for="rejection_reason" class="block text-sm font-medium text-[#0A1A25] mb-2">Rejection Reason</label>
                        <textarea id="rejection_reason" name="rejection_reason" rows="4" class="w-full px-3 py-2 border border-[#E5E9F0] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B2B4A]" required></textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                            Reject
                        </button>
                        <button type="button" onclick="hideRejectModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-400 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Re-reject Modal -->
        <div id="reRejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold text-[#0A1A25] mb-4">Re-reject Part</h3>
                <form method="POST" action="{{ route('admin.parts.re-reject', $part) }}">
                    @csrf
                    <div class="mb-4">
                        <label for="re_rejection_reason" class="block text-sm font-medium text-[#0A1A25] mb-2">Rejection Reason</label>
                        <textarea id="re_rejection_reason" name="re_rejection_reason" rows="4" class="w-full px-3 py-2 border border-[#E5E9F0] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B2B4A]" required></textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                            Re-reject
                        </button>
                        <button type="button" onclick="hideReRejectModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-400 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Vendor Reject Modal -->
        <div id="vendorRejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold text-[#0A1A25] mb-4">Reject Vendor Listing</h3>
                <form id="vendorRejectForm" method="POST" action="">
                    @csrf
                    <div class="mb-4">
                        <label for="vendor_rejection_reason" class="block text-sm font-medium text-[#0A1A25] mb-2">Rejection Reason</label>
                        <textarea id="vendor_rejection_reason" name="rejection_reason" rows="4" class="w-full px-3 py-2 border border-[#E5E9F0] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B2B4A]" required></textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                            Reject
                        </button>
                        <button type="button" onclick="hideVendorRejectModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-400 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Vendor Re-reject Modal -->
        <div id="vendorReRejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
            <div class="bg-white rounded-2xl p-6 max-w-md w-full mx-4">
                <h3 class="text-xl font-bold text-[#0A1A25] mb-4">Re-reject Vendor Listing</h3>
                <form id="vendorReRejectForm" method="POST" action="">
                    @csrf
                    <div class="mb-4">
                        <label for="vendor_re_rejection_reason" class="block text-sm font-medium text-[#0A1A25] mb-2">Rejection Reason</label>
                        <textarea id="vendor_re_rejection_reason" name="re_rejection_reason" rows="4" class="w-full px-3 py-2 border border-[#E5E9F0] rounded-lg focus:outline-none focus:ring-2 focus:ring-[#0B2B4A]" required></textarea>
                    </div>
                    <div class="flex gap-3">
                        <button type="submit" class="flex-1 px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-xl hover:bg-red-700 transition">
                            Re-reject
                        </button>
                        <button type="button" onclick="hideVendorReRejectModal()" class="flex-1 px-4 py-2 bg-gray-300 text-gray-700 text-sm font-medium rounded-xl hover:bg-gray-400 transition">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function showRejectModal() {
                document.getElementById('rejectModal').classList.remove('hidden');
            }
            function hideRejectModal() {
                document.getElementById('rejectModal').classList.add('hidden');
            }
            function showReRejectModal() {
                document.getElementById('reRejectModal').classList.remove('hidden');
            }
            function hideReRejectModal() {
                document.getElementById('reRejectModal').classList.add('hidden');
            }
            function showVendorRejectModal(vendorId) {
                const form = document.getElementById('vendorRejectForm');
                form.action = '{{ route("admin.vendor-parts.reject", ":id") }}'.replace(':id', vendorId);
                document.getElementById('vendorRejectModal').classList.remove('hidden');
            }
            function hideVendorRejectModal() {
                document.getElementById('vendorRejectModal').classList.add('hidden');
            }
            function showVendorReRejectModal(vendorId) {
                const form = document.getElementById('vendorReRejectForm');
                form.action = '{{ route("admin.vendor-parts.re-reject", ":id") }}'.replace(':id', vendorId);
                document.getElementById('vendorReRejectModal').classList.remove('hidden');
            }
            function hideVendorReRejectModal() {
                document.getElementById('vendorReRejectModal').classList.add('hidden');
            }
        </script>
    </div>
</x-app-layout>

