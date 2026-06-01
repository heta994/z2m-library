<div class="group bg-white border border-[#E5E9F0] rounded-xl p-4 hover:border-[#0B2B4A] transition shadow-sm relative">
    <div class="flex gap-4">
        <div class="w-20 h-20 bg-gray-50 rounded-lg border border-[#E5E9F0] flex items-center justify-center flex-shrink-0 group-hover:bg-white transition">
            @php $imagePath = resolve_part_image($part); @endphp
            @if($imagePath)
                <img src="{{ $imagePath }}" class="max-w-full max-h-full object-contain p-1">
            @else
                <div class="text-[10px] text-gray-400 text-center">No image</div>
            @endif
        </div>
        <div class="flex-1 min-w-0">
            <div class="mb-2">
                <p class="text-[10px] font-bold text-[#6B7280] uppercase tracking-tighter truncate">{{ $part->part_number }}</p>
                <h4 class="text-base font-bold text-[#0A1A25] truncate leading-tight mb-1">{{ $part->name }}</h4>
                <div class="flex items-center gap-2">
                    @if($part->status === 'published')
                        <span class="flex items-center gap-1 text-[10px] font-bold text-green-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-600"></span> Published
                        </span>
                    @elseif($part->status === 'pending')
                        <span class="flex items-center gap-1 text-[10px] font-bold text-orange-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-500 animate-pulse"></span> Pending
                        </span>
                    @else
                        <span class="flex items-center gap-1 text-[10px] font-bold text-red-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Rejected
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="flex items-center gap-2">
                <a href="{{ $part->full_url }}" 
                   class="inline-flex items-center justify-center px-3 py-1.5 bg-[#0B2B4A] text-white text-[10px] font-bold rounded-lg hover:bg-[#0a2340] transition">
                    View
                </a>
                @if($part->status !== 'published')
                    <a href="{{ route('parts.edit', $part) }}" 
                       style="background-color: #8B5CF6; color: white;" 
                       class="inline-flex items-center justify-center px-3 py-1.5 text-[10px] font-bold rounded-lg">
                        Edit
                    </a>
                @endif
                @if($part->status === 'published')
                    <a href="{{ route('vendor-parts.create', ['part_id' => $part->id]) }}" 
                       class="inline-flex items-center justify-center px-3 py-1.5 bg-blue-600 text-white text-[10px] font-bold rounded-lg hover:bg-blue-700 transition">
                        + Listing
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
