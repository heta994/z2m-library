<?php

namespace App\Http\Controllers;

use App\Models\PartVendor;
use App\Models\PartDismissal;
use App\Models\VendorPartDismissal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Access controlled by route middleware allow.vendor.dashboard (allows pending vendor requests)
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();

        // Popup shows on every visit while request is pending (no role yet). After admin approves, user gets role and popup no longer shows.
        $approvalPending = !$user->hasRole('vendor') && !$user->hasRole('admin') && $user->hasPendingRoleRequest('vendor');

        // Get filter from request (all, approved, rejected, pending)
        $filter = $request->query('filter', 'all');
        
        // Get parts submitted to the library by this user
        $myPartsQuery = \App\Models\Part::where('created_by', $user->id)
            ->with(['category', 'manufacturer', 'partImages']);
            
        // Get vendor parts (listings) submitted by this user OR for their vendor account
        $vendorPartsQuery = PartVendor::where(function($query) use ($user) {
            $query->where('submitted_by', $user->id);
            
            // Also include vendor parts for the vendor linked to this user
            if ($user->vendor_id) {
                $query->orWhere('vendor_id', $user->vendor_id);
            }
        });
        
        // Apply filter based on request
        switch ($filter) {
            case 'approved':
                $vendorPartsQuery->where('status', 'approved');
                break;
            case 'rejected':
                $vendorPartsQuery->where('status', 'pending')
                    ->whereNotNull('notes');
                break;
            case 'pending':
                $vendorPartsQuery->where('status', 'pending')
                    ->whereNull('notes');
                break;
            case 'all':
            default:
                // Show all vendor parts
                break;
        }

        // Apply search filter if provided
        if ($search = $request->query('q')) {
            $terms = explode(' ', $search);
            
            $myPartsQuery->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    if (empty(trim($term))) continue;
                    $query->where(function ($q) use ($term) {
                        $q->where('name', 'like', "%{$term}%")
                          ->orWhere('part_number', 'like', "%{$term}%")
                          ->orWhere('sku', 'like', "%{$term}%");
                    });
                }
            })->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);

            $vendorPartsQuery->where(function ($query) use ($terms) {
                foreach ($terms as $term) {
                    if (empty(trim($term))) continue;
                    $query->where(function ($q) use ($term) {
                        $q->where('vendor_part_number', 'like', "%{$term}%")
                          ->orWhere('vendor_sku', 'like', "%{$term}%")
                          ->orWhereHas('part', function ($sq) use ($term) {
                              $sq->where('name', 'like', "%{$term}%")
                                ->orWhere('part_number', 'like', "%{$term}%");
                          });
                    });
                }
            });

            if ($search) {
                // Join parts to allow ordering by parts.name matches
                $vendorPartsQuery->join('parts', 'part_vendors.part_id', '=', 'parts.id')
                    ->select('part_vendors.*')
                    ->orderByRaw("CASE WHEN parts.name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
            }
        }
        
        // For vendors (not admin), ensure they only see their own listings
        if ($user->hasRole('vendor') && !$user->hasRole('admin')) {
            // Already filtered above by submitted_by or vendor_id
        }
        
        $vendorParts = $vendorPartsQuery
            ->with(['part.category', 'part.manufacturer', 'part.partImages', 'part.reApprover', 'part.reRejector', 'vendor', 'approver'])
            ->orderByDesc('submitted_at')
            ->get();

        // Submissions to the library (parts)
        $myParts = $myPartsQuery->orderByDesc('submitted_at')->get();

        // Get dismissed rejection messages for vendor parts
        $vendorPartIds = $vendorParts->pluck('id')->toArray();
        $dismissedVendorRejections = [];
        if (!empty($vendorPartIds)) {
            $dismissedVendorRejections = VendorPartDismissal::where('user_id', $user->id)
                ->whereIn('vendor_part_id', $vendorPartIds)
                ->get()
                ->groupBy('vendor_part_id')
                ->map(function ($group) {
                    return $group->pluck('dismissal_type')->toArray();
                })
                ->toArray();
        }

        // Get dismissed rejection messages for parts (for part-level rejections)
        $partIds = $vendorParts->pluck('part_id')->filter()->unique()->toArray();
        $dismissedRejections = [];
        if (!empty($partIds)) {
            $dismissedRejections = PartDismissal::where('user_id', $user->id)
                ->whereIn('part_id', $partIds)
                ->get()
                ->groupBy('part_id')
                ->map(function ($group) {
                    return $group->pluck('dismissal_type')->toArray();
                })
                ->toArray();
        }

        // Calculate stats - include both library parts and vendor listings
    $allVendorPartsQuery = PartVendor::where(function($query) use ($user) {
        $query->where('submitted_by', $user->id);
        if ($user->vendor_id) {
            $query->orWhere('vendor_id', $user->vendor_id);
        }
    });
    $allVendorParts = $allVendorPartsQuery->get();

    $allMyParts = \App\Models\Part::where('created_by', $user->id)->get();
    
    // Get all published parts that this vendor has NOT yet listed
    // This addresses the "New Vendor -> All active parts visible" requirement
    $listedPartIds = $allVendorParts->pluck('part_id')->filter()->unique()->toArray();
    $availableParts = \App\Models\Part::published()
        ->whereNotIn('id', $listedPartIds)
        ->with(['category', 'manufacturer', 'partImages'])
        ->orderByDesc('published_at')
        ->get();

    $stats = [
        'total' => $allVendorParts->count() + $allMyParts->count(),
        'available_to_list' => $availableParts->count(),
        'pending_listings' => $allVendorParts->where('status', 'pending')->whereNull('notes')->count(),
        'pending_parts' => $allMyParts->where('status', 'pending')->count(),
        'approved_listings' => $allVendorParts->where('status', 'approved')->count(),
        'approved_parts' => $allMyParts->where('status', 'published')->count(),
        'rejected_listings' => $allVendorParts->where('status', 'pending')->whereNotNull('notes')->count(),
        'rejected_parts' => $allMyParts->where('status', 'draft')->count(),
        'pending' => 0,
        'approved' => 0,
        'rejected' => 0,
    ];

    $stats['pending'] = $stats['pending_listings'] + $stats['pending_parts'];
    $stats['approved'] = $stats['approved_listings'] + $stats['approved_parts'];
    $stats['rejected'] = $stats['rejected_listings'] + $stats['rejected_parts'];

    return view('vendor.dashboard', compact(
        'user', 
        'vendorParts', 
        'myParts', 
        'filter', 
        'stats', 
        'dismissedRejections', 
        'dismissedVendorRejections',
        'availableParts',
        'approvalPending'
    ));
    }

    public function dismissRejection(Request $request, \App\Models\Part $part)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'dismissal_type' => 'required|in:rejection_reason,re_rejection_reason',
        ]);

        // Check if already dismissed
        $existing = PartDismissal::where('user_id', $user->id)
            ->where('part_id', $part->id)
            ->where('dismissal_type', $validated['dismissal_type'])
            ->first();

        if (!$existing) {
            PartDismissal::create([
                'user_id' => $user->id,
                'part_id' => $part->id,
                'dismissal_type' => $validated['dismissal_type'],
                'dismissed_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function dismissVendorPartRejection(Request $request, PartVendor $vendorPart)
    {
        $user = Auth::user();
        
        // Ensure the user owns this vendor part
        if ($vendorPart->submitted_by !== $user->id && 
            ($user->vendor_id !== $vendorPart->vendor_id) && 
            !$user->hasRole('admin')) {
            abort(403, 'You do not have permission to dismiss this rejection.');
        }

        $validated = $request->validate([
            'dismissal_type' => 'required|in:rejection_reason,re_rejection_reason',
        ]);

        // Check if already dismissed
        $existing = VendorPartDismissal::where('user_id', $user->id)
            ->where('vendor_part_id', $vendorPart->id)
            ->where('dismissal_type', $validated['dismissal_type'])
            ->first();

        if (!$existing) {
            VendorPartDismissal::create([
                'user_id' => $user->id,
                'vendor_part_id' => $vendorPart->id,
                'dismissal_type' => $validated['dismissal_type'],
                'dismissed_at' => now(),
            ]);
        }

        return response()->json(['success' => true]);
    }

    public function markNotificationsRead(Request $request)
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    }

    public function library(Request $request)
    {
        $user = Auth::user();

        // Get listed part IDs to exclude them from the library
        $listedPartIds = PartVendor::where(function($query) use ($user) {
                $query->where('submitted_by', $user->id);
                if ($user->vendor_id) {
                    $query->orWhere('vendor_id', $user->vendor_id);
                }
            })
            ->pluck('part_id')
            ->filter()
            ->unique()
            ->toArray();

        $query = \App\Models\Part::published()
            ->whereNotIn('id', $listedPartIds)
            ->with(['category', 'manufacturer', 'partImages'])
            ->orderByDesc('published_at');

        // Apply search if provided
        if ($search = $request->query('q')) {
            $terms = explode(' ', $search);
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    if (empty(trim($term))) continue;
                    $q->where(function ($sq) use ($term) {
                        $sq->where('name', 'like', "%{$term}%")
                          ->orWhere('part_number', 'like', "%{$term}%");
                    });
                }
            })->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }

        $availableParts = $query->paginate(24);
        $totalAvailable = \App\Models\Part::published()->whereNotIn('id', $listedPartIds)->count();

        return view('vendor.library', compact('availableParts', 'totalAvailable'));
    }
}

