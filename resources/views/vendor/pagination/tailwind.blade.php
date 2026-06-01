@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-center space-x-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="rounded-full border border-[#E5E9F0] px-3 py-2 text-sm text-[#6B7280]">Prev</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="rounded-full border border-[#E5E9F0] px-3 py-2 text-sm text-[#0A1A25] hover:bg-gray-50 transition">Prev</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="rounded-full px-3 py-2 text-sm text-[#6B7280]">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="rounded-full bg-[#0B2B4A] px-3 py-2 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="rounded-full border border-[#E5E9F0] px-3 py-2 text-sm text-[#0A1A25] hover:bg-gray-50 transition">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="rounded-full border border-[#E5E9F0] px-3 py-2 text-sm text-[#0A1A25] hover:bg-gray-50 transition">Next</a>
        @else
            <span class="rounded-full border border-[#E5E9F0] px-3 py-2 text-sm text-[#6B7280]">Next</span>
        @endif
    </nav>
@endif

