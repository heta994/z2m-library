<?php

namespace App\Support\Sticker2;

use Illuminate\Support\Collection;

class AveryTemplateManager
{
    public static function all(): array
    {
        return config('avery_labels', []);
    }

    public static function ids(): array
    {
        return array_keys(static::all());
    }

    public static function get(string $id): ?array
    {
        $templates = static::all();

        return $templates[$id] ?? null;
    }

    public static function isValid(string $id): bool
    {
        return static::get($id) !== null;
    }

    /**
     * Expand sticker rows by quantity (legacy sequential layout).
     */
    public static function flattenStickers(Collection $stickers): array
    {
        $flat = [];
        foreach ($stickers as $sticker) {
            $qty = max(1, (int) $sticker->quantity);
            for ($i = 0; $i < $qty; $i++) {
                $flat[] = $sticker;
            }
        }

        return $flat;
    }

    /**
     * Place labels by admin-assigned print_page. Parts on the same page share
     * sheets. Each higher print_page starts on a new Avery sheet. Gaps in page
     * numbers (e.g. page 1 then page 3) insert blank sheets for skipped pages.
     */
    public static function flattenByPrintPages(Collection $stickers, ?array $template = null): array
    {
        $perSheet = $template ? (int) ($template['labels_per_sheet'] ?? 30) : 30;
        $flat = [];

        $sorted = $stickers->sortBy([
            fn ($s) => max(1, (int) ($s->print_page ?? 1)),
            fn ($s) => $s->id,
        ]);

        $grouped = $sorted->groupBy(fn ($s) => max(1, (int) ($s->print_page ?? 1)));
        $pageNumbers = $grouped->keys()->sort()->values();

        $lastPrintPage = null;

        foreach ($pageNumbers as $pageNum) {
            $pageLabels = [];
            foreach ($grouped[$pageNum] as $sticker) {
                $qty = max(1, (int) $sticker->quantity);
                for ($i = 0; $i < $qty; $i++) {
                    $pageLabels[] = $sticker;
                }
            }
            if ($pageLabels === []) {
                continue;
            }

            if ($lastPrintPage === null && $pageNum > 1) {
                static::appendBlankSheets($flat, ($pageNum - 1) * $perSheet);
            } elseif ($lastPrintPage !== null && $pageNum > $lastPrintPage + 1) {
                static::padFlatToSheetEnd($flat, $perSheet);
                static::appendBlankSheets($flat, ($pageNum - $lastPrintPage - 1) * $perSheet);
            } elseif ($flat !== []) {
                static::padFlatToSheetEnd($flat, $perSheet);
            }

            $flat = array_merge($flat, $pageLabels);
            $lastPrintPage = $pageNum;
        }

        return $flat;
    }

    private static function padFlatToSheetEnd(array &$flat, int $perSheet): void
    {
        if ($flat === []) {
            return;
        }
        $remainder = count($flat) % $perSheet;
        if ($remainder > 0) {
            static::appendBlankSheets($flat, $perSheet - $remainder);
        }
    }

    private static function appendBlankSheets(array &$flat, int $blankSlots): void
    {
        if ($blankSlots <= 0) {
            return;
        }
        for ($j = 0; $j < $blankSlots; $j++) {
            $flat[] = null;
        }
    }

    /**
     * Split flat stickers into pages (each page = one physical sheet).
     */
    public static function paginateForTemplate(array $flat, array $template): array
    {
        $perSheet = (int) ($template['labels_per_sheet'] ?? 30);

        return array_chunk($flat, $perSheet);
    }

    /**
     * Build slot grid for one sheet: array of ['col','row','sticker'|null].
     */
    public static function buildSheetSlots(array $pageStickers, array $template): array
    {
        $cols = (int) $template['columns'];
        $rows = (int) $template['rows'];
        $slots = [];
        $index = 0;

        for ($row = 0; $row < $rows; $row++) {
            for ($col = 0; $col < $cols; $col++) {
                $slots[] = [
                    'col'     => $col,
                    'row'     => $row,
                    'sticker' => $pageStickers[$index] ?? null,
                ];
                $index++;
            }
        }

        return $slots;
    }

