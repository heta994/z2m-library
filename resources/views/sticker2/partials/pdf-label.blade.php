@php
    $dims = $dims ?? \App\Support\Sticker2\AveryTemplateManager::pdfLabelDimensions($template);
    $texts = \App\Support\Sticker2\AveryTemplateManager::labelTextsForSticker($sticker, $template);
    $show = fn (string $field) => \App\Support\Sticker2\AveryTemplateManager::showField($template, $field);
    $typo = $dims['typo'];
    $h = (int) $dims['labelH'];
    $textPadL = (int) ($dims['qrTextGap'] ?? 2);
    $textPadT = (int) ($dims['textPadTop'] ?? 2);
    $partLH = $dims['partLineH'] ?? 10;
    $titleLH = $dims['titleLineH'] ?? 8;
    $subtitleLH = $dims['subtitleLineH'] ?? 7;
    $catLH = $dims['catLineH'] ?? 4;
    $titleMaxH = $dims['titleMaxHeight'] ?? 16;
    $subtitleMaxH = $dims['subtitleMaxHeight'] ?? 12;
    $lineGap = $dims['lineGap'] ?? 1;
    $compact = $dims['compact'] ?? false;
    $catLimit = $compact ? 24 : 32;
    $category = $texts['category'] ? \Illuminate\Support\Str::limit($texts['category'], $catLimit, '') : null;

    $len = function (?string $s): int {
        $s = (string) ($s ?? '');
        return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
    };
    // Greedy word-wrap estimate: how many lines does $text take at $fontPt within
    // $maxWidthPt? Mirrors DomPDF's break-on-space behaviour closely enough to size
    // the font so the last line is never clipped.
    $estimateLines = function (?string $text, float $maxWidthPt, float $fontPt) use ($len): int {
        $text = trim((string) ($text ?? ''));
        if ($text === '' || $fontPt <= 0 || $maxWidthPt <= 0) return 1;
        // DejaVu Sans bold average glyph advance ≈ 0.66em (calibrated against
        // DomPDF's actual wrapping; spaces are counted as one average glyph).
        $charPt = $fontPt * 0.66;
        $words = preg_split('/\s+/u', $text) ?: [$text];
        $lines = 1;
        $cur = 0.0;
        foreach ($words as $w) {
            $wPt = max($charPt, $len($w) * $charPt);
            if ($cur <= 0.0) {
                $cur = $wPt; // first word on the line always fits
            } elseif ($cur + $charPt + $wPt <= $maxWidthPt) {
                $cur += $charPt + $wPt; // word + leading space fits
            } else {
                $lines++;
                $cur = $wPt; // wrap to next line
            }
        }
        return max(1, $lines);
    };

    $titlePt = (float) ($typo['title_pt'] ?? 8);
    $subtitlePt = (float) ($typo['subtitle_pt'] ?? 6);
    $partPt = (float) ($typo['part_number_pt'] ?? 10);

    // Text spans the same vertical region as the QR (centered). Part number is
    // pinned to the QR top, category to the QR bottom, and the title is centered in
    // the band between them — deterministic "space-between" that mirrors the screen.
    $qrPt = (int) $dims['qrPt'];
    if ($compact) {
        // Tiny labels: use almost the whole label height so the title band has room
        // for every wrapped line (the QR-height band was too short and clipped text).
        $regionTop = 2;
        $regionH = max(1, $h - 4);
    } else {
        $regionTop = max(0, (int) floor(($h - $qrPt) / 2));
        $regionH = max(1, min($h, $qrPt));
    }
    $textW = max(1, round((float) $dims['textColW'] - $textPadL, 2));
    $partBandH = (int) ceil($partLH);
    $catBandH = $category ? (int) ceil($catLH) : 0;
    $titleBandTop = $partBandH + 1;
    $titleBandH = max(1, $regionH - $titleBandTop - $catBandH - 1);

    // DomPDF stacks lines taller than the CSS line-height we request: the rendered
    // baseline-to-baseline distance measures ~1.28× the specified value, so a title
    // set at line-height = font×1.3 actually occupies ~font×1.66 per line. We FIT
    // against that real factor (so nothing is clipped) but keep the CSS value that
    // produces it.
    $fitLh = 1.66;     // real rendered line pitch as a multiple of font size
    $cssLhMul = 1.3;   // CSS line-height multiplier that yields $fitLh once rendered
    $minTitlePt = $compact ? 3.0 : 4.5;
    // Keep a little headroom below the band so the last line never touches the
    // category line below it.
    $cushion = $compact ? 1.5 : 2.0;
    $titleLimit = max(1, $titleBandH - $cushion);

    // Fit the title to the band like the on-screen auto-fit: grow short names to
    // fill the gap and shrink long names so every wrapped line shows (no clipping).
    // Growth is capped so the title never overpowers the hero part number.
    $titleText = $texts['title'] ?? '';
    // Let short names grow to fill the band (wrapping to 2 lines when needed) so the
    // gap to the category closes; capped only by the band itself, not the part number.
    $titleMaxPt = max($titlePt, min($titlePt * 2.6, $titleLimit / $fitLh));
    $lo = $minTitlePt;
    $hi = $titleMaxPt;
    for ($i = 0; $i < 28; $i++) {
        $mid = ($lo + $hi) / 2;
        $lines = $estimateLines($titleText, $textW, $mid);
        if ($lines * ($mid * $fitLh) <= $titleLimit) {
            $lo = $mid;
        } else {
            $hi = $mid;
        }
    }
    $titleFontPt = round($lo, 2);
    // Rounding can tip a word onto a new line; step down until it truly fits.
    while ($titleFontPt > $minTitlePt
        && $estimateLines($titleText, $textW, $titleFontPt) * ($titleFontPt * $fitLh) > $titleLimit) {
        $titleFontPt = round($titleFontPt - 0.1, 2);
    }
    $titleLHeff = round($titleFontPt * $cssLhMul, 2);
    // Use the whole band as the clamp; the font is already sized to fit within it.
    $titleMaxFit = $titleBandH;

    $subtitleFontPt = round($subtitlePt, 2);
    $subtitleLHeff = max((float) $subtitleLH, round($subtitleFontPt * 1.12, 2));
    $subtitleMaxHeff = round($subtitleLHeff * 2, 2);
