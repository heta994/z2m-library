<x-app-layout :title="$kit->name">
    <div class="space-y-8">
        <!-- Back -->
        <a href="{{ route('kits.public.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#0B2B4A] hover:text-[#0a2340] font-medium transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Kits
        </a>

        <!-- Kit Header -->
        <div class="bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] p-6 md:p-10">
            <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                <div class="flex-1 min-w-0">
                    <p class="text-xs uppercase tracking-widest text-[#9AA6B6] font-bold mb-2">Component Kit</p>
                    <h1 class="text-3xl sm:text-4xl font-bold text-[#0A1A25] font-sans tracking-tight mb-3">{{ $kit->name }}</h1>
                    @if($kit->description)
                        <p class="text-[#6B7280] leading-relaxed max-w-2xl">{{ $kit->description }}</p>
                    @endif
                    <p class="mt-3 text-xs text-[#9AA6B6]">
                        {{ $kit->parts->count() }} component{{ $kit->parts->count() !== 1 ? 's' : '' }}
                        @if($kit->published_at)
                            &middot; Published {{ $kit->published_at->format('M d, Y') }}
                        @endif
                    </p>
                </div>

                <!-- Thumbnail mosaic (top-right) -->
                @if($kit->parts->count() > 0)
                <div class="flex-shrink-0">
                    <div class="grid grid-cols-3 gap-1 w-[108px]">
                        @foreach($kit->parts->take(9) as $p)
                            @php $pImg = $p->primary_image_url; @endphp
                            <div class="w-8 h-8 rounded bg-gray-50 border border-gray-100 overflow-hidden flex items-center justify-center relative">
                                @if($pImg)
                                    <img src="{{ $pImg }}" alt="" class="w-full h-full object-contain p-0.5" onerror="this.style.display='none'">
                                @else
                                    <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                    </svg>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
                @endif

                @auth @if(auth()->user()->hasRole('admin'))
                    <div class="flex gap-2 flex-shrink-0">
                        <a href="{{ route('admin.kits.review', $kit) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-[#0B2B4A] bg-blue-50 border border-blue-100 rounded-xl hover:bg-blue-100 transition">
                            Admin Review
                        </a>
                        <a href="{{ route('admin.kits.edit', $kit) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-bold text-[#0A1A25] bg-gray-100 rounded-xl hover:bg-gray-200 transition">
                            Edit
                        </a>
                    </div>
                @endif @endauth
            </div>
        </div>

        <!-- Components Section -->
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-[#0A1A25]">Included Components</h2>
                <span class="text-sm text-[#6B7280]">{{ $kit->parts->count() }} part{{ $kit->parts->count() !== 1 ? 's' : '' }}</span>
            </div>

            <!-- Component Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                @foreach($kit->parts as $index => $part)
                    @php
                        $img = $part->primary_image_url;
                        $qty = $part->pivot->quantity ?? 1;
                    @endphp
                    <a href="{{ $part->full_url }}"
                       class="bg-white rounded-[1rem] border border-gray-100 shadow-[0_2px_12px_rgb(0,0,0,0.02)] hover:shadow-[0_8px_24px_rgb(0,0,0,0.06)] hover:-translate-y-0.5 transition-all duration-300 flex items-center p-3 pr-4 gap-4 group relative">

                        <!-- Image Area -->
                        <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gray-50/80 rounded-lg flex items-center justify-center p-2 flex-shrink-0 border border-gray-100/60 overflow-hidden relative">
                            <!-- Index Badge hidden on very small cards, but keep if needed -->
                            @if($img)
                                <img src="{{ $img }}" alt="{{ $part->name }}" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-300" onerror="this.style.display='none'">
                            @else
                                <svg class="w-8 h-8 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01"/>
                                </svg>
                            @endif
                        </div>

                        <!-- Text Details -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-[10px] font-bold text-gray-300 font-mono">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-[10px] font-mono font-bold text-gray-500 bg-gray-100 px-1.5 py-0.5 rounded truncate max-w-full">
                                    {{ $part->part_number }}
                                </span>
                            </div>
                            
                            <h3 class="font-bold text-[13px] sm:text-sm text-[#0A1A25] group-hover:text-blue-600 transition line-clamp-2 leading-snug">
                                {{ $part->name }}
                            </h3>
                            
                                @if($part->subtitle || $part->category)
                                    <p class="text-[11px] text-gray-400 truncate mt-1">
                                        @if($part->subtitle)
                                            {{ $part->subtitle }}
                                            @if($part->category) &bull; @endif
                                        @endif
                                        @if($part->category)
                                            {{ $part->category->name }}
                                        @endif
                                    </p>
                                @endif
                        </div>

                        <!-- Quantity -->
                        <div class="flex-shrink-0 flex items-center justify-center min-w-[28px] h-7 px-2 {{ $qty > 1 ? 'bg-[#0B2B4A]/10 text-[#0B2B4A]' : 'bg-gray-100 text-gray-500' }} text-[11px] font-black rounded-full">
                            ×{{ $qty }}
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Parts summary table (below cards) -->
            <div class="mt-8 bg-white rounded-[1.5rem] border border-gray-100 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
                <div class="px-5 py-3 border-b border-[#E5E9F0]">
                    <h3 class="text-sm font-bold text-[#0A1A25]">Bill of Materials</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50/60 border-b border-[#E5E9F0]">
                                <th class="text-left px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider w-8">#</th>
                                <th class="text-left px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">Component</th>
                                <th class="text-left px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">Part Number</th>
                                <th class="text-center px-5 py-2.5 text-[11px] font-bold text-[#9AA6B6] uppercase tracking-wider">Qty</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F3F4F6]">
                            @foreach($kit->parts as $idx => $part)
                                @php $qty = $part->pivot->quantity ?? 1; @endphp
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-5 py-3 text-xs text-[#C0C8D2] font-bold">{{ $idx + 1 }}</td>
                                    <td class="px-5 py-3">
                                        <a href="{{ $part->full_url }}"
                                           class="font-semibold text-[#0A1A25] hover:text-[#0B2B4A] hover:underline transition">
                                            {{ $part->name }}
                                        </a>
                                        @if($part->subtitle || $part->category)
                                            <span class="ml-2 text-[10px] text-[#9AA6B6]">
                                                @if($part->subtitle)
                                                    {{ $part->subtitle }}
                                                    @if($part->category) &bull; @endif
                                                @endif
                                                @if($part->category)
                                                    {{ $part->category->name }}
                                                @endif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3">
                                        <span class="font-mono text-xs text-[#6B7280] bg-gray-100 px-2 py-0.5 rounded">
                                            {{ $part->part_number }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[32px] h-6 px-2 rounded-full text-xs font-bold
                                                     {{ $qty > 1 ? 'bg-[#0B2B4A] text-white' : 'bg-gray-100 text-[#6B7280]' }}">
                                            {{ $qty }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