    public static function labelStyle(array $template, int $col, int $row): string
    {
        $left = $template['margin_left'] + ($col * $template['horizontal_pitch']);
        $top  = $template['margin_top'] + ($row * $template['vertical_pitch']);

        return sprintf(
            'position:absolute;left:%sin;top:%sin;width:%sin;height:%sin;',
            $left,
            $top,
            $template['label_width'],
            $template['label_height']
        );
    }

    /**
     * Absolute label slot position in points (matches preview, DomPDF-safe).
     */
    public static function labelStylePdf(array $template, int $col, int $row): string
    {
        $pt = static fn (float $in): float => round($in * 72, 2);
        $left = $pt((float) $template['margin_left'] + ($col * (float) $template['horizontal_pitch']));
        $top  = $pt((float) $template['margin_top'] + ($row * (float) $template['vertical_pitch']));
        $w    = $pt((float) $template['label_width']);
        $h    = $pt((float) $template['label_height']);

        return "position:absolute;left:{$left}pt;top:{$top}pt;width:{$w}pt;height:{$h}pt;";
    }

    /**
     * Per-label PDF dimensions (pt). Text gets majority width; logo stays small (~8–10%).
     *
     * @return array{
     *   labelW: float, labelH: float, qrColW: float, textColW: float, logoColW: float,
     *   qrPt: float, logoImgW: int, logoImgH: int, textInnerW: float, typo: array,
     *   padQr: string, padText: string, padLogo: string, subtitleLineH: float
     * }
     */
    /**
     * PDF label layout — same column widths and padding as print preview (print.css).
     */
    public static function pdfLabelDimensions(array $template): array
    {
        $pt = static fn (float $in): float => round($in * 72, 2);
        $compact = ($template['layout'] ?? '') === 'compact';
        $colsIn = $template['columns_in'] ?? [];
        $labelW = (int) round($pt((float) $template['label_width']));
        $labelH = (int) round($pt((float) $template['label_height']));

        $qrColW = (int) round($pt((float) ($colsIn['qr'] ?? ($compact ? 0.40 : 0.68))));
        $qrPt = (int) round($pt((float) ($template['qr_display_in'] ?? ($compact ? 0.34 : 0.62))));

        $logoColW = (int) round($pt((float) ($colsIn['logo'] ?? ($compact ? 0.20 : 0.30))));
        $qrTextGap = (int) ($template['pdf_qr_text_gap_pt'] ?? 2);
        $textLeft = $qrColW + $qrTextGap;
        $textColW = $labelW - $textLeft - $logoColW;
        $logoLeft = $textLeft + $textColW;

        $logoDisplayH = (int) round($pt((float) ($template['logo_display_in'] ?? ($compact ? 0.44 : 0.88))));
        $logoImgH = (int) min($logoDisplayH, $labelH - 4);
        // Use (almost) full logo column width; too-small widths render as a thin strip in DomPDF.
        $logoImgW = (int) max(6, $logoColW - 2);

        if ($compact) {
            $padQr = '1pt 0 1pt 3pt';
            $padText = '0';
            $padLogo = '2pt 1pt 2pt 0';
        } else {
            $padQr = '2pt 0 2pt 5pt';
            $padText = '0';
            $padLogo = '3pt 1pt 3pt 0';
        }

        $typo = array_merge(static::typographyPt($template), $template['typography_pdf'] ?? []);
        $textMetrics = static::pdfTextLayoutMetrics($typo, $labelH, $compact);

        return [
            'labelW'        => $labelW,
            'labelH'        => $labelH,
            'qrColW'        => $qrColW,
            'qrTextGap'     => $qrTextGap,
            'textColW'      => $textColW,
            'textLeft'      => $textLeft,
            'logoLeft'      => $logoLeft,
            'logoColW'      => $logoColW,
            'qrPt'          => $qrPt,
            'logoImgW'      => $logoImgW,
            'logoImgH'      => $logoImgH,
            'typo'          => $typo,
            'padQr'         => $padQr,
            'padText'       => $padText,
            'padLogo'       => $padLogo,
            'titleLineH'    => $textMetrics['titleLH'],
            'titleMaxLines' => $textMetrics['titleMaxLines'],
            'titleMaxHeight'=> $textMetrics['titleMaxH'],
            'textPadTop'    => $textMetrics['textPadTop'],
            'partLineH'     => $textMetrics['partLH'],
            'catLineH'      => $textMetrics['catLH'],
            'lineGap'       => $textMetrics['lineGap'],
            'subtitleLineH' => round($typo['subtitle_pt'] * 1.22, 2),
            'compact'       => $compact,
        ];
    }

