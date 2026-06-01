@php
    $staffCard = $staffCard ?? false;
    $imagePath = resolve_part_image($part);
    $hasSubtitle = filled(trim((string) ($part->subtitle ?? '')));
    $hasCategory = (bool) $part->category;
    $hasPartNumber = filled(trim((string) ($part->part_number ?? '')));
    $hasName = filled(trim((string) ($part->name ?? '')));
    $editRoute = ($staffCard && auth()->check()) ? route('parts.edit', $part) : null;
@endphp

<a href="{{ $part->full_url }}"
   class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_4px_20px_rgb(0,0,0,0.03)] overflow-hidden hover:shadow-[0_8px_30px_rgb(0,0,0,0.08)] hover:-translate-y-1 transition-all duration-300 flex flex-col group relative focus:outline-none focus:ring-2 focus:ring-[#0B2B4A] focus:ring-offset-2"
   aria-label="View {{ $part->part_number }} details">

    <div class="p-6 flex flex-col h-full">
        @if(!$staffCard)
            @if($hasCategory)
                <span class="inline-block px-3 py-1.5 text-[11px] font-bold text-blue-700 bg-blue-50/80 border border-blue-100/50 rounded-full mb-4 flex-shrink-0 w-fit backdrop-blur-sm">
                    {{ $part->category->display_name }}
                </span>
            @else
                <div class="mb-4 flex-shrink-0"></div>
            @endif
        @endif

        <div class="w-full h-[180px] bg-gradient-to-b from-gray-50/50 to-white border border-gray-50 rounded-2xl mb-5 flex items-center justify-center overflow-hidden flex-shrink-0 group-hover:scale-[1.02] transition-transform duration-500 relative">
            @if($imagePath)
                <img src="{{ $imagePath }}"
                     alt="{{ $hasName ? $part->name : 'Part image' }}"
                     class="w-full h-full object-contain p-4 part-image drop-shadow-sm transition-transform duration-500"
                     onerror="this.parentElement.innerHTML='<div class=\'flex flex-col items-center text-gray-300\'><svg class=\'w-10 h-10 mb-2\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1.5\' d=\'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01\'></path></svg><span class=\'text-sm font-medium\'>No Photo</span></div>'">
            @else
                <div class="flex flex-col items-center text-gray-300">
                    <svg class="w-10 h-10 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"></path></svg>
                    <span class="text-sm font-medium">{{ $staffCard ? 'No image yet' : 'No Photo' }}</span>
                </div>
            @endif
        </div>

        <div class="flex-grow flex flex-col min-h-0">
            @if($staffCard)
                {{-- Staff card: only show detail rows that have data (except image block above) --}}
                <dl class="space-y-2.5 flex-shrink-0">
                    @if($hasPartNumber)
                        <div>
                            <dt class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-[0.05em]">Part Number</dt>
                            <dd class="text-2xl font-mono font-extrabold text-[#0A1A25] mt-0.5 leading-tight">{{ $part->part_number }}</dd>
                        </div>
                    @endif
                    @if($hasName)
                        <div>
                            <dt class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-[0.05em]">Part Name</dt>
                            <dd class="text-base font-bold text-gray-900 mt-0.5 product-title-clamp leading-snug group-hover:text-blue-700 transition-colors">{{ $part->name }}</dd>
                        </div>
                    @endif
                    @if($hasSubtitle)
                        <div>
                            <dt class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-[0.05em]">Subtitle</dt>
                            <dd class="text-sm font-semibold text-gray-700 mt-0.5 line-clamp-2">{{ $part->subtitle }}</dd>
                        </div>
                    @endif
                    @if($hasCategory)
                        <div>
                            <dt class="text-[10px] font-bold text-[#9AA6B6] uppercase tracking-[0.05em]">Category</dt>
                            <dd class="text-sm font-medium text-[#0A1A25] mt-0.5">{{ $part->category->display_name }}</dd>
                        </div>
                    @endif
                </dl>

                <div class="mt-auto pt-4 flex-shrink-0 flex items-center justify-between gap-2 border-t border-gray-100">
                    <span class="text-[11px] text-gray-400 font-medium">View full details</span>
                    @if($editRoute)
                        <span onclick="event.preventDefault(); event.stopPropagation(); window.location.href='{{ $editRoute }}';"
                              class="inline-flex items-center gap-1 px-3 py-1.5 text-[11px] font-bold text-[#0B2B4A] bg-blue-50 border border-blue-100 rounded-lg hover:bg-blue-100 transition cursor-pointer">
                            Edit part
                        </span>
                    @endif
                </div>
            @else
                {{-- Public catalog card (unchanged layout) --}}
                <div class="flex-shrink-0">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-2xl leading-tight tracking-tight font-extrabold font-mono text-[#0A1A25]">{{ $part->part_number }}</p>
                        <button type="button" class="text-gray-400 hover:text-blue-600 transition-colors opacity-0 group-hover:opacity-100 cursor-pointer" title="Copy Part Number" onclick="event.preventDefault(); event.stopPropagation(); navigator.clipboard.writeText('{{ $part->part_number }}'); alert('Copied {{ $part->part_number }}!');">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                        </button>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-0 product-title-clamp leading-snug group-hover:text-blue-700 transition-colors">{{ $part->name }}</h3>

                    <div class="mt-3">
                        @if($hasSubtitle)
                            <p class="text-sm mb-0 flex gap-2">
                                <span class="text-gray-400 font-medium text-xs">Subtitle:</span>
                                <span class="text-gray-700 font-semibold text-xs">{{ $part->subtitle }}</span>
                            </p>
                        @endif
                        @if($hasCategory)
                            <p class="text-sm mb-0 {{ $hasSubtitle ? 'mt-1' : '' }} flex gap-2">
                                <span class="text-gray-400 font-medium text-xs">Category:</span>
                                <span class="text-gray-700 font-semibold text-xs">{{ $part->category->display_name }}</span>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="mt-auto pt-2 flex-shrink-0 product-card-button-area">
                    <div class="flex items-center justify-between text-[11px] text-gray-400 font-medium">
                        <span class="flex items-center gap-1"><svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>(Last updated) {{ $part->updated_at->format('M d, Y') }}</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</a>
