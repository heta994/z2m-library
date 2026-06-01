<x-app-layout title="Avery Label Printing">

    <div class="mb-4 flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-3xl font-bold text-[#0A1A25]">Avery Label Printing</h1>
            <p class="text-sm text-[#6B7280] mt-1">Step 2 — Select parts ({{ $template['name'] }})</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('sticker2.home') }}"
               class="text-xs text-[#6B7280] hover:text-[#0B2B4A] underline">Change template</a>
            <a href="{{ route('sticker2.history') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-[#E5E9F0] text-sm font-bold text-[#0B2B4A] rounded-xl shadow-sm hover:bg-[#F4F6FA] transition">
                History
            </a>
            <button type="submit" id="generateBtn" form="stickerForm" disabled
                    class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#0B2B4A] text-white font-bold rounded-xl shadow hover:bg-[#0a2340] transition disabled:opacity-40 disabled:cursor-not-allowed text-sm">
                Generate Avery Labels
                <span id="btnCount" class="bg-white/20 text-white text-xs px-2 py-0.5 rounded-full" style="display:none">0</span>
            </button>
        </div>
    </div>

    <div class="mb-6 px-4 py-3 bg-indigo-50 border border-indigo-200 rounded-xl flex items-center justify-between flex-wrap gap-2">
        <div class="text-sm text-indigo-900">
            <span class="font-bold">{{ $template['name'] }}</span>
            <span class="text-indigo-700">— {{ $template['description'] }}</span>
        </div>
        <span class="text-xs font-semibold text-indigo-600">{{ $template['labels_per_sheet'] }} labels per sheet</span>
    </div>

    @if(session('error'))
        <div class="mb-4 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">{{ session('error') }}</div>
    @endif

    <form method="GET" action="{{ route('sticker2.index') }}">
        <input type="hidden" name="template" value="{{ $templateId }}">
        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm p-5 mb-8">
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Search by name or part number..."
                           class="w-full pl-4 pr-4 py-2.5 border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] outline-none">
                </div>
                <select name="category" class="px-4 py-2.5 border border-[#E5E9F0] rounded-xl text-sm bg-white min-w-[180px]">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string)$category === (string)$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="px-6 py-2.5 bg-[#0B2B4A] text-white text-sm font-bold rounded-xl">Search</button>
                @if($search || $category)
                    <a href="{{ route('sticker2.index', ['template' => $templateId]) }}"
                       class="px-4 py-2.5 border border-[#E5E9F0] text-sm rounded-xl">Clear</a>
                @endif
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('sticker2.generate') }}" id="stickerForm">
        @csrf
        <input type="hidden" name="template" value="{{ $templateId }}">

        @if($errors->any())
            <div class="mb-5 px-4 py-3 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                <ul class="list-disc list-inside">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="flex items-center justify-between mb-3">
            <h2 class="text-base font-bold text-[#0A1A25]">Parts List</h2>
            <span class="text-xs text-[#9AA6B6]">{{ $parts->total() }} part(s) found · {{ $parts->perPage() }} per page</span>
        </div>

        <div class="mb-4 flex flex-wrap items-center gap-3">
            <label class="text-sm font-semibold text-[#0A1A25]" for="defaultPrintPage">Default print page for new parts:</label>
            <input type="number" id="defaultPrintPage" value="1" min="1" max="99"
                   class="w-20 px-3 py-2 border border-[#E5E9F0] rounded-xl text-sm text-center bg-white">
            <span class="text-xs text-[#6B7280]">Type page number (1, 2, 3…). Same page = shared Avery sheet; new page = new sheet.</span>
        </div>

        <div id="selectionBasket" class="hidden mb-4 bg-white rounded-2xl border border-indigo-200 shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100 flex items-center justify-between gap-3 flex-wrap">
                <div>
                    <p class="text-sm font-bold text-indigo-900">Label print queue</p>
                    <p id="selectionBasketMeta" class="text-xs text-indigo-700 mt-0.5">Selections persist when you change list pages.</p>
                </div>
                <button type="button" id="clearAllBtnTop" class="text-xs font-semibold text-red-600 hover:underline">Clear all</button>
            </div>
            <ul id="selectionBasketList" class="divide-y divide-[#F0F2F7] max-h-48 overflow-y-auto text-sm"></ul>
        </div>

        <div class="bg-white rounded-2xl border border-[#E5E9F0] shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E5E9F0] bg-[#F8FAFC]">
                <label class="flex items-center gap-2 text-sm font-semibold cursor-pointer">
                    <input type="checkbox" id="selectAll" class="w-4 h-4 accent-[#0B2B4A]">
                    Select All on This Page
                </label>
                <span id="selectedCount" class="ml-3 text-xs text-[#6B7280]">0 selected</span>
                <button type="button" id="clearAllBtn" class="ml-2 text-xs text-red-600 hover:underline font-semibold hidden">Clear all</button>
            </div>

            @if($parts->isEmpty())
                <div class="py-20 text-center text-sm text-[#9AA6B6]">No published parts found.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#F0F2F7]">
                        <thead>
                            <tr class="bg-[#F8FAFC] text-[10px] font-bold uppercase text-[#9AA6B6]">
                                <th class="w-10 px-4 py-3"></th>
                                <th class="px-4 py-3 text-left">Part Number</th>
                                <th class="px-4 py-3 text-left">Part Name</th>
                                <th class="hidden md:table-cell px-4 py-3 text-left">Description</th>
                                <th class="px-4 py-3 text-center w-24">Qty</th>
                                <th class="px-4 py-3 text-center w-28">Print page</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0F2F7]">
                            @foreach($parts as $part)
                                <tr class="part-row hover:bg-[#F8FAFC]"
                                    data-part-id="{{ $part->id }}"
                                    data-part-number="{{ $part->part_number }}"
                                    data-part-name="{{ $part->name }}">
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" value="{{ $part->id }}" data-part-id="{{ $part->id }}" class="part-checkbox w-4 h-4">
                                    </td>
                                    <td class="px-4 py-3"><span class="text-xs font-mono bg-[#F4F6FA] px-2 py-1 rounded-lg">{{ $part->part_number }}</span></td>
                                    <td class="px-4 py-3 text-sm font-semibold">{{ $part->name }}</td>
                                    <td class="hidden md:table-cell px-4 py-3">
                                        @php
                                            $stDesc = $part->stickerDescription->description ?? '';
                                            $displayDesc = $stDesc ?: strip_tags($part->description ?? '');
                                        @endphp
                                        <textarea data-part-id="{{ $part->id }}" data-desc="{{ $displayDesc }}"
                                                  rows="2" maxlength="1000" disabled
                                                  class="label-input w-full px-2 py-1.5 border rounded-lg text-xs resize-none bg-[#F8FAFC]">{{ $stDesc }}</textarea>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="number" data-part-id="{{ $part->id }}" value="1" min="1" max="999"
                                               disabled class="qty-input w-20 text-center border rounded-lg text-sm bg-[#F8FAFC]"
                                               title="Labels to print ({{ $template['labels_per_sheet'] }} fit on one sheet)">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="number" data-part-id="{{ $part->id }}" value="1" min="1" max="99"
                                               disabled class="print-page-input w-16 text-center border rounded-lg text-sm bg-[#F8FAFC]"
                                               title="Print page (default 1)">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="mt-4 bg-white rounded-2xl border border-[#E5E9F0] shadow-sm px-5 py-4 mb-4 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-5">
                <div class="flex-1">
                    <label class="block text-sm font-semibold text-[#0A1A25]">Skip first rows (blank labels)</label>
                    <div class="text-xs text-[#6B7280] mt-1">{{ $template['columns'] }} labels per row on {{ $template['name'] }}.</div>
                </div>
                <div class="flex items-center gap-3">
                    <input
                        type="number"
                        name="start_label"
                        min="0"
                        step="1"
                        value="{{ old('start_label', 0) }}"
                        class="w-28 px-3 py-2 border border-[#E5E9F0] rounded-xl text-sm focus:ring-2 focus:ring-[#0B2B4A] outline-none"
                    />
                    <span class="text-xs text-[#9AA6B6]">rows</span>
                </div>
            </div>
        </div>

        <div id="selectionInputs" aria-hidden="true"></div>
    </form>

    @if($parts->hasPages())
        <div class="mt-5">{{ $parts->appends(request()->only(['template', 'q', 'category']))->links() }}</div>
    @endif

    <script>
        (function () {
            const TEMPLATE_ID = @json($templateId);
            const LABELS_PER_SHEET = @json((int) $template['labels_per_sheet']);
            const STORAGE_KEY = 'sticker2_selection_' + TEMPLATE_ID;
            const selectAllChk = document.getElementById('selectAll');
            const defaultPrintPage = document.getElementById('defaultPrintPage');
            const generateBtn = document.getElementById('generateBtn');
            const selectedCount = document.getElementById('selectedCount');
            const btnCount = document.getElementById('btnCount');
            const clearAllBtn = document.getElementById('clearAllBtn');
            const clearAllBtnTop = document.getElementById('clearAllBtnTop');
            const selectionBasket = document.getElementById('selectionBasket');
            const selectionBasketList = document.getElementById('selectionBasketList');
            const selectionBasketMeta = document.getElementById('selectionBasketMeta');
            const stickerForm = document.getElementById('stickerForm');
            const selectionInputs = document.getElementById('selectionInputs');

            function loadSelection() {
                try {
                    return JSON.parse(sessionStorage.getItem(STORAGE_KEY) || '{}');
                } catch (e) {
                    return {};
                }
            }

            function saveSelection(sel) {
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify(sel));
            }

            function parsePrintPage(val) {
                return Math.max(1, Math.min(99, parseInt(val, 10) || 1));
            }

            function getCheckboxes() {
                return Array.from(document.querySelectorAll('.part-checkbox'));
            }

            function rowForCheckbox(chk) {
                return chk.closest('tr');
            }

            function readRowData(chk) {
                const row = rowForCheckbox(chk);
                const qty = row.querySelector('.qty-input');
                const label = row.querySelector('.label-input');
                let labelVal = label ? label.value.trim() : '';
                if (!labelVal && label) {
                    labelVal = (label.getAttribute('data-desc') || '').trim();
                }
                const pageSel = row?.querySelector('.print-page-input');
                return {
                    qty: Math.max(1, Math.min(999, parseInt(qty?.value || '1', 10) || 1)),
                    label: labelVal,
                    partNumber: row?.dataset.partNumber || '',
                    partName: row?.dataset.partName || '',
                    printPage: parsePrintPage(pageSel?.value || defaultPrintPage?.value || 1),
                };
            }

            function mergeRowMeta(sel, id, chk) {
                const row = rowForCheckbox(chk);
                if (!sel[id]) return;
                if (!sel[id].partNumber && row?.dataset.partNumber) {
                    sel[id].partNumber = row.dataset.partNumber;
                }
                if (!sel[id].partName && row?.dataset.partName) {
                    sel[id].partName = row.dataset.partName;
                }
            }

            function estimatedSheets(sel) {
                const byPage = {};
                let maxPage = 1;
                Object.values(sel).forEach(d => {
                    const p = d.printPage || 1;
                    maxPage = Math.max(maxPage, p);
                    byPage[p] = (byPage[p] || 0) + (d.qty || 1);
                });
                let sheets = 0;
                for (let p = 1; p <= maxPage; p++) {
                    if (byPage[p]) {
                        sheets += Math.ceil(byPage[p] / LABELS_PER_SHEET);
                    } else {
                        sheets += 1;
                    }
                }
                return Math.max(1, sheets);
            }

            function renderSelectionBasket() {
                const sel = loadSelection();
                const entries = Object.entries(sel);
                if (!entries.length) {
                    selectionBasket.classList.add('hidden');
                    selectionBasketList.innerHTML = '';
                    return;
                }
                selectionBasket.classList.remove('hidden');
                let totalLabels = 0;
                selectionBasketList.innerHTML = entries.map(([id, data]) => {
                    const qty = data.qty || 1;
                    totalLabels += qty;
                    const page = data.printPage || 1;
                    const title = (data.partNumber || ('Part #' + id)) + (data.partName ? ' — ' + data.partName : '');
                    return '<li class="px-5 py-2.5 flex items-center justify-between gap-3 flex-wrap">' +
                        '<span class="font-mono text-xs text-[#0B2B4A] truncate flex-1 min-w-[140px]" title="' + title.replace(/"/g, '&quot;') + '">' + title + '</span>' +
                        '<span class="text-xs text-[#6B7280] whitespace-nowrap">' + qty + ' label' + (qty === 1 ? '' : 's') + '</span>' +
                        '<label class="flex items-center gap-1 text-xs text-[#6B7280]">' +
                        'Page <input type="number" data-basket-page-id="' + id + '" value="' + page + '" min="1" max="99" class="w-14 text-center border border-[#E5E9F0] rounded-lg px-1 py-1 text-xs">' +
                        '</label>' +
                        '<button type="button" data-remove-id="' + id + '" class="text-xs font-semibold text-red-600 hover:underline shrink-0">Remove</button>' +
                        '</li>';
                }).join('');
                const est = estimatedSheets(sel);
                selectionBasketMeta.textContent = entries.length + ' part(s), ' + totalLabels + ' label(s), ~' + est + ' Avery sheet(s). Assign print pages per part below.';
            }

            function persistCheckbox(chk) {
                const id = chk.dataset.partId;
                const sel = loadSelection();
                if (chk.checked) {
                    const pageInput = rowForCheckbox(chk)?.querySelector('.print-page-input');
                    if (!sel[id] && pageInput) {
                        pageInput.value = parsePrintPage(defaultPrintPage?.value || 1);
                    }
                    sel[id] = readRowData(chk);
                } else {
                    delete sel[id];
                }
                saveSelection(sel);
            }

            function restorePageFromStorage() {
                const sel = loadSelection();
                getCheckboxes().forEach(chk => {
                    const id = chk.dataset.partId;
                    const stored = sel[id];
                    chk.checked = !!stored;
                    const row = rowForCheckbox(chk);
                    const qty = row.querySelector('.qty-input');
                    const label = row.querySelector('.label-input');
                    const pageInput = row.querySelector('.print-page-input');
                    if (stored) {
                        mergeRowMeta(sel, id, chk);
                        if (qty) qty.value = stored.qty;
                        if (label && stored.label) label.value = stored.label;
                        if (pageInput) pageInput.value = stored.printPage || 1;
                    } else if (pageInput) {
                        pageInput.value = defaultPrintPage?.value || 1;
                    }
                });
                saveSelection(sel);
            }

            function removeFromSelection(id) {
                const sel = loadSelection();
                delete sel[id];
                saveSelection(sel);
                const chk = document.querySelector('.part-checkbox[data-part-id="' + id + '"]');
                if (chk) chk.checked = false;
                updateState();
            }

            function totalSelected() {
                return Object.keys(loadSelection()).length;
            }

            function syncHiddenInputs() {
                const sel = loadSelection();
                selectionInputs.innerHTML = '';
                Object.entries(sel).forEach(([id, data]) => {
                    const partInput = document.createElement('input');
                    partInput.type = 'hidden';
                    partInput.name = 'part_ids[]';
                    partInput.value = id;
                    selectionInputs.appendChild(partInput);

                    const qtyInput = document.createElement('input');
                    qtyInput.type = 'hidden';
                    qtyInput.name = 'quantities[' + id + ']';
                    qtyInput.value = data.qty || 1;
                    selectionInputs.appendChild(qtyInput);

                    if (data.label) {
                        const labelInput = document.createElement('input');
                        labelInput.type = 'hidden';
                        labelInput.name = 'labels[' + id + ']';
                        labelInput.value = data.label;
                        selectionInputs.appendChild(labelInput);
                    }

                    const pageInput = document.createElement('input');
                    pageInput.type = 'hidden';
                    pageInput.name = 'print_pages[' + id + ']';
                    pageInput.value = data.printPage || 1;
                    selectionInputs.appendChild(pageInput);
                });
            }

            function updateState() {
                const sel = loadSelection();
                const n = Object.keys(sel).length;
                const onPage = getCheckboxes().filter(c => c.checked).length;
                let totalLabels = 0;
                Object.values(sel).forEach(d => { totalLabels += d.qty || 1; });

                generateBtn.disabled = n === 0;
                selectedCount.textContent = n === 0
                    ? '0 selected'
                    : (n + ' part(s), ' + totalLabels + ' label(s)' + (onPage < n ? ' · spans multiple pages' : ''));
                btnCount.textContent = n;
                btnCount.style.display = n > 0 ? 'inline' : 'none';
                clearAllBtn.classList.toggle('hidden', n === 0);
                renderSelectionBasket();

                getCheckboxes().forEach(chk => {
                    const row = rowForCheckbox(chk);
                    const qty = row.querySelector('.qty-input');
                    const label = row.querySelector('.label-input');
                    const pageInput = row.querySelector('.print-page-input');
                    const checked = chk.checked;
                    qty.disabled = label.disabled = pageInput.disabled = !checked;
                    if (checked) {
                        const stored = sel[chk.dataset.partId];
                        if (pageInput) {
                            pageInput.value = stored?.printPage || parsePrintPage(defaultPrintPage?.value || 1);
                        }
                        if (label && label.value === '') {
                            const desc = label.getAttribute('data-desc');
                            if (desc) label.value = desc;
                        }
                    }
                    row.classList.toggle('bg-blue-50/60', checked);
                });

                const all = getCheckboxes();
                selectAllChk.checked = all.length > 0 && all.every(c => c.checked);
                selectAllChk.indeterminate = all.some(c => c.checked) && !selectAllChk.checked;
            }

            document.addEventListener('change', function (e) {
                if (e.target.classList.contains('part-checkbox')) {
                    persistCheckbox(e.target);
                    updateState();
                }
                if (e.target.classList.contains('print-page-input')) {
                    const row = e.target.closest('tr');
                    const chk = row?.querySelector('.part-checkbox');
                    if (chk?.checked) persistCheckbox(chk);
                    updateState();
                }
            });

            selectAllChk.addEventListener('change', function () {
                getCheckboxes().forEach(c => {
                    c.checked = this.checked;
                    persistCheckbox(c);
                });
                updateState();
            });

            function clearAllSelections() {
                sessionStorage.removeItem(STORAGE_KEY);
                getCheckboxes().forEach(c => { c.checked = false; });
                updateState();
            }

            clearAllBtn.addEventListener('click', clearAllSelections);
            if (clearAllBtnTop) clearAllBtnTop.addEventListener('click', clearAllSelections);

            selectionBasketList.addEventListener('click', function (e) {
                const btn = e.target.closest('[data-remove-id]');
                if (btn) removeFromSelection(btn.getAttribute('data-remove-id'));
            });

            function syncBasketPrintPage(e) {
                const input = e.target.closest('[data-basket-page-id]');
                if (!input) return;
                const id = input.getAttribute('data-basket-page-id');
                const stored = loadSelection();
                if (!stored[id]) return;
                stored[id].printPage = parsePrintPage(input.value);
                saveSelection(stored);
                const chk = document.querySelector('.part-checkbox[data-part-id="' + id + '"]');
                if (chk) {
                    const pageInput = rowForCheckbox(chk)?.querySelector('.print-page-input');
                    if (pageInput) pageInput.value = stored[id].printPage;
                }
                updateState();
            }

            selectionBasketList.addEventListener('change', syncBasketPrintPage);
            selectionBasketList.addEventListener('input', syncBasketPrintPage);

            stickerForm.addEventListener('submit', function (e) {
                getCheckboxes().forEach(chk => {
                    if (chk.checked) persistCheckbox(chk);
                });
                syncHiddenInputs();
                if (totalSelected() === 0) {
                    e.preventDefault();
                    alert('Select at least one part. Your selections are kept when you move between pages.');
                }
            });

            document.addEventListener('input', function (e) {
                if (e.target.id === 'defaultPrintPage') return;
                if (e.target.classList.contains('qty-input') || e.target.classList.contains('label-input') || e.target.classList.contains('print-page-input')) {
                    const row = e.target.closest('tr');
                    const chk = row?.querySelector('.part-checkbox');
                    if (chk?.checked) {
                        persistCheckbox(chk);
                        updateState();
                    }
                }
            });

            window.addEventListener('pageshow', function () {
                restorePageFromStorage();
                updateState();
            });

            restorePageFromStorage();
            updateState();
        })();
    </script>

</x-app-layout>