    /**
     * DomPDF text stack metrics — top-aligned with computed pad so category is not clipped.
     *
     * @return array{partLH: float, titleLH: float, catLH: float, titleMaxH: float, titleMaxLines: int, textPadTop: int, lineGap: float}
     */
    public static function pdfTextLayoutMetrics(array $typo, int $labelH, bool $compact): array
    {
        // Keep titles to a clean line count so they stay secondary to the hero part
        // number and never collide with the category on the short label height.
        $titleMaxLines = $compact ? 3 : 3;

        $partLH = round($typo['part_number_pt'] * 1.04, 2);
        $titleLH = round($typo['title_pt'] * 1.05, 2);
        $catLH = round($typo['category_pt'] * 1.0, 2);
        $lineGap = $compact ? 0.5 : 1.0;

        // If 3 lines can't fit (shouldn't happen with our PDF typography), fall back to 2.
        $titleMaxH = round($titleLH * $titleMaxLines, 2);
        $blockH = $partLH + $titleMaxH + $catLH + ($lineGap * 2);
        if ($compact && $blockH > $labelH) {
            $titleMaxLines = 2;
            $titleMaxH = round($titleLH * $titleMaxLines, 2);
            $blockH = $partLH + $titleMaxH + $catLH + ($lineGap * 2);
        }

        // For 5160 (non-compact) it's safer to top-align; centering can clip long titles.
        $textPadTop = $compact ? max(0, (int) floor(($labelH - $blockH) / 2)) : 2;

        return compact('partLH', 'titleLH', 'catLH', 'titleMaxH', 'titleMaxLines', 'textPadTop', 'lineGap');
    }

    /**
     * Map sheet slots into [row][col] for table-based PDF layout (DomPDF-safe).
     */
    public static function slotsByRow(array $slots, array $template): array
    {
        $rows = (int) $template['rows'];
        $cols = (int) $template['columns'];
        $grid = [];

        for ($r = 0; $r < $rows; $r++) {
            $grid[$r] = array_fill(0, $cols, null);
        }

        foreach ($slots as $slot) {
            $grid[$slot['row']][$slot['col']] = $slot;
        }

        return $grid;
    }

    public static function pdfSheetPaddingStyle(array $template): string
    {
        return sprintf(
            'padding:%sin %sin %sin %sin;',
            $template['margin_top'],
            $template['margin_right'] ?? $template['margin_left'],
            $template['margin_bottom'] ?? $template['margin_top'],
            $template['margin_left']
        );
    }

    public static function pdfColumnGapIn(array $template): float
    {
        return max(0, (float) $template['horizontal_pitch'] - (float) $template['label_width']);
    }

