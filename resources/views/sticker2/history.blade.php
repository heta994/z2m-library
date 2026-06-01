<x-app-layout title="Avery Label History">

    <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25]">Avery Label History</h1>
            <p class="text-sm text-[#6B7280] mt-1">Avery label batches only — <a href="{{ route('sticker.history') }}" class="text-[#0B2B4A] underline">standard sticker history</a> is separate</p>
        </div>
        <a href="{{ route('sticker2.home') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl shadow hover:bg-[#0a2340] transition">
            New Avery Labels
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 px-4 py-3 bg-emerald-50 border border-emerald-200 rounded-xl text-sm text-emerald-700">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">{{ session('error') }}</div>
    @endif

    @if($batches->isEmpty())
        <div class="bg-white rounded-2xl border border-[#E5E9F0] py-24 text-center">
            <p class="text-[#6B7280] font-semibold mb-4">No Avery label history yet</p>
            <a href="{{ route('sticker2.home') }}" class="text-sm text-[#0B2B4A] font-bold underline">Choose a template</a>
        </div>
    @else
        <div class="space-y-5">
            @foreach($batches as $batch)
                @php
                    $items = $batchDetails->get($batch->batch_id, collect());
                    $genDate = \Carbon\Carbon::parse($batch->generated_at);
                    $tplName = config('avery_labels.' . $batch->avery_template . '.name', $batch->avery_template ?? 'Avery');
                @endphp
                <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b bg-[#F8FAFC] flex items-center justify-between flex-wrap gap-3">
                        <div>
                            <p class="text-sm font-bold text-[#0A1A25]">
                                {{ $genDate->format('l, d F Y') }}
                                <span class="text-[#9AA6B6] font-normal ml-2">{{ $genDate->format('h:i A') }}</span>
                            </p>
                            <p class="text-xs text-[#9AA6B6] mt-0.5">
                                <span class="font-medium text-indigo-700">{{ $tplName }}</span>
                                · {{ $batch->parts_count }} part(s) · {{ $batch->total_qty }} label(s)
                            </p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('sticker2.regenerate', $batch->batch_id) }}"
                               class="px-4 py-2 bg-[#0B2B4A] text-white text-xs font-bold rounded-lg">Print</a>
                            <a href="{{ route('sticker2.download', $batch->batch_id) }}"
                               class="px-4 py-2 bg-emerald-500 text-white text-xs font-bold rounded-lg">PDF</a>
                            <form method="POST" action="{{ route('sticker2.batch.destroy', $batch->batch_id) }}"
                                  onsubmit="return confirm('Delete this batch?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-4 py-2 border border-red-200 text-red-600 text-xs font-bold rounded-lg">Delete</button>
                            </form>
                        </div>
                    </div>
                    <div class="divide-y divide-[#F8FAFC]">
                        @foreach($items as $sticker)
                            @php $p = $sticker->part; @endphp
                            <div class="flex items-center gap-4 px-6 py-3">
                                <div class="flex-1 min-w-0">
                                    <span class="text-sm font-semibold">{{ $p?->name ?? 'Part deleted' }}</span>
                                    @if($p)
                                        <span class="text-[10px] font-mono bg-[#F4F6FA] px-2 py-0.5 rounded ml-2">{{ $p->part_number }}</span>
                                    @endif
                                </div>
                                <span class="text-xs font-bold text-indigo-600">× {{ $sticker->quantity }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        @if($batches->hasPages())
            <div class="mt-6">{{ $batches->links() }}</div>
        @endif
    @endif

</x-app-layout>
