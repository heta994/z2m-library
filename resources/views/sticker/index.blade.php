<x-app-layout title="Sticker Generator">

    {{-- Page Header --}}
    <div class="mb-6 flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25]">Sticker Generator</h1>
            <p class="text-sm text-[#6B7280] mt-1">Select parts to generate printable QR stickers</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('sticker.history') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-[#E5E9F0] text-sm font-bold text-[#0B2B4A] rounded-xl shadow-sm hover:bg-[#F4F6FA] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                History
            </a>
            <button type="submit" id="generateBtn" form="stickerForm" disabled
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0B2B4A] text-white font-bold rounded-xl shadow hover:bg-[#0a2340] transition disabled:opacity-40 disabled:cursor-not-allowed text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17H17.01M17 14h.01M14 17h.01M11 17h.01M11 14h.01M8 17h.01M8 14h.01M8 11h.01M11 11h.01M14 11h.01M17 11h.01M6 7h12a2 2 0 012 2v8a2 2 0 01-2 2H6a2 2 0 01-2-2V9a2 2 0 012-2z"/>
                </svg>
                Generate Stickers
                <span id="btnCount" class="bg-white/20 text-white text-xs px-2 py-0.5 rounded-full" style="display:none">0</span>
            </button>
        </div>
    </div>

    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- ── SEARCH FORM (GET) ──────────────────────────────────────── --}}
    <form method="GET" action="/sticker">
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 mb-8">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-[#9AA6B6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ $search }}"
                           placeholder="Search by name or part number..."
                           autocomplete="off"
                           class="w-full pl-10 pr-4 py-2.5 border border-[#E5E9F0] rounded-xl text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none">
                </div>
                <select name="category"
                        class="px-4 py-2.5 border border-[#E5E9F0] rounded-xl text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none bg-white min-w-[180px]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$category === (string)$cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl hover:bg-[#0a2340] transition whitespace-nowrap">
                    Search
                </button>
                @if($search || $category)
                    <a href="/sticker"
                       class="px-4 py-2.5 border border-[#E5E9F0] text-sm text-[#6B7280] font-medium rounded-xl hover:bg-[#F8FAFC] transition whitespace-nowrap flex items-center">
                        Clear
                    </a>
                @endif
            </div>
        </div>
    </form>

    {{-- ── GENERATE FORM (POST) ────────────────────────────────────── --}}
    <form method="POST" action="{{ route('sticker.generate') }}" id="stickerForm">
        @csrf

        @if($errors->any())
            <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        {{-- Section label --}}
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base font-bold text-[#0A1A25]">Parts List</h2>
            <span class="text-xs text-[#9AA6B6]">{{ $parts->total() }} part(s) found</span>
        </div>

        {{-- Parts Table --}}
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">

            {{-- Toolbar --}}
            <div class="px-5 py-4 border-b border-[#E5E9F0] bg-[#F8FAFC] flex items-center justify-between flex-wrap gap-3">
                <div class="flex items-center gap-3">
                    <label class="flex items-center gap-2 text-sm font-semibold text-[#0A1A25] cursor-pointer select-none">
                        <input type="checkbox" id="selectAll"
                               class="w-4 h-4 rounded border-[#D1D9E6] accent-[#0B2B4A]">
                        Select All on This Page
                    </label>
                    <span id="selectedCount"
                          class="text-xs text-[#6B7280] bg-white border border-[#E5E9F0] px-2.5 py-1 rounded-full font-medium">
                        0 selected
                    </span>
                </div>
            </div>

            @if($parts->isEmpty())
                <div class="py-20 text-center">
                    <svg class="w-12 h-12 mx-auto text-[#D1D9E6] mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-[#9AA6B6] text-sm">No published parts found.</p>
                    @if($search || $category)
                        <a href="{{ route('sticker.index') }}"
                           class="mt-2 inline-block text-xs text-[#0B2B4A] underline">Clear filters</a>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#F0F2F7]">
                        <thead>
                            <tr class="bg-[#F8FAFC]">
                                <th class="w-10 px-2 sm:px-4 py-3"></th>
                                <th class="hidden sm:table-cell w-14 px-3 py-3"></th>
                                <th class="px-2 sm:px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#9AA6B6]">Part Number</th>
                                <th class="px-2 sm:px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#9AA6B6]">Part Name</th>
                                <th class="hidden md:table-cell px-4 py-3 text-left text-[10px] font-bold uppercase tracking-wider text-[#9AA6B6]">Description</th>
                                <th class="px-2 sm:px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-[#9AA6B6] w-16 sm:w-24">Qty</th>
                                <th class="hidden sm:table-cell px-4 py-3 text-center text-[10px] font-bold uppercase tracking-wider text-[#9AA6B6] w-20">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0F2F7]">
                            @foreach($parts as $part)
                                <tr class="hover:bg-[#F8FAFC] transition-colors part-row" id="row-{{ $part->id }}">
                                    <td class="px-2 sm:px-4 py-3 text-center">
                                        <input type="checkbox" name="part_ids[]" value="{{ $part->id }}"
                                               class="part-checkbox w-4 h-4 rounded border-[#D1D9E6] accent-[#0B2B4A]">
                                    </td>
                                    <td class="hidden sm:table-cell px-3 py-2">
                                        @php $imgUrl = $part->primary_image_url ?? null; @endphp
                                        @if($imgUrl)
                                            <img src="{{ $imgUrl }}" alt="{{ $part->name }}"
                                                 class="w-10 h-10 object-cover rounded-lg border border-[#E5E9F0] bg-[#F8FAFC]"
                                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                                            <div style="display:none" class="w-10 h-10 rounded-lg border border-[#E5E9F0] bg-[#F8FAFC] flex items-center justify-center">
                                                <svg class="w-5 h-5 text-[#D1D9E6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @else
                                            <div class="w-10 h-10 rounded-lg border border-[#E5E9F0] bg-[#F8FAFC] flex items-center justify-center">
                                                <svg class="w-5 h-5 text-[#D1D9E6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-2 sm:px-4 py-3">
                                        <span class="text-[10px] sm:text-xs font-mono bg-[#F4F6FA] text-[#0B2B4A] px-1.5 sm:px-2 py-1 rounded-lg whitespace-nowrap">
                                            {{ $part->part_number }}
                                        </span>
                                    </td>
                                    <td class="px-2 sm:px-4 py-3">
                                        <span class="text-xs sm:text-sm font-semibold text-[#0A1A25] leading-snug">{{ $part->name }}</span>
                                    </td>
                                    <td class="hidden md:table-cell px-4 py-3">
                                        @php
                                            $stDesc = $part->stickerDescription->description ?? '';
                                            $fallbackDesc = strip_tags($part->description ?? '');
                                            $displayDesc = $stDesc ?: $fallbackDesc;
                                        @endphp
                                        <textarea name="labels[{{ $part->id }}]"
                                                  data-desc="{{ $displayDesc }}"
                                                  placeholder="Enter 2-line description…"
                                                  maxlength="1000"
                                                  rows="2"
                                                  class="label-input w-full px-2.5 py-1.5 border border-[#E5E9F0] rounded-lg text-xs text-[#0A1A25] placeholder-[#B0BAC9] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none bg-[#F8FAFC] resize-none"
                                                  disabled>{{ $stDesc }}</textarea>
                                    </td>
                                    <td class="px-2 sm:px-4 py-3 text-center">
                                        <input type="number" name="quantities[{{ $part->id }}]" value="1"
                                               min="1" max="99"
                                               class="qty-input w-12 sm:w-16 px-1 sm:px-2 py-1.5 border border-[#E5E9F0] rounded-lg text-sm text-[#0A1A25] focus:ring-2 focus:ring-[#0B2B4A] focus:border-[#0B2B4A] outline-none text-center bg-[#F8FAFC]"
                                               disabled>
                                    </td>
                                    <td class="hidden sm:table-cell px-4 py-3 text-center">
                                        <a href="{{ route('parts.show.simple', $part->part_number) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold text-[#0B2B4A] border border-[#D1D9E6] rounded-lg hover:bg-[#0B2B4A] hover:text-white hover:border-[#0B2B4A] transition">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Pagination --}}
        @if($parts->hasPages())
            <div class="mt-5">{{ $parts->links() }}</div>
        @endif

    </form>

    <script>
        const selectAllChk  = document.getElementById('selectAll');
        const generateBtn   = document.getElementById('generateBtn');
        const selectedCount = document.getElementById('selectedCount');
        const btnCount      = document.getElementById('btnCount');

        // ── Checkbox / generate button state ───────────────────────────
        function getCheckboxes() { return Array.from(document.querySelectorAll('.part-checkbox')); }

        function updateState() {
            const all     = getCheckboxes();
            const checked = all.filter(c => c.checked);
            const n       = checked.length;
            generateBtn.disabled      = n === 0;
            selectedCount.textContent = n + ' selected';
            btnCount.textContent      = n;
            btnCount.style.display    = n > 0 ? 'inline' : 'none';
            all.forEach(chk => {
                const row   = chk.closest('tr');
                const qty   = row.querySelector('.qty-input');
                const label = row.querySelector('.label-input');
                qty.disabled   = !chk.checked;
                label.disabled = !chk.checked;
                if (chk.checked && label.value === '') {
                    const desc = label.getAttribute('data-desc');
                    if (desc) label.value = desc;
                }
                qty.classList.toggle('bg-[#F8FAFC]', !chk.checked);
                qty.classList.toggle('bg-white', chk.checked);
                label.classList.toggle('bg-[#F8FAFC]', !chk.checked);
                label.classList.toggle('bg-white', chk.checked);
                row.classList.toggle('bg-blue-50/60', chk.checked);
            });
            const allChecked  = all.length > 0 && all.every(c => c.checked);
            const someChecked = all.some(c => c.checked);
            selectAllChk.checked       = allChecked;
            selectAllChk.indeterminate = someChecked && !allChecked;
        }

        document.addEventListener('change', e => {
            if (e.target.classList.contains('part-checkbox')) updateState();
        });
        selectAllChk.addEventListener('change', function () {
            getCheckboxes().forEach(chk => { chk.checked = this.checked; });
            updateState();
        });
        updateState();
    </script>

</x-app-layout>