    /**
     * Exact point dimensions — one Avery sheet = one US Letter page in DomPDF.
     *
     * @return array{pageW: float, pageH: float, padT: float, padR: float, padB: float, padL: float, tableW: float, tableH: float, rowH: float, colW: float, labelW: float, labelH: float}
     */
    public static function pdfLayout(array $template): array
    {
        $pt = static fn (float $in): float => round($in * 72, 3);

        $padT = $pt((float) $template['margin_top']);
        $padB = $pt((float) ($template['margin_bottom'] ?? $template['margin_top']));
        $padL = $pt((float) $template['margin_left']);
        $padR = $pt((float) ($template['margin_right'] ?? $template['margin_left']));
        $pageW = 612.0;
        $pageH = 792.0;
        $rows  = (int) $template['rows'];
        $cols  = (int) $template['columns'];
        $rowH  = $pt((float) $template['vertical_pitch']);
        $labelW = $pt((float) $template['label_width']);
        $labelH = $pt((float) $template['label_height']);
        $tableH = $rowH * $rows;
        $tableW = $pageW - $padL - $padR;
        $colW   = round($tableW / max(1, $cols), 3);

        return compact(
            'pageW', 'pageH', 'padT', 'padR', 'padB', 'padL',
            'tableW', 'tableH', 'rowH', 'colW', 'labelW', 'labelH'
        );
    }

    public static function descriptionForSticker($sticker): string
    {
        $p = $sticker->part;
        $raw = $sticker->label
            ? $sticker->label
            : strip_tags(html_entity_decode($p?->description ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));

        return trim(preg_replace('/\s+/u', ' ', $raw ?? ''));
    }

    /**
     * Short-link URL for QR (z2m.us/pn/…).
     * Matches legacy /sticker encoding so redirects stay consistent.
     */
    public static function qrUrlForPart($part): string
    {
        $pn = trim((string) ($part?->part_number ?? ''));
        if ($pn === '') {
            return 'https://z2m.us/';
        }

        // z2m.us resolves part numbers as path segments (same as StickerController).
        // Encode the segment so a future part number with spaces/slashes/&/# still
        // produces a valid, scannable URL. All current part numbers are URL-safe,
        // so rawurlencode is a no-op for them (QR output stays byte-identical).
        return 'https://z2m.us/pn/' . rawurlencode($pn);
    }

    public static function qrUrlForSticker($sticker): string
    {
        return static::qrUrlForPart($sticker->part);
    }

    /**
     * Label text for print/PDF (full part name; description omitted via show_fields).
     *
     * @return array{part_number: string, title: string, subtitle: string, category: ?string}
     */
    public static function labelTextsForSticker($sticker, array $template): array
    {
        $p = $sticker->part;
        $title = trim((string) ($p?->name ?? 'Unknown Part'));

        return [
            'part_number' => $p?->part_number ?? '—',
            'title'       => $title,
            'subtitle'    => '',
            'category'    => $p?->category?->name,
        ];
    }

    public static function titleMaxLines(array $template): int
    {
        return ($template['layout'] ?? '') === 'compact' ? 2 : 3;
    }

    /**
     * B&W / dark logo for white Avery labels (skip white-on-white webp).
     */
    public static function labelLogoAssetPath(): ?string
    {
        foreach ([
            'storage/z2m-logo/z2m-logo-bw.png',
            'storage/z2m-logo/z2m-logo-black.png',
            'storage/z2m-logo/z2m-logo-bw.jpg',
            'storage/z2m-logo/fevicon.jpg',
            'storage/z2m-logo/fevicon.png',
            'storage/z2m-logo/z2m-logo.png',
            'storage/z2m-logo/logo.png',
            'images/z2m-logo-bw.png',
        ] as $relative) {
            if (is_file(public_path($relative))) {
                return $relative;
            }
        }

        return null;
    }

    /** @return array{part_number_pt: float, title_pt: float, subtitle_pt: float, category_pt: float} */
    public static function typographyPt(array $template): array
    {
        $defaults = ($template['layout'] ?? '') === 'compact'
            ? ['part_number_pt' => 5.75, 'title_pt' => 4.5, 'subtitle_pt' => 3.75, 'category_pt' => 3.25]
            : ['part_number_pt' => 10, 'title_pt' => 8, 'subtitle_pt' => 6, 'category_pt' => 4.75];

        return array_merge($defaults, $template['typography'] ?? []);
    }

