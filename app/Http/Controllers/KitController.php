<?php

namespace App\Http\Controllers;

use App\Models\Kit;
use App\Models\Part;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KitController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['publicIndex', 'publicShow']);
        $this->middleware('role:admin')->except(['publicIndex', 'publicShow']);
    }

    // ─── Admin: list all kits ─────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Kit::with(['creator', 'parts'])->latest();

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $kits = $query->paginate(15);

        $stats = [
            'total'     => Kit::count(),
            'draft'     => Kit::draft()->count(),
            'pending'   => Kit::pending()->count(),
            'published' => Kit::published()->count(),
        ];

        return view('admin.kits.index', compact('kits', 'stats'));
    }

    // ─── Admin: create form ───────────────────────────────────────────────────

    public function create()
    {
        $parts = Part::published()->with(['category', 'partImages'])->orderBy('name')->get();
        return view('admin.kits.create', compact('parts'));
    }

    // ─── Admin: store new kit ─────────────────────────────────────────────────

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string|max:2000',
            'part_ids'       => 'required|array|min:1',
            'part_ids.*'     => 'exists:parts,id',
            'quantities'     => 'nullable|array',
            'quantities.*'   => 'integer|min:1|max:9999',
        ]);

        $kit = Kit::create([
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
            'status'      => 'draft',
            'created_by'  => Auth::id(),
        ]);

        $quantities = $validated['quantities'] ?? [];
        $sync = [];
        foreach (array_values($validated['part_ids']) as $order => $partId) {
            $sync[$partId] = [
                'sort_order' => $order,
                'quantity'   => max(1, (int) ($quantities[$partId] ?? 1)),
            ];
        }
        $kit->parts()->sync($sync);

        return redirect()->route('admin.kits.review', $kit)
            ->with('success', 'Kit created successfully. You can now approve or reject it.');
    }

    // ─── Admin: edit form ─────────────────────────────────────────────────────

    public function edit(Kit $kit)
    {
        $kit->load('parts');
        $parts              = Part::published()->with(['category', 'partImages'])->orderBy('name')->get();
        $selectedPartIds    = $kit->parts->pluck('id')->toArray();
        // Map part_id => quantity for pre-populating the quantity inputs
        $selectedQuantities = $kit->parts->pluck('pivot.quantity', 'id')->toArray();

        return view('admin.kits.edit', compact('kit', 'parts', 'selectedPartIds', 'selectedQuantities'));
    }

    // ─── Admin: update kit ────────────────────────────────────────────────────

    public function update(Request $request, Kit $kit)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'nullable|string|max:2000',
            'part_ids'       => 'required|array|min:1',
            'part_ids.*'     => 'exists:parts,id',
            'quantities'     => 'nullable|array',
            'quantities.*'   => 'integer|min:1|max:9999',
        ]);

        $data = [
            'name'        => $validated['name'],
            'description' => $validated['description'] ?? null,
        ];
        if ($kit->name !== $validated['name']) {
            $data['slug'] = Kit::generateUniqueSlug($validated['name']);
        }

        $kit->update($data);

        $quantities = $validated['quantities'] ?? [];
        $sync = [];
        foreach (array_values($validated['part_ids']) as $order => $partId) {
            $sync[$partId] = [
                'sort_order' => $order,
                'quantity'   => max(1, (int) ($quantities[$partId] ?? 1)),
            ];
        }
        $kit->parts()->sync($sync);

        return redirect()->route('admin.kits.review', $kit)
            ->with('success', 'Kit updated successfully.');
    }

    // ─── Admin: review/detail page ────────────────────────────────────────────

    public function review(Kit $kit)
    {
        $kit->load([
            'parts.category',
            'parts.manufacturer',
            'parts.partImages',
            'parts.partVendors.vendor',
            'creator',
            'approver',
            'reApprover',
            'reRejector',
        ]);
        return view('admin.kits.review', compact('kit'));
    }

    // ─── Admin: approve ───────────────────────────────────────────────────────

    public function approve(Kit $kit)
    {
        $kit->update([
            'status'          => 'published',
            'approved_at'     => now(),
            'approved_by'     => Auth::id(),
            'published_at'    => now(),
            'rejected_at'     => null,
            'rejection_reason' => null,
        ]);

        return redirect()->route('admin.kits.review', $kit)
            ->with('success', 'Kit approved and published.');
    }

    // ─── Admin: reject ────────────────────────────────────────────────────────

    public function reject(Request $request, Kit $kit)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $kit->update([
            'status'           => 'draft',
            'rejected_at'      => now(),
            'rejection_reason' => $validated['rejection_reason'],
            'approved_at'      => null,
            'approved_by'      => null,
        ]);

        return redirect()->route('admin.kits.review', $kit)
            ->with('success', 'Kit rejected.');
    }

    // ─── Admin: re-approve ────────────────────────────────────────────────────

    public function reApprove(Kit $kit)
    {
        $kit->update([
            'status'               => 'published',
            're_approved_at'       => now(),
            're_approved_by'       => Auth::id(),
            're_rejected_at'       => null,
            're_rejected_by'       => null,
            're_rejection_reason'  => null,
            'published_at'         => now(),
        ]);

        return redirect()->route('admin.kits.review', $kit)
            ->with('success', 'Kit re-approved and published.');
    }

    // ─── Admin: re-reject ─────────────────────────────────────────────────────

    public function reReject(Request $request, Kit $kit)
    {
        $validated = $request->validate([
            're_rejection_reason' => 'required|string|max:1000',
        ]);

        $kit->update([
            'status'              => 'draft',
            're_rejected_at'      => now(),
            're_rejected_by'      => Auth::id(),
            're_rejection_reason' => $validated['re_rejection_reason'],
        ]);

        return redirect()->route('admin.kits.review', $kit)
            ->with('success', 'Kit re-rejected.');
    }

    // ─── Admin: delete ────────────────────────────────────────────────────────

    public function destroy(Kit $kit)
    {
        $kit->delete();

        return redirect()->route('admin.kits.index')
            ->with('success', 'Kit deleted successfully.');
    }

    // ─── User-facing: list published kits ────────────────────────────────────

    public function publicIndex(Request $request)
    {
        $query = Kit::published()->with(['parts.category', 'parts.partImages'])->latest('published_at');

        if ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $kits = $query->paginate(12);

        return view('kits.index', compact('kits'));
    }

    // ─── User-facing: show a published kit ───────────────────────────────────

    public function publicShow(Kit $kit)
    {
        if ($kit->status !== 'published') {
            abort(404);
        }

        $kit->load(['parts.category', 'parts.partImages', 'parts.manufacturer', 'parts.partVendors.vendor']);

        return view('kits.show', compact('kit'));
    }
}
