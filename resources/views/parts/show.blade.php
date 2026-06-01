@php
    $metaDescription = Str::limit(strip_tags($part->description), 155);
    $ogImage = resolve_part_image($part) ?? asset('images/default-share.png');
@endphp

@push('schema')
    @include('components.structured-data', ['schema' => $structuredData->generateProductSchema($part)])
    @include('components.structured-data', [
        'schema' => $structuredData->generateBreadcrumbSchema([
            ['name' => 'Library', 'url' => route('parts.index')],
            ['name' => $part->category ? $part->category->display_name : 'General', 'url' => route('parts.index', ['categories' => [$part->category_id]])],
            ['name' => $part->name, 'url' => $part->full_url],
        ]),
    ])
@endpush

<x-app-layout :title="$part->name" :noMainPadding="true" :metaDescription="$metaDescription" :ogImage="$ogImage">
    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
        <style>
            .swiper-pagination-bullet-active { 
                background: #0B2B4A !important; 
            }
            .thumb-slider .swiper-slide {
                opacity: 0.5;
                transition: opacity 0.2s;
            }
            .thumb-slider .swiper-slide-thumb-active {
                opacity: 1;
                border: 2px solid #0B2B4A;
                border-radius: 8px;
            }
            /* Details page color hierarchy */
            .section-label { color: #1A2CA3; }   /* Labels */
            .detail-value { color: #0F172A; }   /* Values: near-black */
            .detail-muted { color: #64748B; }    /* Muted helper text */
            .detail-heading { color: #0B2B4A; }  /* Headings: brand navy */
            .section-label {
                font-size: 0.875rem;
                font-weight: 800;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                margin-bottom: 0.75rem;
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
            }
            .spec-table-row:nth-child(even) {
                background-color: #F9FAFB;
            }
            /* Technical spec values: full text visible, wrap properly */
            .spec-table {
                table-layout: fixed;
                width: 100%;
            }
            .spec-table .spec-label {
                width: 28%;
                max-width: 12rem;
                vertical-align: top;
            }
            .spec-table .spec-value {
                min-width: 0;
                word-wrap: break-word;
                overflow-wrap: break-word;
                word-break: break-word;
            }
            /* Mobile: stack label above value */
            @media (max-width: 540px) {
                .spec-table,
                .spec-table tbody,
                .spec-table tr,
                .spec-table td {
                    display: block;
                    width: 100% !important;
                    max-width: none !important;
                }
                .spec-table tr {
                    padding: 8px 0;
                    border-bottom: 1px solid #F3F4F6;
                }
                .spec-table tr:last-child {
                    border-bottom: none;
                }
                .spec-table .spec-label {
                    padding-bottom: 2px;
                    padding-top: 0;
                    font-size: 10px;
                    letter-spacing: 0.06em;
                }
                .spec-table .spec-value {
                    padding-top: 0;
                    padding-bottom: 0;
                    font-size: 13px;
                }
                .spec-table-row:nth-child(even) {
                    background-color: transparent !important;
                }
            }
            /* Custom scrollbar for popup */
            .custom-scrollbar::-webkit-scrollbar {
                width: 4px;
            }
            .custom-scrollbar::-webkit-scrollbar-track {
                background: #f1f1f1;
            }
            .custom-scrollbar::-webkit-scrollbar-thumb {
                background: #0B2B4A;
                border-radius: 10px;
            }
        </style>
    @endpush

    <div class="max-w-[1600px] mx-auto px-3 sm:px-6 pt-4 sm:pt-6" x-data="tagQuickLook()">
        
        <!-- Floating Quick Look Popup -->
        <div x-show="open" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-cloak
             @click.away="open = false"
             class="fixed z-[100] w-80 bg-white rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.2)] border border-gray-100 p-5"
             :style="'left: ' + x + 'px; top: ' + y + 'px;'">
            
            <div class="flex items-center justify-between mb-4">
                <div class="flex-1 min-w-0">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-0.5 block">Quick View</span>
                    <h4 class="text-xs font-black text-[#1A2CA3] uppercase tracking-tight truncate" x-text="'Parts with: ' + title"></h4>
                </div>
                <button @click="open = false" class="ml-2 p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div x-show="loading" class="flex justify-center py-10">
                <svg class="animate-spin h-6 w-6 text-[#1A2CA3]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>

            <div x-show="!loading && parts.length === 0" class="text-center py-8">
                <p class="text-xs text-gray-400 italic">No other parts found</p>
            </div>

            <div class="space-y-2.5 max-h-[320px] overflow-y-auto pr-1 custom-scrollbar">
                <template x-for="part in parts" :key="part.id">
                    <a :href="part.url" class="flex items-center gap-3 p-2.5 bg-white hover:bg-blue-50 border border-gray-100 rounded-xl transition-all group">
                        <div class="w-12 h-12 bg-gray-50 rounded-lg border border-gray-100 flex items-center justify-center p-1 group-hover:bg-white transition-colors">
                            <img :src="part.thumb" class="w-full h-full object-contain">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-[10px] font-mono font-bold text-[#1A2CA3] truncate" x-text="part.part_number"></p>
                            <p class="text-[11px] text-gray-600 font-medium truncate" x-text="part.name"></p>
                        </div>
                        <div class="p-1.5 text-gray-300 group-hover:text-[#1A2CA3] transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                </template>
            </div>

            <div class="mt-5 pt-4 border-t border-gray-50 flex justify-center">
                <a :href="fullSearchUrl" class="inline-flex items-center gap-1.5 text-[10px] font-bold text-[#0B2B4A] hover:text-[#1A2CA3] transition-colors uppercase tracking-wider">
                    View All Results
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Main Layout Grid (40% / 60% Split) -->
        <div class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 items-start">
            
            <!-- LEFT COLUMN (40%): Image, Documents, Resources -->
            <div class="md:col-span-2 space-y-6">
                
                <!-- 1. Image Card -->
                <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 flex flex-col items-center">
                    @php
                        $displayImages = collect();
                        foreach($part->partImages as $img) {
                            if($img->image_url) $displayImages->push($img->image_url);
                        }
                        $primary = resolve_part_image($part);
                        if($displayImages->isEmpty() && $primary) {
                            $displayImages->push($primary);
                        }
                        $displayImages = $displayImages->take(5);
                    @endphp

                    <div class="w-full max-w-sm mx-auto flex flex-col">
                        @if($displayImages->count() > 0)
                            <!-- Main image (top) -->
                            <div class="relative aspect-square w-full mb-3 flex items-center justify-center bg-white overflow-hidden rounded-lg">
                                <div class="swiper main-slider w-full h-full">
                                    <div class="swiper-wrapper">
                                        @foreach($displayImages as $url)
                                            <div class="swiper-slide flex items-center justify-center bg-white p-2">
                                                <img src="{{ $url }}" alt="{{ $part->name }}" 
                                                     class="w-full h-full object-contain"
                                                     referrerpolicy="no-referrer"
                                                     onerror="this.src='{{ asset('images/placeholder.png') }}'; this.classList.add('opacity-50')">
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <!-- Thumbnails (below main image) -->
                            <div class="swiper thumb-slider w-full flex-shrink-0" style="height: 72px;">
                                <div class="swiper-wrapper">
                                    @foreach($displayImages as $url)
                                        <div class="swiper-slide flex items-center justify-center bg-white border border-gray-200 rounded-lg overflow-hidden cursor-pointer" style="width: 72px; flex-shrink: 0;">
                                            <img src="{{ $url }}" alt="{{ $part->name }}" 
                                                 class="w-full h-full object-contain"
                                                 referrerpolicy="no-referrer"
                                                 onerror="this.src='{{ asset('images/placeholder.png') }}'; this.classList.add('opacity-30')">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="relative aspect-square flex items-center justify-center bg-white w-full group">
                                <div class="flex flex-col items-center justify-center detail-muted">
                                    <svg class="w-16 h-16 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <span class="text-xs">No Image</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Documents & Resources Grid -->
                <div class="flex flex-col gap-6">
                    
                    <!-- 2. Technical Documents (partDatasheets links + partFiles type=datasheet) -->
                    <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8">
                        <h2 class="section-label flex items-center gap-2">
                            @if(file_exists(public_path('images/icons8-documents.png')))
                                <img src="{{ asset('images/icons8-documents.png') }}" alt="" class="w-5 h-5 object-contain">
                            @else
                                <svg class="w-4 h-4 text-[#1A2CA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            @endif
                            Technical Documents
                        </h2>
                        <div class="space-y-2">
                            @foreach($part->partDatasheets as $ds)
                                @if(!empty($ds->url))
                                <a href="{{ $ds->url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded hover:border-[#0B2B4A] hover:bg-white transition-all group">
                                    <span class="text-xs font-bold detail-value group-hover:text-[#0B2B4A] truncate">{{ $ds->source_name ?: 'Document' }}</span>
                                    <svg class="w-3 h-3 text-gray-500 group-hover:text-[#0B2B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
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
                                <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded hover:border-[#0B2B4A] hover:bg-white transition-all group">
                                    <span class="text-xs font-bold detail-value group-hover:text-[#0B2B4A] truncate">{{ $file->original_name ?: 'Document' }}</span>
                                    <svg class="w-3 h-3 text-gray-500 group-hover:text-[#0B2B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                @endif
                            @endforeach
                            @if($part->partDatasheets->isEmpty() && $part->partFiles->where('type', 'datasheet')->isEmpty())
                                <div class="text-xs text-center detail-muted italic py-2">No documents available</div>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

            <!-- RIGHT COLUMN (60%): Core Info, Desc, Mfr, Marketplace -->
            <div class="md:col-span-3 space-y-6">
                
                <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-6 sm:p-10 space-y-8">

                    <!-- 1. Header Section -->
                    <div class="pb-6">
                        <div class="flex flex-wrap items-center justify-between gap-4 mb-2">
                            <h1 class="font-black tracking-tight leading-none font-mono text-blue-800 text-3xl sm:text-4xl">
                                {{ $part->part_number }}
                            </h1>
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-xs font-bold text-blue-700 bg-blue-50 px-3 py-1.5 rounded-full border border-blue-200 uppercase tracking-wide inline-flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    (Last updated) {{ $part->updated_at->format('M d, Y') }}
                                </span>
                                @if(!auth()->check() || (!auth()->user()->hasRole('vendor') && !auth()->user()->hasRole('reviewer')))
                                <button type="button" onclick="document.getElementById('feedbackModal').classList.remove('hidden')" class="text-xs font-bold text-[#0B2B4A] hover:bg-[#0B2B4A] hover:text-white bg-white border border-[#0B2B4A] px-3 py-1.5 rounded-full transition">
                                    Feedback
                                </button>
                                @endif
                                @if(auth()->check() && auth()->user()->hasAnyRole(['admin', 'reviewer']))
                                    <a href="{{ route('parts.edit', $part) }}" class="text-xs font-bold text-amber-600 hover:text-amber-700 bg-amber-50 px-3 py-1.5 rounded-full border border-amber-100 uppercase tracking-wide">Edit Part</a>
                                @endif
                            </div>
                        </div>
                        <p class="text-xl sm:text-2xl detail-value font-bold mt-2 mb-2 font-sans text-gray-900">{{ $part->name }}</p>
                        @if($part->subtitle)
                            <p class="text-base sm:text-lg text-gray-600 font-medium mb-4">{{ $part->subtitle }}</p>
                        @endif

                        <div class="space-y-3 text-sm">
                            <div class="grid grid-cols-2 gap-4 text-sm mt-4">
                                <div>
                                    <div class="section-label text-sm mb-1" style="margin-bottom: 0.25rem;">Category</div>
                                    <div class="font-medium text-xs detail-value">
                                        @if($part->category)
                                            <a href="{{ route('parts.index', ['categories' => [$part->category_id]]) }}" 
                                               @click.prevent="triggerQuickLook($event, 'category', {{ $part->category_id }}, '{{ $part->category->display_name }}')"
                                               class="hover:text-[#1A2CA3] hover:underline transition-colors">{{ $part->category->display_name }}</a>
                                        @else
                                            Uncategorized
                                        @endif
                                    </div>
                                </div>
                                @if($part->subcategory)
                                    <div>
                                        <div class="section-label text-sm mb-1" style="margin-bottom: 0.25rem;">Subcategory</div>
                                        <div class="font-medium text-xs detail-value">
                                            <span class="font-semibold text-[#0A1A25]">{{ $part->subcategory->name }}</span>@if($part->subcategory->long_name) <span class="text-[#6B7280]">- {{ $part->subcategory->long_name }}</span>@endif
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div>
                                <div class="section-label text-sm mb-1" style="margin-bottom: 0.25rem;">Tags</div>
                                <div class="font-medium text-xs detail-value mt-2 flex flex-wrap items-center gap-x-1 gap-y-1">
                                    @if($part->tags->count() > 0)
                                        @foreach($part->tags as $tag)
                                            <a href="{{ route('parts.index', ['tags' => [$tag->id]]) }}" 
                                               @click.prevent="triggerQuickLook($event, 'tag', {{ $tag->id }}, '{{ $tag->name }}')"
                                               class="inline-block rounded-full bg-[#EAF3FF] px-2.5 py-0.5 text-[#0B2B4A] whitespace-nowrap hover:bg-[#0B2B4A] hover:text-white transition-colors">
                                                {{ $tag->name }}
                                            </a>
                                            @if(!$loop->last)<span class="text-[#9AA6B6] select-none" aria-hidden="true"> • </span>@endif
                                        @endforeach
                                    @else
                                        —
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 2. Description -->
                    <div class="!mt-0 !pt-0">
                        <h2 class="section-label">Description</h2>
                        <div class="text-xs detail-value max-w-none leading-5 text-justify">
                            {!! $part->description ?? '<p class="italic detail-muted">No description available.</p>' !!}
                        </div>
                    </div>

                    <!-- 3. Manufacturer & Marketplace Split -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Manufacturer Info -->
                        <div>
                            <h2 class="section-label">Manufacturer Details</h2>
                            @php
                                $primaryMfr = $part->partManufacturers->where('is_primary', true)->first() ?? $part->partManufacturers->first();
                                $isNA = false;
                                if ($primaryMfr && strtoupper(trim($primaryMfr->manufacturer_name)) === 'N/A') {
                                    $isNA = true;
                                } elseif (!$primaryMfr && (!$part->manufacturer || strtoupper(trim($part->manufacturer->name)) === 'N/A')) {
                                    $isNA = true;
                                }
                            @endphp

                            @if($isNA)
                                <div class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-xs font-bold detail-value">
                                    N/A
                                </div>
                            @else
                                <div class="border border-gray-200 rounded-lg overflow-hidden">
                                    <table class="w-full text-left">
                                        <thead class="bg-gray-50 border-b border-gray-200">
                                            <tr>
                                                <th class="py-2 px-3 text-xs font-bold text-[#1A2CA3] uppercase">Manufacturer</th>
                                                <th class="py-2 px-3 text-xs font-bold text-[#1A2CA3] uppercase text-right">Part Number</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-100">
                                            @if($part->partManufacturers->count() > 0)
                                                @foreach($part->partManufacturers as $pm)
                                                    <tr class="hover:bg-blue-50 transition-colors">
                                                        <td class="py-2 px-3 text-[11px] font-medium detail-value">
                                                            @if(strtoupper(trim($pm->manufacturer_name)) !== 'N/A')
                                                                <a href="{{ route('parts.index', ['manufacturers' => [$pm->manufacturer_name]]) }}" 
                                                                   @click.prevent="triggerQuickLook($event, 'q', '{{ $pm->manufacturer_name }}', '{{ $pm->manufacturer_name }}')"
                                                                   class="hover:text-[#1A2CA3] hover:underline transition-colors">
                                                                    {{ $pm->manufacturer_name }}
                                                                </a>
                                                            @else
                                                                N/A
                                                            @endif
                                                        </td>
                                                        <td class="py-2 px-3 text-[11px] font-mono detail-value text-right">{{ $pm->manufacturer_part_number }}</td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr class="hover:bg-blue-50 transition-colors">
                                                    <td class="py-2 px-3 text-[11px] font-medium detail-value">
                                                        @if($part->manufacturer)
                                                            <a href="{{ route('parts.index', ['manufacturers' => [$part->manufacturer->name]]) }}" 
                                                               @click.prevent="triggerQuickLook($event, 'q', '{{ $part->manufacturer->name }}', '{{ $part->manufacturer->name }}')"
                                                               class="hover:text-[#1A2CA3] hover:underline transition-colors">
                                                                {{ $part->manufacturer->name }}
                                                            </a>
                                                        @else
                                                            Generic
                                                        @endif
                                                    </td>
                                                    <td class="py-2 px-3 text-[11px] font-mono detail-value text-right">{{ $part->part_number }}</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>

                        <!-- Marketplace Availability -->
                        <div>
                            <h2 class="section-label">Vendor Suppliers</h2>
                            <div class="space-y-2">
                                @php $approvedListings = $part->partVendors->where('status', 'approved'); @endphp
                                @forelse($approvedListings as $listing)
                                    @php
                                        $vendorName = $listing->vendor_company_name ?: ($listing->vendor->name ?? 'Vendor');
                                        $vendorUrl = $listing->product_url;
                                    @endphp
                                    @if($vendorUrl)
                                        <a href="{{ $vendorUrl }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded hover:border-[#0B2B4A] hover:bg-white transition-all group">
                                            <span class="text-xs font-bold detail-value group-hover:text-[#0B2B4A] truncate">{{ $vendorName }}</span>
                                            <svg class="w-3 h-3 text-gray-500 group-hover:text-[#0B2B4A] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                        </a>
                                    @else
                                        <div class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded">
                                            <span class="text-xs font-bold detail-value truncate">{{ $vendorName }}</span>
                                            <span class="text-[11px] detail-muted">—</span>
                                        </div>
                                    @endif
                                @empty
                                    <div class="text-xs text-center detail-muted italic py-2">No vendor listings.</div>
                                @endforelse
                            </div>
                        </div>

                    </div>

                </div>

                <!-- 4. Application Resources -->
                <div class="grid grid-cols-1 gap-6">
                    <!-- Application Resources -->
                    <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8">
                        <h2 class="section-label flex items-center gap-2">
                            @if(file_exists(public_path('images/icons8-resources.png')))
                                <img src="{{ asset('images/icons8-resources.png') }}" alt="" class="w-5 h-5 object-contain">
                            @else
                                <svg class="w-4 h-4 text-[#1A2CA3]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                            @endif
                            Application Resources
                        </h2>
                        <div class="space-y-2">
                            @if($part->partApplicationResources->count() > 0)
                                @foreach($part->partApplicationResources as $res)
                                    @if(!empty($res->url))
                                    <a href="{{ $res->url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between p-3 bg-gray-50 border border-gray-200 rounded hover:border-[#0B2B4A] hover:bg-white transition-all group">
                                        <span class="text-xs font-bold detail-value group-hover:text-[#0B2B4A] truncate">{{ $res->description ?: 'Link' }}</span>
                                        <svg class="w-3 h-3 text-gray-500 group-hover:text-[#0B2B4A] flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    </a>
                                    @endif
                                @endforeach
                            @endif
                            @if($part->partApplicationResources->count() === 0 || $part->partApplicationResources->filter(function ($r) { return !empty($r->url); })->isEmpty())
                                <div class="text-xs text-center detail-muted italic py-2">No application resources.</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BOTTOM SECTION: Technical Specifications -->
        @if($part->specification && !empty(trim($part->specification)))
            <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 sm:p-10">
                <h2 class="section-label">Technical Specifications</h2>
                
                @php
                    $specData = [];
                    $lines = preg_split('/[\n;]+/', strip_tags($part->specification));
                    foreach ($lines as $line) {
                        if (preg_match('/^(.+?)[:\-]\s*(.+)$/', trim($line), $m)) {
                            $specData[] = ['key' => trim($m[1]), 'value' => trim($m[2])];
                        }
                    }
                @endphp

                <div class="w-full min-w-0">
                    @if(count($specData) > 0)
                        <table class="spec-table w-full text-left border-collapse">
                            <tbody class="divide-y divide-gray-50">
                                @foreach($specData as $spec)
                                    <tr>
                                        <td class="spec-label py-2 pr-4 text-sm font-bold text-[#1A2CA3] uppercase">
                                            {{ $spec['key'] }}
                                        </td>
                                        <td class="spec-value py-2 text-sm font-medium detail-value">
                                            <a href="{{ route('parts.index', ['q' => strip_tags($spec['value'])]) }}" 
                                               @click.prevent="triggerQuickLook($event, 'q', '{{ strip_tags($spec['value']) }}', '{{ strip_tags($spec['value']) }}')"
                                               class="hover:text-[#1A2CA3] hover:underline transition-colors">
                                                {!! $spec['value'] !!}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <div class="prose prose-sm detail-value">
                            {!! $part->specification !!}
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Contributor Card -->
        <div class="rounded-[1.5rem] border border-gray-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-8 sm:p-10 mb-8">
        @php
            $defaultBadge = 'bg-blue-50 text-blue-700 border-blue-100';
        @endphp

        <div class="flex items-center gap-2 text-xs text-[#1A2CA3] uppercase font-bold tracking-wider mb-6">
            <span>Contributor</span>
        </div>

        @if($partContributors->isNotEmpty())
                    <div class="w-full">
                        <div class="flex items-center justify-center gap-3 mb-6">
                            <div class="h-px bg-gray-100 flex-1"></div>
                            <span class="text-[10px] text-gray-400 uppercase font-black tracking-widest">Global Contributors</span>
                            <div class="h-px bg-gray-100 flex-1"></div>
                        </div>
                        
                        <div class="flex flex-wrap items-center justify-center gap-3">
                            @foreach($partContributors as $contributor)
                                @php 
                                    $rankStyles = [
                                        1 => 'bg-amber-500 text-white border-amber-600',
                                        2 => 'bg-gray-500 text-white border-gray-600',
                                        3 => 'bg-orange-500 text-white border-orange-600',
                                        4 => 'bg-blue-600 text-white border-blue-700',
                                        5 => 'bg-purple-600 text-white border-purple-700',
                                    ];
                                    $isRanked = $contributor->rank && isset($rankStyles[$contributor->rank]);
                                    $badgeStyle = $isRanked ? $rankStyles[$contributor->rank] : $defaultBadge;
                                    $fullName = trim((string) $contributor->display_name);
                                    $firstName = trim((string) (preg_split('/\s+/', $fullName, -1, PREG_SPLIT_NO_EMPTY)[0] ?? ''));
                                    $displayName = Str::limit($firstName !== '' ? $firstName : $fullName, 10, '');
                                    $hasAdminProfile = !empty($contributor->key);
                                @endphp
                                @if($hasAdminProfile)
                                    <a href="{{ route('contributors.show', $contributor->key) }}" class="transition-all hover:scale-105 block w-32 text-center" title="{{ $contributor->display_name }}">
                                @else
                                    <div class="transition-all block w-32 text-center" title="{{ $contributor->display_name }}">
                                @endif
                                    <span class="inline-flex items-center justify-center rounded-lg border px-3 h-10 w-28 sm:w-32 text-sm font-black {{ $badgeStyle }} shadow-sm truncate overflow-hidden whitespace-nowrap text-ellipsis">
                                        {{ $displayName }}
                                    </span>
                                @if($hasAdminProfile)
                                    </a>
                                @else
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        </div>

        @if(session('success'))
            <div class="fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-lg text-sm z-50" id="feedbackSuccessToast">
                {{ session('success') }}
            </div>
            <script>setTimeout(function(){ var t=document.getElementById('feedbackSuccessToast'); if(t) t.remove(); }, 4000);</script>
        @endif

        <div id="feedbackModal" class="{{ $errors->has('email') || $errors->has('name') || $errors->has('message') ? '' : 'hidden' }} fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full max-h-[90vh] overflow-y-auto">
                <div class="p-6 border-b border-gray-200 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-[#0F172A]">Send feedback</h3>
                    <button type="button" onclick="document.getElementById('feedbackModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form action="{{ route('parts.feedback.submit', $part) }}" method="POST" class="p-6">
                    @csrf
                    @guest
                    <div class="mb-4">
                        <label for="feedback_name" class="block text-sm font-medium text-[#334155] mb-1">Name <span class="text-red-500">*</span></label>
                        <input type="text" name="name" id="feedback_name" value="{{ old('name') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]" placeholder="Your name">
                    </div>
                    <div class="mb-4">
                        <label for="feedback_email" class="block text-sm font-medium text-[#334155] mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" id="feedback_email" value="{{ old('email') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]" placeholder="your@email.com">
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">please check the email id and try again</p>
                        @enderror
                    </div>
                    @endguest
                    <div class="mb-4">
                        <label for="feedback_message" class="block text-sm font-medium text-[#334155] mb-1">Message <span class="text-red-500">*</span></label>
                        <textarea name="message" id="feedback_message" rows="4" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]" placeholder="Your feedback about this part...">{{ old('message') }}</textarea>
                    </div>


                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-lg hover:bg-[#0a2340] transition">Submit</button>
                        <button type="button" onclick="document.getElementById('feedbackModal').classList.add('hidden')" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Loading Modal -->
        <div id="loadingModal" class="hidden fixed inset-0 bg-black/50 z-[60] flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6 text-center">
                <svg class="animate-spin h-10 w-10 text-[#0B2B4A] mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <p class="text-lg font-bold text-[#0F172A]">Please wait...</p>
                <p class="text-sm text-[#64748B] mt-1">Your feedback is being sent.</p>
            </div>
        </div>

        <!-- OTP Modal -->
        <div id="otpModal" class="{{ session('show_otp_modal') ? '' : 'hidden' }} fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-[#0F172A]">Verify Email</h3>
                    <button type="button" onclick="document.getElementById('otpModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600 p-1">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <form action="{{ route('parts.feedback.verify', $part) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="otp" class="block text-sm font-medium text-[#334155] mb-1">Enter OTP <span class="text-red-500">*</span></label>
                        <p class="text-xs text-gray-500 mb-2">The code will expire in 5 minutes.</p>
                        <input type="text" name="otp" id="otp" required class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A]" placeholder="Enter 6-digit code">
                        @error('otp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 px-4 py-2.5 bg-[#0B2B4A] text-white text-sm font-medium rounded-lg hover:bg-[#0a2340] transition">Verify</button>
                        <button type="button" onclick="document.getElementById('otpModal').classList.add('hidden')" class="px-4 py-2.5 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            document.getElementById('feedbackModal').addEventListener('click', function(e) {
                if (e.target === this) this.classList.add('hidden');
            });

            document.getElementById('otpModal').addEventListener('click', function(e) {
                if (e.target === this) this.classList.add('hidden');
            });

            document.querySelector('#feedbackModal form').addEventListener('submit', function(e) {
                // Hide feedback modal
                document.getElementById('feedbackModal').classList.add('hidden');
                // Show loading modal
                document.getElementById('loadingModal').classList.remove('hidden');
            });

            document.querySelector('#otpModal form').addEventListener('submit', function(e) {
                // Hide OTP modal
                document.getElementById('otpModal').classList.add('hidden');
                // Show loading modal
                document.getElementById('loadingModal').classList.remove('hidden');
            });
        </script>

    </div>

    @push('scripts')
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
    <script>
        function tagQuickLook() {
            return {
                open: false,
                loading: false,
                parts: [],
                title: '',
                x: 0,
                y: 0,
                fullSearchUrl: '#',

                async triggerQuickLook(event, type, value, label) {
                    this.title = label;
                    this.open = true;
                    this.loading = true;
                    this.parts = [];
                    
                    const rect = event.currentTarget.getBoundingClientRect();
                    const popupWidth = 320; // Matches w-80 (80 * 4 = 320px)
                    const popupHeight = 400; // Estimated max height
                    
                    // Default position: to the right of the element
                    let xPos = rect.right + 15;
                    let yPos = rect.top;

                    // If off-screen right, flip to the left
                    if (xPos + popupWidth > window.innerWidth) {
                        xPos = rect.left - popupWidth - 15;
                    }
                    
                    // If still off-screen (too far left), center it
                    if (xPos < 10) xPos = 10;

                    // If off-screen bottom, adjust upwards
                    if (yPos + popupHeight > window.innerHeight) {
                        yPos = window.innerHeight - popupHeight - 20;
                    }
                    
                    // Ensure it doesn't overlap the sticky header (usually ~60-80px)
                    if (yPos < 80) yPos = 80;

                    this.x = xPos;
                    this.y = yPos;

                    // Build URLs
                    let apiUrl = '{{ route("api.parts.search-by-tag") }}';
                    let searchUrl = '{{ route("parts.index") }}';
                    
                    if (type === 'tag') {
                        apiUrl += '?tag_id=' + value;
                        searchUrl += '?tags[]=' + value;
                    } else if (type === 'category') {
                        apiUrl += '?q=' + encodeURIComponent(label);
                        searchUrl += '?categories[]=' + value;
                    } else {
                        apiUrl += '?q=' + encodeURIComponent(value);
                        searchUrl += '?q=' + encodeURIComponent(value);
                    }
                    this.fullSearchUrl = searchUrl;

                    try {
                        const response = await fetch(apiUrl);
                        this.parts = await response.json();
                    } catch (e) {
                        console.error('Fetch error:', e);
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            var thumbSlider = document.querySelector(".thumb-slider");
            if (thumbSlider && thumbSlider.swiper === undefined) {
                var thumbSwiper = new Swiper(".thumb-slider", {
                    spaceBetween: 8,
                    slidesPerView: "auto",
                    freeMode: true,
                    watchSlidesProgress: true,
                    breakpoints: {
                        320: { slidesPerView: 3 },
                        480: { slidesPerView: 4 },
                        640: { slidesPerView: 5 },
                    },
                });
                var mainSwiper = new Swiper(".main-slider", {
                    spaceBetween: 10,
                    loop: false,
                    thumbs: {
                        swiper: thumbSwiper,
                    },
                });
            } else if (document.querySelector(".main-slider")) {
                var mainSwiper = new Swiper(".main-slider", {
                    spaceBetween: 10,
                    loop: true,
                });
            }
        });
    </script>
    @endpush
</x-app-layout>