    /** Worst-case label strings used to validate typography (widest glyph M). */
    public static function worstCaseTexts(array $template): array
    {
        $compact = ($template['layout'] ?? '') === 'compact';

        return $template['worst_case'] ?? [
            'title'    => str_repeat('M', $compact ? 16 : 20),
            'subtitle' => str_repeat('M', $compact ? 30 : 40),
        ];
    }

    public static function labelColumnWidthIn(array $template, string $column): string
    {
        $cols = $template['columns_in'] ?? [];
        $compact = ($template['layout'] ?? '') === 'compact';
        $defaults = $compact
            ? ['qr' => 0.40, 'logo' => 0.16]
            : ['qr' => 0.68, 'logo' => 0.26];
        $in = (float) ($cols[$column] ?? $defaults[$column] ?? 0.26);

        return rtrim(rtrim(sprintf('%.3f', $in), '0'), '.') . 'in';
    }

    public static function labelLogoUrl(): ?string
    {
        $path = static::labelLogoAssetPath();

        return $path ? asset($path) : null;
    }

    /** Base64 data URI for DomPDF (local file only). */
    public static function labelLogoDataUri(): ?string
    {
        $path = static::labelLogoAssetPath();
        if (! $path) {
            return null;
        }

        $full = public_path($path);
        $ext  = strtolower(pathinfo($full, PATHINFO_EXTENSION));
        $mime = match ($ext) {
            'png'  => 'image/png',
            'webp' => 'image/webp',
            'gif'  => 'image/gif',
            default => 'image/jpeg',
        };

        return 'data:' . $mime . ';base64,' . base64_encode((string) file_get_contents($full));
    }

    /**
     * Logo rotated 90° and scaled to exact PDF display size (prevents DomPDF squashing).
     */
    public static function labelLogoDataUriVertical(?array $template = null, ?int $widthPt = null, ?int $heightPt = null): ?string
    {
        $path = static::labelLogoAssetPath();
        if (! $path) {
            return null;
        }

        $full = public_path($path);
        $ext  = strtolower(pathinfo($full, PATHINFO_EXTENSION));

        // If the server can't rasterize/rotate, signal "no vertical bitmap" so PDF can fall back
        // to a DomPDF-safe vertical SVG (never use the horizontal bitmap here).
        if (! function_exists('imagecreatefromstring') || ! function_exists('imagescale') || ! function_exists('imagerotate')) {
            return null;
        }

        $bytes = @file_get_contents($full);
        if ($bytes === false) {
            return null;
        }

        $source = @imagecreatefromstring($bytes);
        if ($source === false) {
            return null;
        }

        // Match preview CSS rotate(-90deg) on horizontal wordmark.
        $rotated = imagerotate($source, -90, 0);
        imagedestroy($source);

        if ($rotated === false) {
            return null;
        }

        $compact = ($template['layout'] ?? '') === 'compact';
        $wPt = $widthPt ?? (int) ($template['logo_pdf_width_pt'] ?? ($compact ? 10 : 14));
        $hPt = $heightPt ?? (int) ($template['logo_pdf_height_pt'] ?? ($compact ? 10 : 14));

        // 2× px for sharper print; bitmap aspect must match display box (w × h).
        $pxW = max(8, (int) round($wPt * 2));
        $pxH = max(8, (int) round($hPt * 2));

        $scaled = static::scaleImageContain($rotated, $pxW, $pxH);
        imagedestroy($rotated);

        if ($scaled === false) {
            return static::labelLogoDataUri();
        }

        if (! static::labelLogoIsWordmark()) {
            static::applyGrayscale($scaled);
        }

        ob_start();
        imagepng($scaled);
        $data = ob_get_clean();
        imagedestroy($scaled);

        if ($data === '' || $data === false) {
            return null;
        }

        return 'data:image/png;base64,' . base64_encode($data);
    }

