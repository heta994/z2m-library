<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\PartVendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MySubmissionsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        // Get all parts submitted by this user
        $partsQuery = Part::where('created_by', $user->id)
            ->with(['category', 'manufacturer', 'tags', 'partImages']);
            
        // Apply search filter if provided
        if ($search = request('q')) {
            $partsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }
            
        $parts = $partsQuery->orderByDesc('submitted_at')->paginate(20)->withQueryString();

        // Get all vendor parts submitted by this user (if vendor)
        $vendorParts = [];
        if ($user->hasRole('vendor')) {
            $vendorPartsQuery = PartVendor::where('submitted_by', $user->id)
                ->with(['part', 'vendor']);

            // Apply search filter if provided
            if ($search = request('q')) {
                $vendorPartsQuery->where(function ($query) use ($search) {
                    $query->whereHas('part', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('vendor', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('vendor_part_number', 'like', "%{$search}%");
                });
                
                // Join parts to order by related part name priority
                $vendorPartsQuery->join('parts', 'part_vendors.part_id', '=', 'parts.id')
                    ->select('part_vendors.*')
                    ->orderByRaw("CASE WHEN parts.name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
            }

            $vendorParts = $vendorPartsQuery->orderByDesc('submitted_at')->paginate(20)->withQueryString();
        } else {
            $vendorParts = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 20);
        }

        return view('my-submissions.index', compact('parts', 'vendorParts'));
    }
}

