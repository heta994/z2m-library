<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $template['name'] }} Preview • {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/sticker2/print.css') }}?v=12">
    @php
        $typo = \App\Support\Sticker2\AveryTemplateManager::typographyPt($template);
        $layoutKey = ($template['layout'] ?? '') === 'compact' ? 'compact' : 'standard';
    @endphp
    <style>
        body { font-family: 'Inter', Arial, sans-serif; background: #f1f5f9; margin: 0; }
        .avery-sheet {
            --col-qr: {{ \App\Support\Sticker2\AveryTemplateManager::labelColumnWidthIn($template, 'qr') }};
            --col-logo: {{ \App\Support\Sticker2\AveryTemplateManager::labelColumnWidthIn($template, 'logo') }};
            --qr-size: {{ \App\Support\Sticker2\AveryTemplateManager::qrDisplayInches($template) }};
            --logo-height: {{ \App\Support\Sticker2\AveryTemplateManager::logoDisplayInches($template) }};
            --fs-part: {{ $typo['part_number_pt'] }}pt;
            --fs-title: {{ $typo['title_pt'] }}pt;
            --fs-subtitle: {{ $typo['subtitle_pt'] }}pt;
            --fs-category: {{ $typo['category_pt'] }}pt;
        }
        .toolbar {
            position: sticky; top: 0; z-index: 50;
            background: #0B2B4A; padding: 10px 16px;
            display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .toolbar-title { font-size: 14px; font-weight: 700; color: #fff; }
        .toolbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 7px 14px; border-radius: 10px;
            font-size: 12px; font-weight: 700;
            cursor: pointer; border: none; text-decoration: none;
            white-space: nowrap;
        }
        .btn-back { background: rgba(255,255,255,.12); color: #fff; }
        .btn-back:hover { background: rgba(255,255,255,.22); }
        .btn-print { background: #fff; color: #0B2B4A; }
        .btn-download { background: #10B981; color: #fff; }
        .toolbar-info { margin-left: auto; font-size: 11px; color: rgba(255,255,255,.55); }
        .preview-heading {
            text-align: center; font-size: 13px; font-weight: 600;
            color: #6b7280; padding: 12px 16px 0;
        }
        .template-badge {
            display: inline-block; background: #e0e7ff; color: #3730a3;
            font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 6px;
            margin-left: 6px;
        }
        .layout-panel {
            max-width: 920px; margin: 16px auto; padding: 16px 20px;
            background: #fff; border-radius: 12px; border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }
        .layout-panel h2 { font-size: 15px; font-weight: 700; color: #0f172a; margin: 0 0 4px; }
        .layout-panel p { font-size: 12px; color: #64748b; margin: 0 0 12px; }
        .layout-table { width: 100%; border-collapse: collapse; font-size: 12px; }
        .layout-table th { text-align: left; padding: 8px; background: #f8fafc; color: #64748b; font-size: 10px; text-transform: uppercase; }
        .layout-table td { padding: 8px; border-top: 1px solid #f1f5f9; vertical-align: middle; }
        .layout-actions { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; margin-top: 12px; }
        .layout-btn {
            padding: 8px 14px; border-radius: 8px; font-size: 12px; font-weight: 700;
            cursor: pointer; border: none;
        }
        .layout-btn-primary { background: #0B2B4A; color: #fff; }
        .layout-btn-secondary { background: #f1f5f9; color: #0B2B4A; border: 1px solid #e2e8f0; }
    </style>
</head>
<body class="avery-preview">

    <div class="toolbar">
        <span class="toolbar-title">
            Avery Labels
            <span class="template-badge">{{ $template['name'] }}</span>
        </span>
        <div class="toolbar-actions">
            <a href="{{ route('sticker2.index', ['template' => $templateId]) }}" class="btn btn-back">← Back</a>
            <a href="{{ route('sticker2.history') }}" class="btn btn-back">Avery History</a>
            <button type="button" onclick="window.print()" class="btn btn-print">Print</button>
            @if($batchId)
                <a href="{{ route('sticker2.download', ['batchId' => $batchId, 'start' => $skipRows ?? 0]) }}" class="btn btn-download">PDF</a>
                @php $skipRowsValue = (int) ($skipRows ?? 0); @endphp
                <div style="display:flex;align-items:center;gap:10px;padding-left:8px;">
                    <label style="display:flex;align-items:center;gap:8px;color:#fff;font-size:12px;font-weight:700;user-select:none;">
                        <input
                            id="skipRowsToggle"
                            type="checkbox"
                            {{ $skipRowsValue > 0 ? 'checked' : '' }}
                            style="width:16px;height:16px;accent-color:#10B981;"
                        />
                        Skip Rows
                    </label>

                    <div id="skipRowsControls" style="display:{{ $skipRowsValue > 0 ? 'flex' : 'none' }};align-items:center;gap:10px;">
                        <span style="color:rgba(255,255,255,.85);font-size:12px;font-weight:600;">Number of Rows to Skip</span>
                        <input
                            id="startLabelInputPreview"
                            type="number"
                            min="0"
                            step="1"
                            value="{{ $skipRowsValue }}"
                            style="width:90px;padding:8px 12px;border:1px solid #E5E9F0;border-radius:10px;font-size:12px;background:#fff;font-weight:800;"
                        />
                        <button
                            type="button"
                            class="btn btn-back"
                            onclick="(function(){ const v=document.getElementById('startLabelInputPreview').value || 0; window.location.href='{{ url('/sticker2/preview') }}?batch={{ $batchId }}&start='+encodeURIComponent(v); })();"
                        >
                            Apply
                        </button>
                    </div>
                </div>
            @endif
        </div>
        <span class="toolbar-info">
            {{ $stickers->sum('quantity') }} label(s) · {{ count($sheets) }} sheet(s)
            @if(isset($startLabel) && (int)$startLabel > 1)
                · Start at #{{ (int)$startLabel }} (skip {{ (int)($skipRows ?? 0) }} rows)
            @endif
            @if(isset($generatedAt))
                · {{ \Carbon\Carbon::parse($generatedAt)->format('d M Y, h:i A') }}
            @endif
        </span>
    </div>

    <p class="preview-heading screen-only">
        Preview — {{ $template['name'] }} ({{ $template['labels_per_sheet'] }} labels per sheet)
    </p>

    @if($batchId)
        <div class="layout-panel screen-only" id="layoutPanel">
            <h2>Assign print pages</h2>
            <p>Enter page number per part (default 1). Same page = shared Avery sheet; a higher page starts a new sheet.</p>
            <form method="POST" action="{{ route('sticker2.batch.layout', $batchId) }}" id="layoutForm">
                @csrf
                <input type="hidden" name="start" value="{{ $skipRowsValue }}">
                <table class="layout-table">
                    <thead>
                        <tr>
                            <th>Part</th>
                            <th>Labels</th>
                            <th>Print page</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stickers as $sticker)
                            <tr>
                                <td>
                                    <span style="font-family:monospace;font-weight:700;">{{ $sticker->part->part_number }}</span>
                                    <span style="color:#64748b;"> — {{ Str::limit($sticker->part->name, 40) }}</span>
                                </td>
                                <td>{{ $sticker->quantity }}</td>
                                <td>
                                    <input type="number"
                                           name="print_pages[{{ $sticker->id }}]"
                                           value="{{ max(1, (int) ($sticker->print_page ?? 1)) }}"
                                           min="1" max="99"
                                           class="layout-page-input w-16 text-center border border-[#e2e8f0] rounded-lg px-2 py-1 text-sm">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="layout-actions">
                    <button type="submit" class="layout-btn layout-btn-primary">Apply &amp; refresh preview</button>
                </div>
            </form>
        </div>
    @endif

    <div class="avery-pages">
        @foreach($sheets as $sheetIndex => $sheet)
            <div class="avery-sheet" data-template="{{ $templateId }}" data-layout="{{ $layoutKey }}">
                <span class="screen-only sheet-badge" style="position:absolute;top:8px;right:12px;z-index:2;font-size:11px;font-weight:700;color:#64748b;background:#f1f5f9;padding:2px 8px;border-radius:6px;">
                    Sheet {{ $sheetIndex + 1 }} / {{ count($sheets) }}
                </span>
                @include('sticker2.templates.' . $templateId, [
                    'slots'    => $sheet['slots'],
                    'template' => $template,
                    'logoUrl'  => $logoUrl ?? null,
                ])
            </div>
        @endforeach
    </div>

    <script>
        (function () {
            try {
                sessionStorage.removeItem('sticker2_selection_' + @json($templateId));
            } catch (e) {}
        })();
    </script>

    <script>
        (function () {
            const toggle = document.getElementById('skipRowsToggle');
            const controls = document.getElementById('skipRowsControls');
            const input = document.getElementById('startLabelInputPreview');
            if (!toggle || !controls || !input) return;

            function sync() {
                const on = !!toggle.checked;
                controls.style.display = on ? 'flex' : 'none';
                if (!on) input.value = 0;
            }

            toggle.addEventListener('change', sync);
            sync();
        })();
    </script>

    {{-- Auto-fit the product name so short names grow to fill the empty vertical
         space (no gaps), while long names that already wrap stay at base size. --}}
    <script>
        (function () {
            // Hard ceiling on how much the name may grow vs its base size.
            const MAX_SCALE = 2.6;
            // Allow the name to grow well past the part number so short names fill
            // the empty vertical space (wrapping to two lines when needed).
            const PART_RATIO = 1.8;
            // Only a thin reserve so the name fills the column and the gap to the
            // category closes; the category keeps its own line height.
            const RESERVE_RATIO = 0.06;
            const SAFETY_PX = 1.0;

            // Usable content height of the flex column (excludes its own padding).
            function contentHeight(info) {
                const cs = getComputedStyle(info);
                return info.clientHeight
                    - parseFloat(cs.paddingTop || 0)
                    - parseFloat(cs.paddingBottom || 0);
            }

            // Sum of the rendered heights (incl. vertical margins) of all rows.
            function childrenHeight(info) {
                let total = 0;
                for (const el of info.children) {
                    const cs = getComputedStyle(el);
                    total += el.offsetHeight
                        + parseFloat(cs.marginTop || 0)
                        + parseFloat(cs.marginBottom || 0);
                }
                return total;
            }

            function fitName(info) {
                const name = info.querySelector('.sticker-name');
                if (!name || !name.textContent.trim()) return;

                const base = parseFloat(getComputedStyle(name).fontSize);
                if (!base) return;

                // Keep the name a touch smaller than (or close to) the part number.
                const part = info.querySelector('.sticker-partnum');
                const partSize = part ? parseFloat(getComputedStyle(part).fontSize) : base * 1.3;

                // Leave reserved breathing room so the category line stays legible.
                const target = contentHeight(info) * (1 - RESERVE_RATIO);

                // Only grow; never shrink below the template/bucket choice.
                let lo = base;
                let hi = Math.max(base, Math.min(base * MAX_SCALE, partSize * PART_RATIO));

                // Largest font size where the stacked rows still fit the reserved box.
                for (let i = 0; i < 20; i++) {
                    const mid = (lo + hi) / 2;
                    name.style.fontSize = mid + 'px';
                    if (childrenHeight(info) <= target - SAFETY_PX) {
                        lo = mid;
                    } else {
                        hi = mid;
                    }
                }
                name.style.fontSize = lo + 'px';
            }

            function fitAll() {
                document.querySelectorAll('.sticker-info').forEach(fitName);
            }

            function run() {
                fitAll();
                // Re-fit once web fonts settle (glyph metrics can shift slightly).
                if (document.fonts && document.fonts.ready) {
                    document.fonts.ready.then(fitAll);
                }
            }

            if (document.readyState === 'complete') {
                run();
            } else {
                window.addEventListener('load', run);
            }

            // Keep labels filled when the responsive sheet scale changes.
            let resizeTimer = null;
            window.addEventListener('resize', function () {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(fitAll, 150);
            });

            window.addEventListener('beforeprint', fitAll);
        })();
    </script>

</body>
</html>