    /**
     * Vertical logo for browser preview (CSS rotate).
     */
    public static function labelLogoVerticalImg(bool $forPdf = false, ?array $template = null): string
    {
        $src = static::labelLogoUrl();
        if (! $src) {
            return '';
        }

        $class = 'sticker-logo-img';
        if (static::labelLogoIsWordmark()) {
            $class .= ' sticker-logo-img--wordmark';
        } else {
            $class .= ' sticker-logo-img--bw';
        }

        return '<img src="' . e($src) . '" alt="Zero2Maker" class="' . $class . '">';
    }

    /** True when using the horizontal ZERO2MAKER wordmark asset. */
    public static function labelLogoIsWordmark(): bool
    {
        $path = static::labelLogoAssetPath();

        return $path !== null && str_contains($path, 'z2m-logo-bw');
    }

    private static function applyGrayscale(\GdImage $image): void
    {
        if (function_exists('imagefilter')) {
            @imagefilter($image, IMG_FILTER_GRAYSCALE);
            @imagefilter($image, IMG_FILTER_CONTRAST, -10);
        }
    }

    /** Vertical Z2M logo for PDF — sized to fit inside the reserved logo strip only. */
    public static function labelLogoPdfImg(?array $template = null, ?int $widthPt = null, ?int $heightPt = null): string
    {
        if ($template !== null && ($widthPt === null || $heightPt === null)) {
            $dims = static::pdfLabelDimensions($template);
            $widthPt = $widthPt ?? $dims['logoImgW'];
            $heightPt = $heightPt ?? $dims['logoImgH'];
        }

        $compact = ($template['layout'] ?? '') === 'compact';
        $w = max(4, (int) ($widthPt ?? ($template['logo_pdf_width_pt'] ?? ($compact ? 10 : 14))));
        $h = max(6, (int) ($heightPt ?? ($template['logo_pdf_height_pt'] ?? ($compact ? 28 : 62))));

        // Prefer a pre-rotated bitmap (via GD). If the server lacks GD rotate support,
        // fall back to a DomPDF-safe vertical SVG wordmark (still vertical, never a thin line).
        $src = static::labelLogoDataUriVertical($template, $w, $h);
        if (! $src) {
            return static::labelLogoVerticalSvg($h, $w);
        }

        return '<img src="' . $src . '" alt="ZERO2MAKER" width="' . $w . '" height="' . $h . '" '
            . 'style="width:' . $w . 'pt;height:' . $h . 'pt;display:block;margin:0 auto;border:0;">';
    }

    /** Fallback vertical Z2M wordmark when logo file missing (DomPDF-safe SVG). */
    public static function labelLogoVerticalSvg(int $heightPt = 38, ?int $widthPt = null): string
    {
        $h = max(12, $heightPt);
        $w = max(6, $widthPt ?? (int) round($h * 0.18));

        // Use a single rotated text node so DomPDF renders consistently.
        // Keep it dark enough for print; avoid super light gray.
        $fontSize = max(7, (int) round($h / 7));

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 26 120" width="' . $w . '" height="' . $h . '" role="img" aria-hidden="true">'
            . '<text x="13" y="60" transform="rotate(-90 13 60)" text-anchor="middle" '
            . 'font-family="DejaVu Sans,Helvetica,Arial,sans-serif" font-size="' . $fontSize . '" font-weight="700" '
            . 'letter-spacing="0.12em" fill="#111111">ZERO2MAKER</text></svg>';
    }

