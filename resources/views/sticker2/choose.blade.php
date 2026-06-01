<x-app-layout title="Avery Label Printing">

    <div class="mb-6">
        <h1 class="text-3xl font-bold text-[#0A1A25]">Avery Label Printing</h1>
        <p class="text-sm text-[#6B7280] mt-1">Step 1 — Choose a label sheet template, then generate QR stickers</p>
    </div>

    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <a href="{{ route('sticker2.history') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-[#E5E9F0] text-sm font-bold text-[#0B2B4A] rounded-xl shadow-sm hover:bg-[#F4F6FA] transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            History
        </a>
        <a href="{{ route('sticker.index') }}"
           class="text-xs text-[#6B7280] hover:text-[#0B2B4A] underline">
            Standard sticker generator →
        </a>
    </div>

    <div class="grid sm:grid-cols-2 gap-6 max-w-3xl">
        @foreach($templates as $id => $tpl)
            <a href="{{ route('sticker2.index', ['template' => $id]) }}"
               class="group block bg-white rounded-2xl border-2 border-[#E5E9F0] hover:border-[#0B2B4A] shadow-sm hover:shadow-md transition p-8 text-center">
                <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-[#0B2B4A]/10 flex items-center justify-center group-hover:bg-[#0B2B4A]/15 transition">
                    <svg class="w-8 h-8 text-[#0B2B4A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-[#0A1A25] mb-1">{{ $tpl['name'] }}</h2>
                <p class="text-sm text-[#6B7280]">{{ $tpl['description'] }}</p>
                <p class="mt-3 text-xs font-semibold text-[#0B2B4A] uppercase tracking-wide">
                    {{ $tpl['columns'] }}×{{ $tpl['rows'] }} · {{ $tpl['labels_per_sheet'] }} labels/sheet
                </p>
            </a>
        @endforeach
    </div>

</x-app-layout>
