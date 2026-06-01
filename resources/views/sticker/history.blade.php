<x-app-layout title="Sticker History">

    {{-- Header --}}
    <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25]">Sticker History</h1>
            <p class="text-sm text-[#6B7280] mt-1">Standard sticker batches only — <a href="{{ route('sticker2.history') }}" class="text-[#0B2B4A] underline">Avery labels history</a> is separate</p>
        </div>
        <a href="{{ route('sticker.index') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl shadow hover:bg-[#0a2340] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>
            New Stickers
        </a>
    </div>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-700 flex items-center gap-2">
            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if($batches->isEmpty())
        {{-- Empty state --}}
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm py-24 text-center">
            <svg class="w-16 h-16 mx-auto text-[#D1D9E6] mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-[#6B7280] font-semibold text-lg mb-1">No history yet</p>
            <p class="text-[#9AA6B6] text-sm mb-6">Generate your first stickers to see them here.</p>
            <a href="{{ route('sticker.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-[#0B2B4A] text-white font-bold rounded-xl hover:bg-[#0a2340] transition text-sm">
                Go to Sticker Generator
            </a>
        </div>
    @else

        {{-- Batch list --}}
        <div class="space-y-5">
            @foreach($batches as $batch)
                @php
                    $items    = $batchDetails->get($batch->batch_id, collect());
                    $genDate  = \Carbon\Carbon::parse($batch->generated_at);
                @endphp

                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">

                    {{-- Batch header --}}
                    <div class="px-6 py-4 border-b border-[#F0F2F7] flex items-center justify-between flex-wrap gap-3 bg-[#F8FAFC]">
                        <div class="flex items-center gap-4">
                            {{-- Calendar icon + date --}}
                            <div class="flex flex-col items-center justify-center w-12 h-12 rounded-xl bg-[#0B2B4A] text-white flex-shrink-0">
                                <span class="text-[10px] font-bold uppercase tracking-wide leading-none opacity-70">
                                    {{ $genDate->format('M') }}
                                </span>
                                <span class="text-xl font-black leading-tight">{{ $genDate->format('d') }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-bold text-[#0A1A25]">
                                    {{ $genDate->format('l, d F Y') }}
                                    <span class="text-[#9AA6B6] font-normal ml-2">{{ $genDate->format('h:i A') }}</span>
                                </p>
                                <p class="text-xs text-[#9AA6B6] mt-0.5">
                                    By <span class="text-[#6B7280] font-medium">{{ $batch->generatedBy?->name ?? 'Guest' }}</span>
                                    &nbsp;·&nbsp;
                                    <span class="font-medium text-[#6B7280]">{{ $batch->parts_count }}</span> part(s)
                                    &nbsp;·&nbsp;
                                    <span class="font-medium text-[#6B7280]">{{ $batch->total_qty }}</span> total sticker(s)
                                </p>
                            </div>
                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center gap-2">
                            @if($batch->batch_id)
                                {{-- Regenerate / Print --}}
                                <a href="{{ route('sticker.regenerate', $batch->batch_id) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg hover:bg-[#0a2340] transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    Print
                                </a>

                                {{-- Download PDF --}}
                                <a href="{{ route('sticker.download', $batch->batch_id) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-500 text-white text-xs font-bold rounded-lg hover:bg-emerald-600 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                    </svg>
                                    Download PDF
                                </a>

                                {{-- Delete batch --}}
                                <form method="POST"
                                      action="{{ route('sticker.batch.destroy', $batch->batch_id) }}"
                                      onsubmit="return confirm('Delete this entire batch ({{ $batch->parts_count }} record(s))?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-1.5 px-4 py-2 border border-red-200 text-red-600 text-xs font-bold rounded-lg hover:bg-red-600 hover:text-white hover:border-red-600 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    {{-- Parts inside this batch --}}
                    <div class="divide-y divide-[#F8FAFC]">
                        @forelse($items as $sticker)
                            @php $p = $sticker->part; @endphp
                            <div class="flex items-center gap-4 px-6 py-3 hover:bg-[#FAFBFC] transition">

                                {{-- Thumbnail --}}
                                <div class="flex-shrink-0">
                                    @if($p && $p->primary_image_url)
                                        <img src="{{ $p->primary_image_url }}" alt="{{ $p->name }}"
                                             class="w-10 h-10 object-cover rounded-lg border border-[#E5E9F0]"
                                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                        <div style="display:none" class="w-10 h-10 rounded-lg border border-[#E5E9F0] bg-[#F8FAFC] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-[#D1D9E6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @else
                                        <div class="w-10 h-10 rounded-lg border border-[#E5E9F0] bg-[#F8FAFC] flex items-center justify-center">
                                            <svg class="w-5 h-5 text-[#D1D9E6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                        </div>
                                    @endif
                                </div>

                                {{-- Part info --}}
                                <div class="flex-1 min-w-0">
                                    @if($p)
                                        <a href="{{ route('parts.show.simple', $p->part_number) }}" target="_blank"
                                           class="text-sm font-semibold text-[#0A1A25] hover:text-[#0B2B4A] hover:underline truncate block">
                                            {{ $p->name }}
                                        </a>
                                        <div class="flex items-center gap-2 mt-0.5 flex-wrap">
                                            <span class="text-[10px] font-mono bg-[#F4F6FA] text-[#0B2B4A] px-2 py-0.5 rounded">
                                                {{ $p->part_number }}
                                            </span>
                                            <span class="text-[10px] text-[#9AA6B6]">{{ $p->category?->name ?? '—' }}</span>
                                        </div>
                                    @else
                                        <span class="text-sm text-[#9AA6B6] italic">Part deleted</span>
                                    @endif
                                </div>

                                {{-- Qty badge --}}
                                <div class="flex-shrink-0">
                                    <span class="inline-block bg-[#EEF2FF] text-[#4338CA] text-xs font-bold px-3 py-1 rounded-full">
                                        × {{ $sticker->quantity }}
                                    </span>
                                </div>

                            </div>
                        @empty
                            <p class="px-6 py-4 text-sm text-[#9AA6B6]">No parts in this batch.</p>
                        @endforelse
                    </div>

                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        @if($batches->hasPages())
            <div class="mt-6">{{ $batches->links() }}</div>
        @endif

    @endif

</x-app-layout>