    /**
     * Scale image to fit inside box (object-fit: contain), centered on transparent canvas.
     *
     * @return \GdImage|false
     */
    private static function scaleImageContain(\GdImage $source, int $boxW, int $boxH): \GdImage|false
    {
        $srcW = imagesx($source);
        $srcH = imagesy($source);
        if ($srcW < 1 || $srcH < 1) {
            return false;
        }

        $ratio = min($boxW / $srcW, $boxH / $srcH);
        $dstW  = max(1, (int) round($srcW * $ratio));
        $dstH  = max(1, (int) round($srcH * $ratio));

        $resized = imagescale($source, $dstW, $dstH, IMG_BICUBIC);
        if ($resized === false) {
            return false;
        }

        $canvas = imagecreatetruecolor($boxW, $boxH);
        if ($canvas === false) {
            imagedestroy($resized);

            return false;
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefill($canvas, 0, 0, $transparent);
        imagealphablending($canvas, true);

        $x = (int) floor(($boxW - $dstW) / 2);
        $y = (int) floor(($boxH - $dstH) / 2);
        imagecopy($canvas, $resized, $x, $y, 0, 0, $dstW, $dstH);
        imagedestroy($resized);

        return $canvas;
    }

    /**
     * QR as base64 PNG for DomPDF (falls back to SVG data URI).
     */
    public static function qrPdfDataUri(string $qrSvg): string
    {
        $png = static::svgToPngDataUri($qrSvg);
        if ($png !== null) {
            return $png;
        }

        return 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
    }

    /**
     * Rasterize simple QR SVG to PNG via GD for reliable DomPDF rendering.
     */
    public static function svgToPngDataUri(string $svg): ?string
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        if (! preg_match('/viewBox="0\s+0\s+(\d+)\s+(\d+)"/', $svg, $vb)) {
            return null;
        }

        $size = min(600, max((int) $vb[1], (int) $vb[2]));
        $img  = imagecreatetruecolor($size, $size);
        if ($img === false) {
            return null;
        }

        $white = imagecolorallocate($img, 255, 255, 255);
        $black = imagecolorallocate($img, 0, 0, 0);
        imagefill($img, 0, 0, $white);

        // Prefer explicit <rect> modules (older/simple SVGs)
        $drew = false;
        if (preg_match_all('/<rect[^>]+x="([^"]+)"[^>]+y="([^"]+)"[^>]+width="([^"]+)"[^>]+height="([^"]+)"[^>]+fill="([^"]+)"/', $svg, $rects, PREG_SET_ORDER)) {
            foreach ($rects as $r) {
                $fill = strtolower(trim($r[5]));
                if ($fill === '#000000' || $fill === '#000' || $fill === 'rgb(0,0,0)') {
                    $x = (int) round((float) $r[1]);
                    $y = (int) round((float) $r[2]);
                    $w = max(1, (int) round((float) $r[3]));
                    $h = max(1, (int) round((float) $r[4]));
                    imagefilledrectangle($img, $x, $y, $x + $w - 1, $y + $h - 1, $black);
                    $drew = true;
                }
            }
        }

        // Newer SVGs (BaconQrCode) use a single <path> with even-odd fill.
        if (! $drew && preg_match('/<path[^>]+fill-rule="evenodd"[^>]+d="([^"]+)"/', $svg, $pm)) {
            $pathD = $pm[1];

            // Parse scale() and translate() so we can sample the QR grid.
            $scale = 1.0;
            $tx = 0.0;
            $ty = 0.0;
            if (preg_match('/transform="scale\(([\d.]+)\)"/', $svg, $sm)) {
                $scale = (float) $sm[1];
            }
            if (preg_match('/transform="translate\(([\d.]+),([\d.]+)\)"/', $svg, $tm)) {
                $tx = (float) $tm[1];
                $ty = (float) $tm[2];
            }

            $vbSize = max((int) $vb[1], (int) $vb[2]);
            $totalModules = (int) round($vbSize / max(0.0001, $scale));
            $modulePx = $vbSize / max(1, $totalModules);

            $polys = static::svgPathToPolygons($pathD);
            if (! empty($polys)) {
                for ($gy = 0; $gy < $totalModules; $gy++) {
                    for ($gx = 0; $gx < $totalModules; $gx++) {
                        // Sample center point in path coordinate space (undo translate)
                        $px = ($gx + 0.5) - $tx;
                        $py = ($gy + 0.5) - $ty;
                        if (static::pointInPolygonsEvenOdd($px, $py, $polys)) {
                            $x0 = (int) floor($gx * $modulePx);
                            $y0 = (int) floor($gy * $modulePx);
                            $x1 = (int) ceil(($gx + 1) * $modulePx) - 1;
                            $y1 = (int) ceil(($gy + 1) * $modulePx) - 1;
                            imagefilledrectangle($img, $x0, $y0, $x1, $y1, $black);
                        }
                    }
                }
                $drew = true;
            }
        }

        if (! $drew) {
            imagedestroy($img);
            return null;
        }

        ob_start();
        imagepng($img);
        $data = ob_get_clean();
        imagedestroy($img);

        return $data !== '' && $data !== false
            ? 'data:image/png;base64,' . base64_encode($data)
            : null;
    }

