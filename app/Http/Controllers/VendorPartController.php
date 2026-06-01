<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\PartVendor;
use App\Models\User;
use App\Models\Vendor;
use App\Notifications\VendorPartSubmittedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorPartController extends Controller
{
    public function create()
    {
        $parts = Part::published()->orderBy('name')->get();
        
        // Get vendor for the logged-in user
        $user = Auth::user();
        $vendor = null;
        
        // If user has vendor_id, get that vendor
        if ($user->vendor_id) {
            $vendor = Vendor::find($user->vendor_id);
        } else {
            // If no vendor_id, try to find vendor by user's company_name
            if ($user->company_name) {
                $vendor = Vendor::where('name', $user->company_name)->first();
                
                // If vendor doesn't exist, create it
                if (!$vendor) {
                    $vendor = Vendor::create([
                        'name' => $user->company_name,
                        'slug' => \Illuminate\Support\Str::slug($user->company_name),
                        'brand_name' => $user->brand_name,
                        'website' => $user->website,
                        'contact_email' => $user->contact_email,
                        'contact_phone' => $user->contact_phone,
                        'city' => $user->city,
                        'country' => $user->country,
                        'is_verified' => false,
                        'is_active' => true,
                    ]);
                    
                    // Link vendor to user
                    $user->vendor_id = $vendor->id;
                    $user->save();
                }
            }
        }
        
        // If still no vendor, get all vendors (fallback for admin)
        if (!$vendor) {
            $vendors = Vendor::orderBy('name')->get();
        } else {
            $vendors = collect([$vendor]);
        }

        return view('vendor-parts.create', compact('parts', 'vendors', 'vendor'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $isVendorOnly = $user->hasRole('vendor') && !$user->hasRole('admin');

        $rules = [
            'part_id' => 'required|exists:parts,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'product_url' => 'nullable|url|max:500',
        ];
        if (!$isVendorOnly) {
            $rules['vendor_part_number'] = 'nullable|string|max:255';
            $rules['price'] = 'nullable|numeric|min:0';
            $rules['currency'] = 'nullable|string|max:3';
            $rules['moq'] = 'nullable|string|max:255';
            $rules['stock'] = 'nullable|string|max:255';
            $rules['condition'] = 'nullable|string|in:new,refurbished,oem';
            $rules['lead_time'] = 'nullable|integer|min:0';
            $rules['region'] = 'nullable|string|max:255';
            $rules['warranty'] = 'nullable|string|max:255';
            $rules['remarks'] = 'nullable|string';
        }
        $validated = $request->validate($rules);

        if (empty($validated['vendor_id'])) {
            $validated['vendor_id'] = $user->vendor_id;
        }
        if (!$validated['vendor_id']) {
            return redirect()->back()->withInput()->withErrors(['vendor_id' => 'Vendor identification is required.']);
        }

        $part = Part::findOrFail($validated['part_id']);
        $validated['vendor_part_number'] = $part->part_number;

        if ($part->status !== 'published') {
            return redirect()->back()->withInput()->withErrors(['part_id' => 'You can only add listings for approved parts.']);
        }

        if ($isVendorOnly && $user->vendor_id && $validated['vendor_id'] != $user->vendor_id) {
            return redirect()->back()->withInput()->withErrors(['vendor_id' => 'You can only submit listings for your own vendor account.']);
        }

        $existing = PartVendor::where('part_id', $validated['part_id'])
            ->where('vendor_id', $validated['vendor_id'])
            ->exists();
        if ($existing) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['part_id' => 'You already have a listing for this part. Please edit your existing listing instead.']);
        }

        $vendorModel = Vendor::find($validated['vendor_id']);

        $createData = [
            'part_id' => $validated['part_id'],
            'vendor_id' => $validated['vendor_id'],
            'vendor_company_name' => $vendorModel?->name,
            'vendor_part_number' => $validated['vendor_part_number'],
            'product_url' => $validated['product_url'] ?? null,
            'status' => 'pending',
            'submitted_by' => $user->id,
            'submitted_at' => now(),
            'is_active' => true,
        ];
        if (!$isVendorOnly) {
            $createData['price'] = $validated['price'] ?? null;
            $createData['currency'] = $validated['currency'] ?? 'INR';
            $createData['moq'] = $validated['moq'] ?? null;
            $createData['stock'] = $validated['stock'] ?? null;
            $createData['condition'] = $validated['condition'] ?? 'new';
            $createData['lead_time'] = $validated['lead_time'] ?? null;
            $createData['region'] = $validated['region'] ?? null;
            $createData['warranty'] = $validated['warranty'] ?? null;
            $createData['remarks'] = $validated['remarks'] ?? null;
        }

        $partVendor = PartVendor::create($createData);

        $partVendor->load(['part', 'submittedBy']);
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new VendorPartSubmittedNotification($partVendor));
        }

        // Update user vendor_id if needed
        if ($user->hasRole('vendor') && !$user->vendor_id) {
            $user->vendor_id = $validated['vendor_id'];
            $user->save();
        }

        return redirect()->route('vendor.dashboard')->with('success', 'Vendor listing submitted successfully and is pending admin approval.');
    }

    public function edit(PartVendor $vendorPart)
    {
        $user = Auth::user();
        
        // Ensure ability to edit
        if (!$user->hasRole('admin')) {
            if ($vendorPart->submitted_by !== $user->id) {
                abort(403, 'You can only edit your own vendor listings.');
            }
            if ($user->vendor_id && $vendorPart->vendor_id !== $user->vendor_id) {
                abort(403, 'You can only edit listings for your own vendor account.');
            }
        }

        $parts = Part::published()->orderBy('name')->get();
        
        $vendor = null;
        if ($user->vendor_id) {
            $vendor = Vendor::find($user->vendor_id);
        }
        
        if (!$vendor) {
            $vendors = Vendor::orderBy('name')->get();
        } else {
            $vendors = collect([$vendor]);
        }

        return view('vendor-parts.edit', compact('vendorPart', 'parts', 'vendors', 'vendor'));
    }

    public function update(Request $request, PartVendor $vendorPart)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            if ($vendorPart->submitted_by !== $user->id) {
                abort(403, 'You can only edit your own vendor listings.');
            }
            if ($user->vendor_id && $vendorPart->vendor_id !== $user->vendor_id) {
                abort(403, 'You can only edit listings for your own vendor account.');
            }
        }

        $isVendorOnly = $user->hasRole('vendor') && !$user->hasRole('admin');

        $rules = [
            'part_id' => 'required|exists:parts,id',
            'vendor_id' => 'nullable|exists:vendors,id',
            'product_url' => 'nullable|url|max:500',
        ];
        if (!$isVendorOnly) {
            $rules['vendor_part_number'] = 'nullable|string|max:255';
            $rules['price'] = 'nullable|numeric|min:0';
            $rules['currency'] = 'nullable|string|max:3';
            $rules['moq'] = 'nullable|string|max:255';
            $rules['stock'] = 'nullable|string|max:255';
            $rules['condition'] = 'nullable|string|in:new,refurbished,oem';
            $rules['lead_time'] = 'nullable|integer|min:0';
            $rules['region'] = 'nullable|string|max:255';
            $rules['warranty'] = 'nullable|string|max:255';
            $rules['remarks'] = 'nullable|string';
        }
        $validated = $request->validate($rules);

        if (empty($validated['vendor_id'])) {
            $validated['vendor_id'] = $user->vendor_id ?? $vendorPart->vendor_id;
        }

        $part = Part::findOrFail($validated['part_id']);
        $validated['vendor_part_number'] = $part->part_number;

        if ($part->status !== 'published') {
            return redirect()->back()->withInput()->withErrors(['part_id' => 'You can only link listings to approved parts.']);
        }

        if ($isVendorOnly && $user->vendor_id && $validated['vendor_id'] != $user->vendor_id) {
            return redirect()->back()->withInput()->withErrors(['vendor_id' => 'You can only update listings for your own vendor account.']);
        }

        $existing = PartVendor::where('part_id', $validated['part_id'])
            ->where('vendor_id', $validated['vendor_id'])
            ->where('id', '!=', $vendorPart->id)
            ->exists();
        if ($existing) {
            return redirect()->back()->withInput()->withErrors(['part_id' => 'You already have a listing for this part.']);
        }

        $vendorModel = Vendor::find($validated['vendor_id']);

        $updateData = [
            'part_id' => $validated['part_id'],
            'vendor_id' => $validated['vendor_id'],
            'vendor_company_name' => $vendorModel?->name,
            'vendor_part_number' => $validated['vendor_part_number'],
            'product_url' => $validated['product_url'] ?? null,
        ];
        if (!$isVendorOnly) {
            $updateData['price'] = $validated['price'] ?? null;
            $updateData['currency'] = $validated['currency'] ?? 'INR';
            $updateData['moq'] = $validated['moq'] ?? null;
            $updateData['stock'] = $validated['stock'] ?? null;
            $updateData['condition'] = $validated['condition'] ?? 'new';
            $updateData['lead_time'] = $validated['lead_time'] ?? null;
            $updateData['region'] = $validated['region'] ?? null;
            $updateData['warranty'] = $validated['warranty'] ?? null;
            $updateData['remarks'] = $validated['remarks'] ?? null;
        }

        if ($vendorPart->status === 'pending' && $vendorPart->notes) {
            $updateData['notes'] = null;
        }

        $vendorPart->update($updateData);

        return redirect()->route('vendor.dashboard')->with('success', 'Vendor listing updated successfully.');
    }

    public function toggleActive(PartVendor $vendorPart)
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            if ($vendorPart->submitted_by !== $user->id) {
                abort(403, 'You can only manage your own vendor listings.');
            }
            if ($user->vendor_id && $vendorPart->vendor_id !== $user->vendor_id) {
                abort(403, 'You can only manage listings for your own vendor account.');
            }
        }

        $vendorPart->is_active = !$vendorPart->is_active;
        $vendorPart->save();

        $status = $vendorPart->is_active ? 'enabled' : 'disabled';
        return redirect()->back()->with('success', "Vendor listing {$status} successfully.");
    }

    public function destroy(PartVendor $vendorPart)
    {
        $user = Auth::user();
        
        if (!$user->hasRole('admin')) {
            if ($vendorPart->submitted_by !== $user->id) {
                abort(403, 'You can only delete your own vendor listings.');
            }
            if ($user->vendor_id && $vendorPart->vendor_id !== $user->vendor_id) {
                abort(403, 'You can only delete listings for your own vendor account.');
            }
        }

        try {
            $vendorPart->delete();
            return redirect()->back()->with('success', 'Vendor listing deleted successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting vendor part: ' . $e->getMessage(), [
                'vendor_part_id' => $vendorPart->id,
                'user_id' => Auth::id(),
                'exception' => $e->getTraceAsString()
            ]);

            return redirect()->route('vendor.dashboard')->with('error', 'Failed to delete vendor listing. Please try again.');
        }
    }
}