@endphp
{{-- DomPDF: text distributed across the QR's vertical span (space-between) --}}
<div style="position:relative;width:100%;height:100%;overflow:hidden;background:#fff;box-sizing:border-box;">
    <div style="position:absolute;left:0;top:0;width:{{ $dims['qrColW'] }}pt;height:{{ $h }}pt;padding:{{ $dims['padQr'] }};overflow:hidden;">
        <table width="100%" height="100%" cellspacing="0" cellpadding="0" border="0"><tr><td align="center" valign="middle">
            <img src="{{ $sticker->qr_html }}" width="{{ $dims['qrPt'] }}" height="{{ $dims['qrPt'] }}"
                 style="width:{{ $dims['qrPt'] }}pt;height:{{ $dims['qrPt'] }}pt;border:0;display:block;">
        </td></tr></table>
    </div>
    <div style="position:absolute;left:{{ $dims['textLeft'] }}pt;top:{{ $regionTop }}pt;width:{{ $dims['textColW'] }}pt;height:{{ $regionH }}pt;overflow:hidden;">
        {{-- Part + name + category as one tight, vertically-centered stack so the
             category always sits right under the name (no gap), no matter how many
             lines DomPDF actually wraps the name onto. --}}
        <table width="100%" height="100%" cellspacing="0" cellpadding="0" border="0"><tr><td valign="middle" style="padding:0 0 0 {{ $textPadL }}pt;">
            @if($show('part_number'))
            <div style="width:{{ $textW }}pt;font-family:DejaVu Sans,sans-serif;font-size:{{ $typo['part_number_pt'] }}pt;font-weight:bold;color:#111;line-height:{{ $partLH }}pt;white-space:nowrap;overflow:hidden;">{{ $texts['part_number'] }}</div>
            @endif
            @if($show('name'))
            <div style="width:{{ $textW }}pt;font-family:DejaVu Sans,sans-serif;font-size:{{ $titleFontPt }}pt;font-weight:bold;color:#1a1a1a;line-height:{{ $titleLHeff }}pt;margin:1pt 0 0;max-height:{{ $titleMaxFit }}pt;overflow:hidden;white-space:normal;word-wrap:break-word;">{{ $texts['title'] }}</div>
            @endif
            @if($show('description') && ($texts['subtitle'] ?? '') !== '')
            <div style="width:{{ $textW }}pt;font-family:DejaVu Sans,sans-serif;font-size:{{ $subtitleFontPt }}pt;font-weight:normal;color:#444;line-height:{{ $subtitleLHeff }}pt;margin:1pt 0 0;max-height:{{ $subtitleMaxHeff }}pt;overflow:hidden;white-space:normal;word-wrap:break-word;">{{ $texts['subtitle'] }}</div>
            @endif
            @if($show('category') && $category)
            <div style="width:{{ $textW }}pt;font-family:DejaVu Sans,sans-serif;font-size:{{ $typo['category_pt'] }}pt;font-weight:bold;color:#999;text-transform:uppercase;line-height:{{ $catLH }}pt;margin:1pt 0 0;white-space:nowrap;overflow:hidden;">{{ $category }}</div>
            @endif
        </td></tr></table>
    </div>
    <div style="position:absolute;left:{{ $dims['logoLeft'] }}pt;top:0;width:{{ $dims['logoColW'] }}pt;height:{{ $h }}pt;padding:{{ $dims['padLogo'] }};overflow:hidden;">
        <table width="100%" height="100%" cellspacing="0" cellpadding="0" border="0"><tr><td align="center" valign="middle">
            {!! \App\Support\Sticker2\AveryTemplateManager::labelLogoPdfImg($template, $dims['logoImgW'], $dims['logoImgH']) !!}
        </td></tr></table>
    </div>
</div>