    /**
     * Convert an SVG path with M/L/Z commands to polygons.
     *
     * @return array<int, array<int, array{0: float, 1: float}>>
     */
    private static function svgPathToPolygons(string $d): array
    {
        // Normalize: insert spaces around commands.
        $d = preg_replace('/([MLZmlz])/', ' $1 ', $d) ?? $d;
        $tokens = preg_split('/[\s,]+/', trim($d));
        if (! is_array($tokens) || $tokens === []) {
            return [];
        }

        $polys = [];
        $cur = [];
        $i = 0;
        $cmd = '';
        while ($i < count($tokens)) {
            $t = $tokens[$i++];
            if ($t === '') {
                continue;
            }
            if (preg_match('/^[MLZmlz]$/', $t)) {
                $cmd = strtoupper($t);
                if ($cmd === 'Z') {
                    if (count($cur) >= 3) {
                        $polys[] = $cur;
                    }
                    $cur = [];
                }
                continue;
            }

            if ($cmd === 'M' || $cmd === 'L') {
                $x = (float) $t;
                if ($i >= count($tokens)) {
                    break;
                }
                $y = (float) $tokens[$i++];
                // New move starts a new polygon if current has points.
                if ($cmd === 'M' && count($cur) >= 3) {
                    $polys[] = $cur;
                    $cur = [];
                }
                $cur[] = [$x, $y];
            }
        }
        if (count($cur) >= 3) {
            $polys[] = $cur;
        }

        return $polys;
    }

    /**
     * Even-odd point-in-polygon across multiple polygons.
     *
     * @param array<int, array<int, array{0: float, 1: float}>> $polys
     */
    private static function pointInPolygonsEvenOdd(float $x, float $y, array $polys): bool
    {
        $inside = false;
        foreach ($polys as $poly) {
            $n = count($poly);
            for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
                [$xi, $yi] = $poly[$i];
                [$xj, $yj] = $poly[$j];
                $intersect = (($yi > $y) !== ($yj > $y))
                    && ($x < ($xj - $xi) * ($y - $yi) / (($yj - $yi) ?: 1e-9) + $xi);
                if ($intersect) {
                    $inside = ! $inside;
                }
            }
        }
        return $inside;
    }

    public static function showField(array $template, string $field): bool
    {
        return (bool) ($template['show_fields'][$field] ?? true);
    }

    /** Pixel size when generating QR (higher for PDF = sharper when scaled down). */
    public static function qrGeneratePixels(array $template, bool $forPdf): int
    {
        if ($forPdf) {
            return (int) ($template['qr_size_pdf'] ?? (($template['qr_size'] ?? 113) * 2));
        }

        return (int) ($template['qr_size'] ?? 113);
    }

    public static function qrDisplayInches(array $template): string
    {
        $in = (float) ($template['qr_display_in'] ?? 0.62);

        return rtrim(rtrim(sprintf('%.3f', $in), '0'), '.') . 'in';
    }

    public static function logoDisplayInches(array $template): string
    {
        $in = (float) ($template['logo_display_in'] ?? 0.68);

        return rtrim(rtrim(sprintf('%.3f', $in), '0'), '.') . 'in';
    }
}
