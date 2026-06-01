<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Sticker;
use App\Support\Sticker2\AveryTemplateManager;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Sticker2Controller extends Controller
{
    // ── Step 1: Choose Avery template ─────────────────────────────────
    public function home()
    {
        return view('sticker2.choose', [
            'templates' => AveryTemplateManager::all(),
        ]);
    }

    // ── Step 2: Parts selection (same logic as sticker v1) ───────────
    public function index(Request $request)
    {
        $templateId = $request->get('template', '');
        if (! AveryTemplateManager::isValid($templateId)) {
            return redirect()->route('sticker2.home')
                ->with('error', 'Please choose an Avery label template first.');
        }

        $template = AveryTemplateManager::get($templateId);
        $search   = trim($request->get('q', ''));
        $category = $request->get('category', '');

        $query = Part::published()
            ->with(['category', 'partImages', 'stickerDescription']);

        if ($search = trim($request->get('q', ''))) {
            $terms = array_filter(explode(' ', $search), function ($t) {
                return trim($t) !== '';
            });
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->where(function ($sub) use ($term) {
                        $sub->where('name', 'like', "%{$term}%")
                            ->orWhere('part_number', 'like', "%{$term}%")
                            ->orWhere('slug', 'like', "%{$term}%")
                            ->orWhere('sku', 'like', "%{$term}%")
                            ->orWhere('keywords', 'like', "%{$term}%")
                            ->orWhere('specification', 'like', "%{$term}%")
                            ->orWhere('description', 'like', "%{$term}%")
                            ->orWhereHas('category', function ($c) use ($term) {
                                $c->where('name', 'like', "%{$term}%");
                            })
                            ->orWhereHas('manufacturer', function ($m) use ($term) {
                                $m->where('name', 'like', "%{$term}%")
                                  ->orWhere('brand_name', 'like', "%{$term}%");
                            })
                            ->orWhereHas('partManufacturers', function ($m) use ($term) {
                                $m->where('manufacturer_name', 'like', "%{$term}%")
                                  ->orWhere('manufacturer_part_number', 'like', "%{$term}%");
                            })
                            ->orWhereHas('tags', function ($t) use ($term) {
                                $t->where('name', 'like', "%{$term}%");
                            })
                            ->orWhereHas('partVendors', function ($v) use ($term) {
                                $v->where('vendor_company_name', 'like', "%{$term}%")
                                  ->orWhere('vendor_sku', 'like', "%{$term}%")
                                  ->orWhere('vendor_part_number', 'like', "%{$term}%");
                            });
                    });
                }
            });
        }

        if ($catParam = $request->get('category') ?: $request->get('categories')) {
            $categoryIds = is_array($catParam) ? $catParam : [$catParam];
            $query->whereIn('category_id', $categoryIds);
        }

        $query->orderBy('name');
        $parts = $query->paginate(20)->withQueryString();
        $categories = \App\Models\Category::orderBy('name')->get();

        return view('sticker2.index', compact('parts', 'search', 'category', 'categories', 'template', 'templateId'));
    }

    // ── Generate batch & redirect to Avery preview ───────────────────
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'template'     => 'required|string|in:' . implode(',', AveryTemplateManager::ids()),
            'part_ids'     => 'required|array|min:1',
            'part_ids.*'   => 'integer|exists:parts,id',
            'quantities'   => 'nullable|array',
            'quantities.*' => 'nullable|integer|min:1|max:999',
            'labels'       => 'nullable|array',
            'labels.*'     => 'nullable|string',
            'start_label'   => 'nullable|integer|min:0|max:100000',
            'print_pages'   => 'nullable|array',
            'print_pages.*' => 'nullable|integer|min:1|max:99',
        ]);

        $templateId = $validated['template'];
        $partIds    = $validated['part_ids'];
        $quantities = $validated['quantities'] ?? [];
        $labels      = $validated['labels'] ?? [];
        $printPages  = $validated['print_pages'] ?? [];
        $skipRows    = (int) ($validated['start_label'] ?? 0);
        $batchId     = (string) Str::uuid();

        $template = AveryTemplateManager::get($templateId);
        $columnsPerRow = (int) ($template['columns'] ?? 3);
        $startLabel = $skipRows * $columnsPerRow + 1;

        foreach ($partIds as $partId) {
            $fullLabel = isset($labels[$partId]) ? trim($labels[$partId]) : null;

            Sticker::create([
                'batch_id'       => $batchId,
                'generator'      => 'sticker2',
                'avery_template' => $templateId,
                'part_id'        => (int) $partId,
                'quantity'       => isset($quantities[$partId]) ? (int) $quantities[$partId] : 1,
                'print_page'     => max(1, (int) ($printPages[$partId] ?? 1)),
                'label'          => $fullLabel,
                'generated_by'   => auth()->check() ? auth()->id() : null,
            ]);

            if ($fullLabel) {
                \App\Models\PartStickerDescription::updateOrCreate(
                    ['part_id' => $partId],
                    ['description' => $fullLabel]
                );
            }
        }

        return redirect()->route('sticker2.preview', [
            'batch' => $batchId,
            'start' => $skipRows,
        ]);
    }

    public function updateLayout(Request $request, string $batchId)
    {
        $validated = $request->validate([
            'print_pages'   => 'required|array|min:1',
            'print_pages.*' => 'integer|min:1|max:99',
        ]);

        $stickers = $this->loadSticker2Batch($batchId);
        if ($stickers === null) {
            return redirect()->route('sticker2.home')->with('error', 'Batch not found.');
        }

        foreach ($stickers as $sticker) {
            if (! isset($validated['print_pages'][$sticker->id])) {
                continue;
            }
            $sticker->update([
                'print_page' => (int) $validated['print_pages'][$sticker->id],
            ]);
        }

        return redirect()->route('sticker2.preview', [
            'batch' => $batchId,
            'start' => (int) $request->input('start', 0),
        ]);
    }

    // ── Step 3: Avery sheet preview (print-ready) ─────────────────────
    public function preview(Request $request)
    {
        $batchId = $request->query('batch');
        $skipRows = (int) ($request->query('start', 0));
        $stickers = $this->loadSticker2Batch($batchId);

        if ($redirect = $this->redirectIfStandardStickerBatch($batchId, $stickers)) {
            return $redirect;
        }

        $templateId = $stickers->first()->avery_template;
        $template   = AveryTemplateManager::get($templateId);
        $stickers   = $this->attachQrHtml($stickers, $template);
        $columnsPerRow = (int) ($template['columns'] ?? 3);
        $startLabel = $skipRows * $columnsPerRow + 1;
        $sheets     = $this->buildAverySheets($stickers, $template, $startLabel);
        $maxPrintPage = max(1, (int) $stickers->max('print_page'));
        $generatedAt = $stickers->first()->created_at;
        $generatedBy = $stickers->first()->generatedBy;

        $logoUrl = AveryTemplateManager::labelLogoUrl();

        return view('sticker2.preview', compact(
            'stickers', 'batchId', 'template', 'templateId', 'sheets', 'startLabel', 'skipRows',
            'generatedAt', 'generatedBy', 'logoUrl', 'maxPrintPage'
        ));
    }

    public function history()
    {
        $batches = Sticker::with(['part.category', 'part.partImages', 'generatedBy'])
            ->where('generator', 'sticker2')
            ->whereNotNull('batch_id')
            ->select(
                'batch_id',
                'avery_template',
                DB::raw('MIN(created_at) as generated_at'),
                'generated_by',
                DB::raw('COUNT(*) as parts_count'),
                DB::raw('SUM(quantity) as total_qty')
            )
            ->groupBy('batch_id', 'generated_by', 'avery_template')
            ->orderByDesc('generated_at')
            ->paginate(12);

        $batchDetails = Sticker::with(['part.category', 'part.partImages'])
            ->where('generator', 'sticker2')
            ->whereIn('batch_id', $batches->pluck('batch_id'))
            ->get()
            ->groupBy('batch_id');

        return view('sticker2.history', compact('batches', 'batchDetails'));
    }

    public function regenerate(Request $request, string $batchId)
    {
        $skipRows = (int) ($request->query('start', 0));
        $stickers = $this->loadSticker2Batch($batchId);

        if ($redirect = $this->redirectIfStandardStickerBatch($batchId, $stickers)) {
            return $redirect;
        }

        $templateId = $stickers->first()->avery_template;
        $template   = AveryTemplateManager::get($templateId);
        $stickers   = $this->attachQrHtml($stickers, $template);
        $columnsPerRow = (int) ($template['columns'] ?? 3);
        $startLabel = $skipRows * $columnsPerRow + 1;
        $sheets     = $this->buildAverySheets($stickers, $template, $startLabel);
        $maxPrintPage = max(1, (int) $stickers->max('print_page'));
        $generatedAt = $stickers->first()->created_at;
        $generatedBy = $stickers->first()->generatedBy;

        $logoUrl = AveryTemplateManager::labelLogoUrl();

        return view('sticker2.preview', compact(
            'stickers', 'batchId', 'template', 'templateId', 'sheets', 'startLabel', 'skipRows',
            'generatedAt', 'generatedBy', 'logoUrl', 'maxPrintPage'
        ));
    }

    public function downloadPdf(Request $request, string $batchId)
    {
        $skipRows = (int) ($request->query('start', 0));
        $stickers = $this->loadSticker2Batch($batchId);

        if ($redirect = $this->redirectIfStandardStickerBatch($batchId, $stickers)) {
            return $redirect;
        }

        $templateId = $stickers->first()->avery_template;
        $template   = AveryTemplateManager::get($templateId);

        $stickersWithQr = $this->attachQrHtml($stickers, $template, forPdf: true);
        $columnsPerRow = (int) ($template['columns'] ?? 3);
        $startLabel = $skipRows * $columnsPerRow + 1;
        $sheets = $this->buildAverySheets($stickersWithQr, $template, $startLabel);
        $pdfView = $template['pdf_view'] ?? 'sticker2.pdf.sheet';
        $pdf = Pdf::loadView($pdfView, [
            'stickers'   => $stickersWithQr,
            'template'   => $template,
            'sheets'     => $sheets,
            'templateId' => $templateId,
        ])
            ->setPaper([0, 0, 612, 792])
            ->setOption('margin_top', 0)
            ->setOption('margin_bottom', 0)
            ->setOption('margin_left', 0)
            ->setOption('margin_right', 0)
            ->setOption('dpi', 96)
            ->setOption('defaultFont', 'DejaVu Sans')
            ->setOption('isFontSubsettingEnabled', true)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isPhpEnabled', false);

        $filename = 'avery-' . $templateId . '-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    public function destroyBatch(string $batchId)
    {
        Sticker::where('batch_id', $batchId)->where('generator', 'sticker2')->delete();

        return redirect()->route('sticker2.history')->with('success', 'Batch deleted successfully.');
    }

    /**
     * Single-label worst-case typography sample (20 M title, 40 M subtitle).
     */
    public function typographySample(string $templateId)
    {
        if (! AveryTemplateManager::isValid($templateId)) {
            return redirect()->route('sticker2.home');
        }

        $template = AveryTemplateManager::get($templateId);
        $worst = AveryTemplateManager::worstCaseTexts($template);
        $url = 'https://z2m.us/pn/WORST-CASE';
        $qrSvg = QrCode::format('svg')
            ->size(AveryTemplateManager::qrGeneratePixels($template, false))
            ->margin(1)
            ->errorCorrection('M')
            ->style('dot', 0.99)
            ->generate($url);

        $sticker = (object) [
            'part' => (object) [
                'part_number' => 'MMMM-MMMM',
                'name' => $worst['title'],
                'category' => (object) ['name' => 'CATEGORY'],
            ],
            'label' => $worst['subtitle'],
            'qr_html' => $qrSvg,
        ];

        $slots = [[
            'col' => 0,
            'row' => 0,
            'sticker' => $sticker,
        ]];

        $logoUrl = AveryTemplateManager::labelLogoUrl();
        $layoutKey = ($template['layout'] ?? '') === 'compact' ? 'compact' : 'standard';

        return view('sticker2.typography-sample', compact(
            'template', 'templateId', 'slots', 'logoUrl', 'layoutKey', 'worst'
        ));
    }

    private function loadSticker2Batch(?string $batchId)
    {
        if (! $batchId) {
            return null;
        }

        $stickers = Sticker::with(['part.category', 'part.partImages'])
            ->where('batch_id', $batchId)
            ->where('generator', 'sticker2')
            ->orderBy('print_page')
            ->orderBy('id')
            ->get();

        return $stickers->isEmpty() ? null : $stickers;
    }

    /**
     * Send standard /sticker batches to the original sticker print flow.
     */
    private function redirectIfStandardStickerBatch(?string $batchId, $stickers)
    {
        if ($stickers !== null) {
            return null;
        }

        if ($batchId && Sticker::where('batch_id', $batchId)->where('generator', 'sticker')->exists()) {
            return redirect()->route('sticker.regenerate', $batchId);
        }

        return redirect()->route('sticker2.home')->with('error', 'Batch not found.');
    }

    private function buildAverySheets($stickers, array $template, int $startLabel = 1): array
    {
        $flat  = AveryTemplateManager::flattenByPrintPages($stickers, $template);
        if ($flat === []) {
            return [];
        }

        $skipSlots = max(0, $startLabel - 1);
        if ($skipSlots > 0) {
            $flat = array_merge(array_fill(0, $skipSlots, null), $flat);
        }

        $pages = AveryTemplateManager::paginateForTemplate($flat, $template);
        $sheets = [];

        foreach ($pages as $pageStickers) {
            if ($pageStickers === []) {
                continue;
            }
            $sheets[] = [
                'slots' => AveryTemplateManager::buildSheetSlots($pageStickers, $template),
            ];
        }

        return $sheets;
    }

    private function attachQrHtml($stickers, array $template, bool $forPdf = false)
    {
        $pixels = AveryTemplateManager::qrGeneratePixels($template, $forPdf);

        $style = $forPdf ? 'square' : 'dot';

        return $stickers->map(function ($sticker) use ($pixels, $forPdf, $style) {
            $url = AveryTemplateManager::qrUrlForSticker($sticker);
            $sticker->qr_url = $url;

            $qrSvg = QrCode::format('svg')
                ->size($pixels)
                ->margin(1)
                ->errorCorrection('M')
                // DomPDF-friendly: square modules rasterize reliably
                ->style($style, 0.99)
                ->generate($url);

            if ($forPdf) {
                $sticker->qr_html = AveryTemplateManager::qrPdfDataUri($qrSvg);
            } else {
                $sticker->qr_html = $qrSvg;
            }

            return $sticker;
        });
    }
}
