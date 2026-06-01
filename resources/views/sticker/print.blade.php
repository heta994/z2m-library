<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stickers • {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', Arial, sans-serif; background: #f1f5f9; }

        /* ── Toolbar ── */
        .toolbar {
            position: sticky; top: 0; z-index: 50;
            background: #0B2B4A; padding: 10px 16px;
            display: flex; align-items: center; flex-wrap: wrap; gap: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .toolbar-title { font-size: 14px; font-weight: 700; color: #fff; flex-shrink: 0; }
        .toolbar-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 7px 14px; border-radius: 10px;
            font-size: 12px; font-weight: 700;
            cursor: pointer; border: none; text-decoration: none; transition: background .15s;
            white-space: nowrap;
        }
        .btn-back    { background: rgba(255,255,255,.12); color: #fff; }
        .btn-back:hover { background: rgba(255,255,255,.22); }
        .btn-history { background: rgba(255,255,255,.12); color: #fff; }
        .btn-history:hover { background: rgba(255,255,255,.22); }
        .btn-print   { background: #fff; color: #0B2B4A; }
        .btn-print:hover { background: #e2e8f0; }
        .btn-download { background: #10B981; color: #fff; }
        .btn-download:hover { background: #059669; }
        .toolbar-info { margin-left: auto; font-size: 11px; color: rgba(255,255,255,.55); white-space: nowrap; }

        /* Mobile toolbar tweaks */
        @media (max-width: 640px) {
            .toolbar { padding: 10px 12px; gap: 6px; }
            .toolbar-title { font-size: 13px; flex-basis: 100%; margin-bottom: 2px; }
            .toolbar-info { margin-left: 0; flex-basis: 100%; margin-top: 2px; }
            .btn { padding: 7px 11px; font-size: 11px; }
            .btn-label { display: none; } /* hide text on very small screens, keep icons */
        }
        @media (max-width: 380px) {
            .btn-label { display: none; }
            .btn { padding: 7px 9px; }
        }

        /* ── Sheet ── */
        .sheet { max-width: 960px; margin: 20px auto; padding: 0 12px 32px; }
        @media (min-width: 640px) { .sheet { margin: 28px auto; padding: 0 24px 40px; } }
        .sheet-heading { font-size: 13px; font-weight: 600; color: #6b7280; margin-bottom: 16px; }
        .sticker-grid { display: flex; flex-wrap: wrap; gap: 14px; justify-content: center; }
        @media (min-width: 640px) { .sticker-grid { justify-content: flex-start; } }

        /* ── Sticker ── */
        .sticker {
            width: min(320px, calc(100vw - 24px));
            height: 155px;
            border: 2.5px solid #222;
            border-radius: 14px;
            background: #ffffff;
            display: flex;
            align-items: stretch;
            overflow: hidden;
            page-break-inside: avoid;
            break-inside: avoid;
            box-shadow: 0 3px 12px rgba(0,0,0,.10);
        }

        /* Text — LEFT */
        .sticker-info {
            flex: 1;
            min-width: 0;
            padding: 12px 8px 12px 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 0;
        }
        .sticker-partnum {
            font-size: 15px !important;
            font-weight: 900 !important;
            color: #111111 !important;
            letter-spacing: .01em;
            line-height: 1.15;
            margin-bottom: 3px;
            font-family: 'Inter', Arial, sans-serif !important;
        }
        .sticker-name {
            font-size: 11.5px !important;
            font-weight: 700 !important;
            color: #1a1a1a !important;
            line-height: 1.35;
            margin-bottom: 5px;
            word-break: break-word;
        }
        .sticker-label {
            font-size: 9.5px !important;
            font-weight: 400 !important;
            color: #555555 !important;
            line-height: 1.45;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .sticker-category {
            font-size: 8.5px !important;
            font-weight: 600 !important;
            color: #999999 !important;
            text-transform: uppercase;
            letter-spacing: .07em;
            margin-top: 5px;
        }

        /* QR — RIGHT */
        .sticker-qr-wrap {
            flex-shrink: 0;
            width: 124px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 10px 10px 0;
        }
        .sticker-qr-box {
            width: 110px;
            height: 110px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .sticker-qr-box svg { width: 98px !important; height: 98px !important; display: block; }

        /* ── Print ── */
        @media print {
            @page { size: letter; margin: 8mm; }
            body { background: #fff !important; }
            .toolbar, .sheet-heading { display: none !important; }
            .sheet { max-width: 100%; margin: 0; padding: 0; }
            .sticker-grid { gap: 4mm; }
            .sticker {
                width: 80mm; height: 40mm;
                border: 1.5px solid #222;
                border-radius: 3mm;
                box-shadow: none;
            }
            .sticker-info        { padding: 2.5mm 2mm 2.5mm 3mm; }
            .sticker-partnum     { font-size: 9pt !important; margin-bottom: 0.8mm; }
            .sticker-name        { font-size: 6.5pt !important; margin-bottom: 1mm; }
            .sticker-label       { font-size: 5.5pt !important; -webkit-line-clamp: 2; }
            .sticker-category    { font-size: 5pt !important; margin-top: 1mm; }
            .sticker-qr-wrap     { width: 32mm; padding: 2mm 2mm 2mm 0; }
            .sticker-qr-box      { width: 28mm; height: 28mm; border-radius: 2mm; }
            .sticker-qr-box svg  { width: 24mm !important; height: 24mm !important; }
        }
    </style>
</head>
<body>

    {{-- Toolbar --}}
    <div class="toolbar">
        <span class="toolbar-title">Sticker Generator</span>
        <div class="toolbar-actions">
            <a href="{{ route('sticker.index') }}" class="btn btn-back">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span class="btn-label">Back</span>
            </a>
            <a href="{{ route('sticker.history') }}" class="btn btn-history" title="Standard stickers only">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="btn-label">History</span>
            </a>
            <button onclick="window.print()" class="btn btn-print">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                <span class="btn-label">Print</span>
            </button>
            @if(isset($batchId) && $batchId)
            <a href="{{ route('sticker.download', $batchId) }}" class="btn btn-download">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                <span class="btn-label">PDF</span>
            </a>
            @endif
        </div>
        <span class="toolbar-info">
            {{ $stickers->sum('quantity') }} sticker(s) &nbsp;·&nbsp; {{ $stickers->count() }} part(s)
            @if(isset($generatedAt))
                &nbsp;·&nbsp; {{ \Carbon\Carbon::parse($generatedAt)->format('d M Y, h:i A') }}
            @endif
        </span>
    </div>

    {{-- Sheet --}}
    <div class="sheet">
        <p class="sheet-heading">Preview — {{ $stickers->sum('quantity') }} sticker(s) ready to print</p>

        <div class="sticker-grid">
            @foreach($stickers as $sticker)
                @php
                    $p    = $sticker->part;
                    $desc = $sticker->label
                        ? $sticker->label
                        : \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($p?->description ?? '')), 100);
                @endphp
                @for($i = 0; $i < $sticker->quantity; $i++)
                    <div class="sticker">
                        {{-- Content LEFT --}}
                        <div class="sticker-info">
                            <div class="sticker-partnum">{{ $p?->part_number ?? '—' }}</div>
                            <div class="sticker-name">{{ $p?->name ?? 'Unknown Part' }}</div>
                            @if($desc)
                                <div class="sticker-label">{{ $desc }}</div>
                            @endif
                            <div class="sticker-category">{{ $p?->category?->name ?? '' }}</div>
                        </div>
                        {{-- QR RIGHT --}}
                        <div class="sticker-qr-wrap">
                            <div class="sticker-qr-box">
                                {!! $sticker->qr_html !!}
                            </div>
                        </div>
                    </div>
                @endfor
            @endforeach
        </div>
    </div>

</body>
</html>
