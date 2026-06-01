<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Sticker;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use BaconQrCode\Encoder\Encoder;
use BaconQrCode\Common\ErrorCorrectionLevel;

class StickerController extends Controller
{
    // ── Parts selection page ─────────────────────────────────────────
    public function index(Request $request)
    {
        $search   = trim($request->get('q', ''));
        $category = $request->get('category', '');

        $query = Part::published()
            ->with(['category', 'partImages', 'stickerDescription']);

        // Search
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

        // Category filter (allow both single value or array for robustness)
        if ($catParam = $request->get('category') ?: $request->get('categories')) {
            $categoryIds = is_array($catParam) ? $catParam : [$catParam];
            $query->whereIn('category_id', $categoryIds);
        }

        $query->orderBy('name');

        $parts = $query->paginate(20)->withQueryString();

        $categories = \App\Models\Category::orderBy('name')->get();

        return view('sticker.index', compact('parts', 'search', 'category', 'categories'));
    }

    // ── Generate stickers & show print view ─────────────────────────
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'part_ids'     => 'required|array|min:1',
            'part_ids.*'   => 'integer|exists:parts,id',
            'quantities'   => 'nullable|array',
            'quantities.*' => 'nullable|integer|min:1|max:99',
            'labels'       => 'nullable|array',
            'labels.*'     => 'nullable|string',
        ]);

        $partIds    = $validated['part_ids'];
        $quantities = $validated['quantities'] ?? [];
        $labels     = $validated['labels'] ?? [];
        $batchId    = (string) Str::uuid();

        foreach ($partIds as $partId) {
            $fullLabel = isset($labels[$partId]) ? trim($labels[$partId]) : null;

            // Save for specific sticker record (history)
            // No longer truncating, as the column is now TEXT
            Sticker::create([
                'batch_id'     => $batchId,
                'part_id'      => (int) $partId,
                'quantity'     => isset($quantities[$partId]) ? (int) $quantities[$partId] : 1,
                'label'        => $fullLabel,
                'generated_by' => auth()->check() ? auth()->id() : null,
            ]);

            // Persist the full version as the preferred default description for this part's stickers
            if ($fullLabel) {
                \App\Models\PartStickerDescription::updateOrCreate(
                    ['part_id' => $partId],
                    ['description' => $fullLabel]
                );
            }
        }

        return redirect()->route('sticker.print', ['batch' => $batchId]);
    }

    // ── Print view for a batch ───────────────────────────────────────
    public function print(Request $request)
    {
        $batchId = $request->query('batch');

        $stickers = Sticker::with(['part.category', 'part.partImages'])
            ->where('batch_id', $batchId)
            ->get();

        if ($stickers->isEmpty()) {
            return redirect()->route('sticker.index')->with('error', 'Batch not found.');
        }

        if ($this->isSticker2Batch($stickers)) {
            return redirect()->route('sticker2.preview', ['batch' => $batchId]);
        }

        $stickers = $this->attachQrHtml($stickers);
        $generatedAt = $stickers->first()->created_at;
        $generatedBy = $stickers->first()->generatedBy;

        return view('sticker.print', compact('stickers', 'batchId', 'generatedAt', 'generatedBy'));
    }

    // ── History page (standard stickers only — not Avery /sticker2) ──
    public function history()
    {
        // Group by batch_id — exclude legacy rows without a batch_id
        $batches = Sticker::with(['part.category', 'part.partImages', 'generatedBy'])
            ->where('generator', 'sticker')
            ->whereNotNull('batch_id')
            ->select('batch_id', DB::raw('MIN(created_at) as generated_at'),
                     'generated_by', DB::raw('COUNT(*) as parts_count'),
                     DB::raw('SUM(quantity) as total_qty'))
            ->groupBy('batch_id', 'generated_by')
            ->orderByDesc('generated_at')
            ->paginate(12);

        // Load all stickers per batch for preview
        $batchDetails = Sticker::with(['part.category', 'part.partImages'])
            ->where('generator', 'sticker')
            ->whereIn('batch_id', $batches->pluck('batch_id'))
            ->get()
            ->groupBy('batch_id');

        return view('sticker.history', compact('batches', 'batchDetails'));
    }

    // ── Regenerate a batch (show print view again) ───────────────────
    public function regenerate(string $batchId)
    {
        $stickers = Sticker::with(['part.category', 'part.partImages'])
            ->where('batch_id', $batchId)
            ->get();

        if ($stickers->isEmpty()) {
            return redirect()->route('sticker.history')->with('error', 'Batch not found.');
        }

        if ($this->isSticker2Batch($stickers)) {
            return redirect()->route('sticker2.regenerate', $batchId);
        }

        $stickers = $this->attachQrHtml($stickers);
        $generatedAt = $stickers->first()->created_at;
        $generatedBy = $stickers->first()->generatedBy;

        return view('sticker.print', compact('stickers', 'batchId', 'generatedAt', 'generatedBy'));
    }

    // ── Download batch as PDF ────────────────────────────────────────
    public function downloadPdf(string $batchId)
    {
        $stickers = Sticker::with(['part.category'])
            ->where('batch_id', $batchId)
            ->get();

        if ($stickers->isEmpty()) {
            return redirect()->route('sticker.history')->with('error', 'Batch not found.');
        }

        if ($this->isSticker2Batch($stickers)) {
            return redirect()->route('sticker2.download', $batchId);
        }

        // Pre-generate QR as inline SVG (rounded modules — renders in dompdf, no GD/Imagick needed)
        $stickersWithQr = $stickers->map(function ($sticker) {
            $url = $sticker->part
                ? 'https://z2m.us/pn/' . $sticker->part->part_number
                : url('/sticker');

            // Generate as Base64 SVG because Imagick/PNG is not available
            $qrData = QrCode::format('svg')->size(113)->margin(1)->style('dot', 0.99)->generate($url);
            $sticker->qr_html = 'data:image/svg+xml;base64,' . base64_encode($qrData);
            return $sticker;
        });

        $pdf = Pdf::loadView('sticker.pdf', ['stickers' => $stickersWithQr])
            ->setPaper('letter')
            ->setOption('margin_top',    10)
            ->setOption('margin_bottom', 10)
            ->setOption('margin_left',   10)
            ->setOption('margin_right',  10)
            ->setOption('dpi', 96);

        $filename = 'stickers-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }

    // ── Delete entire batch ──────────────────────────────────────────
    public function destroyBatch(string $batchId)
    {
        if (Sticker::where('batch_id', $batchId)->where('generator', 'sticker2')->exists()) {
            return redirect()->route('sticker.history')
                ->with('error', 'This batch belongs to Avery Label Printing. Delete it from /sticker2 history.');
        }

        Sticker::where('batch_id', $batchId)->where('generator', 'sticker')->delete();

        return redirect()->route('sticker.history')->with('success', 'Batch deleted successfully.');
    }

    // ── Delete single sticker record ────────────────────────────────
    public function destroy(Sticker $sticker)
    {
        $sticker->delete();

        return redirect()->route('sticker.history')->with('success', 'Sticker record deleted.');
    }

    private function isSticker2Batch($stickers): bool
    {
        return $stickers->first()?->generator === 'sticker2';
    }

    // ── Attach QR HTML to each sticker in a collection ──────────────
    private function attachQrHtml($stickers)
    {
        return $stickers->map(function ($sticker) {
            $url = $sticker->part
                ? 'https://z2m.us/pn/' . $sticker->part->part_number
                : url('/sticker');
            
            // Standard SVG for web preview (usually works fine)
            $sticker->qr_html = QrCode::size(113)->margin(1)->style('dot', 0.99)->generate($url);
            return $sticker;
        });
    }


}
