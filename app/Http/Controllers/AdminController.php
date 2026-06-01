<?php

namespace App\Http\Controllers;

use App\Mail\NewPartApprovedVendorMail;
use App\Mail\PartApprovedMail;
use App\Mail\PartCreatedFromSuggestionMail;
use App\Mail\PartUpdatedFromFeedbackMail;
use App\Mail\BecomeReviewerInviteMail;
use App\Mail\RoleApprovedMail;
use App\Mail\VendorPartApprovedMail;
use App\Notifications\NewPartApprovedVendorNotification;
use App\Notifications\PartApprovedNotification;
use App\Notifications\PartRejectedNotification;
use App\Notifications\VendorPartApprovedNotification;
use App\Notifications\VendorPartRejectedNotification;
use App\Models\Category;
use App\Models\Kit;
use App\Models\Part;
use App\Models\PartFeedback;
use App\Models\PartVendor;
use App\Models\RoleRequest;
use App\Models\Suggestion;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['contributorsShow']);
        $this->middleware('role:admin')->except(['contributorsShow']);
    }

    public function dashboard(Request $request)
    {
        $stats = [
            'total_parts' => Part::count(),
            'pending_parts' => Part::pending()->count(),
            'published_parts' => Part::published()->count(),
            'draft_parts' => Part::draft()->count(),
            'rejected_parts' => Part::where(function($query) {
                $query->where(function($q) {
                    $q->where('status', 'draft')
                      ->whereNotNull('rejected_at');
                })->orWhere(function($q) {
                    $q->where('status', 'draft')
                      ->whereNotNull('re_rejected_at');
                });
            })->count(),
            'total_vendor_parts' => PartVendor::count(),
            'pending_vendor_parts' => PartVendor::where('status', 'pending')->count(),
            'approved_vendor_parts' => PartVendor::where('status', 'approved')->count(),
            'vendors' => Vendor::count(),
            'categories' => Category::count(),
            // Kits
            'total_kits'     => Kit::count(),
            'published_kits' => Kit::published()->count(),
            'draft_kits'     => Kit::draft()->count(),
        ];

        $searchQuery = $request->query('q');
        $searchParts = collect();
        $searchVendorParts = collect();

        if ($searchQuery && strlen(trim($searchQuery)) >= 2) {
            $term = trim($searchQuery);
            $searchParts = Part::with(['category', 'manufacturer', 'partImages'])
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', "%{$term}%")
                        ->orWhere('part_number', 'like', "%{$term}%")
                        ->orWhere('sku', 'like', "%{$term}%")
                        ->orWhere('keywords', 'like', "%{$term}%")
                        ->orWhere('serial_id', 'like', "%{$term}%");
                })
                ->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$term}%"])
                ->latest()
                ->take(15)
                ->get();

            $searchVendorParts = PartVendor::with(['part.partImages', 'vendor', 'submittedBy'])
                ->where(function ($q) use ($term) {
                    $q->where('vendor_sku', 'like', "%{$term}%")
                        ->orWhere('vendor_part_number', 'like', "%{$term}%")
                        ->orWhere('product_url', 'like', "%{$term}%")
                        ->orWhereHas('part', function ($pq) use ($term) {
                            $pq->where('name', 'like', "%{$term}%")
                                ->orWhere('part_number', 'like', "%{$term}%")
                                ->orWhere('sku', 'like', "%{$term}%")
                                ->orWhere('keywords', 'like', "%{$term}%");
                        });
                })
                ->latest()
                ->take(15)
                ->get();
        }

        return view('admin.dashboard', compact('stats', 'searchQuery', 'searchParts', 'searchVendorParts'));
    }

    public function feedback(Request $request)
    {
        $feedbackQuery = PartFeedback::with(['part', 'user', 'user.roles'])
            ->orderByDesc('created_at');

        if ($search = $request->query('q')) {
            $feedbackQuery->where(function ($query) use ($search) {
                $query->where('message', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhereHas('part', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('part_number', 'like', "%{$search}%");
                    });
            });
        }

        $feedbackList = $feedbackQuery->paginate(20);

        return view('admin.feedback', compact('feedbackList'));
    }

    public function suggestions(Request $request)
    {
        $suggestionsQuery = Suggestion::with(['user', 'user.roles'])
            ->orderByDesc('created_at');

        if ($search = $request->query('q')) {
            $suggestionsQuery->where(function ($query) use ($search) {
                $query->where('message', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $suggestionsQuery->where('status', $status);
        }

        $suggestions = $suggestionsQuery->paginate(20);

        return view('admin.suggestions', compact('suggestions'));
    }

    public function destroySuggestion(Request $request, Suggestion $suggestion)
    {
        $suggestion->delete();
        if ($request->filled('return_contributor')) {
            return redirect()->route('contributors.show', $request->return_contributor)->with('success', 'Suggestion deleted.');
        }
        return redirect()->route('admin.suggestions')->with('success', 'Suggestion deleted.');
    }

    public function destroyFeedback(Request $request, PartFeedback $partFeedback)
    {
        $partFeedback->delete();
        if ($request->filled('return_contributor')) {
            return redirect()->route('contributors.show', $request->return_contributor)->with('success', 'Feedback deleted.');
        }
        return redirect()->route('admin.feedback')->with('success', 'Feedback deleted.');
    }

    public function roleRequests(Request $request)
    {
        $requestsQuery = RoleRequest::with(['user', 'approver'])
            ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at');

        if ($status = $request->query('status')) {
            $requestsQuery->where('status', $status);
        }

        $roleRequests = $requestsQuery->paginate(20);

        return view('admin.role-requests', compact('roleRequests'));
    }

    public function approveRoleRequest(RoleRequest $roleRequest)
    {
        if ($roleRequest->status !== 'pending') {
            return back()->with('error', 'This application has already been processed.');
        }

        $user = $roleRequest->user;
        $user->assignRole($roleRequest->role);

        $userUpdates = [];
        if (!$user->hasVerifiedEmail()) {
            $userUpdates['email_verified_at'] = now();
        }

        if ($roleRequest->role === 'vendor' && is_array($roleRequest->request_data ?? null)) {
            $data = $roleRequest->request_data;
            $name = $data['company_name'] ?? $user->name;
            $baseSlug = Str::slug($name);
            $slug = $baseSlug;
            $n = 1;
            while (Vendor::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $n++;
            }
            $vendor = Vendor::create([
                'name' => $name,
                'slug' => $slug,
                'website' => $data['website'] ?? null,
                'contact_email' => $data['contact_email'] ?? $user->email,
                'contact_phone' => $data['phone_number'] ?? null,
                'city' => $data['city'] ?? null,
                'country' => $data['country'] ?? null,
                'metadata' => isset($data['additional_information']) ? ['additional_information' => $data['additional_information']] : null,
                'is_active' => true,
            ]);
            $userUpdates['vendor_id'] = $vendor->id;
            $userUpdates['company_name'] = $data['company_name'] ?? $user->company_name;
            $userUpdates['website'] = $data['website'] ?? $user->website;
            $userUpdates['contact_email'] = $data['contact_email'] ?? $user->contact_email;
            $userUpdates['contact_phone'] = $data['phone_number'] ?? $user->contact_phone;
            $userUpdates['city'] = $data['city'] ?? $user->city;
            $userUpdates['country'] = $data['country'] ?? $user->country;
        }

        if (!empty($userUpdates)) {
            $user->update($userUpdates);
        }

        $roleRequest->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        Mail::to($user->email)->send(new RoleApprovedMail($user, $roleRequest->role));

        return back()->with('success', ucfirst($roleRequest->role) . ' role approved. ' . $user->name . ' has been notified by email.');
    }

    public function rejectRoleRequest(Request $request, RoleRequest $roleRequest)
    {
        if ($roleRequest->status !== 'pending') {
            return back()->with('error', 'This application has already been processed.');
        }

        $roleRequest->update([
            'status' => 'rejected',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'rejection_reason' => $request->input('reason'),
        ]);

        return back()->with('success', 'Application rejected.');
    }

    public function markNotificationsRead(Request $request)
    {
        $visibleTypes = ['role_application', 'vendor_part_submitted', 'part_submitted', 'suggestion', 'part_feedback'];
        Auth::user()->unreadNotifications()
            ->whereRaw("JSON_UNQUOTE(JSON_EXTRACT(data, '$.type')) IN (?, ?, ?, ?, ?)", $visibleTypes)
            ->get()
            ->markAsRead();
        return back();
    }

    public function pending(Request $request)
    {
        $pendingPartsQuery = Part::with(['category', 'creator', 'manufacturer', 'partImages'])->pending()->orderByDesc('submitted_at');
        
        // Apply search filter if provided
        if ($search = $request->query('q')) {
            $pendingPartsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%")
                    ->orWhere('serial_id', 'like', "%{$search}%");
            })->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }
        
        $pendingParts = $pendingPartsQuery->paginate(15, ['*'], 'parts_page');
        $pendingVendorParts = PartVendor::with(['part', 'vendor', 'submittedBy'])->pending()->orderByDesc('submitted_at')->paginate(15, ['*'], 'vendors_page');
        $filterType = $request->query('type'); // 'parts' | 'vendor' | null (both)

        if ($request->ajax()) {
            return view('admin.partials.pending-list', compact('pendingParts', 'pendingVendorParts', 'filterType'))->render();
        }

        return view('admin.pending', compact('pendingParts', 'pendingVendorParts', 'filterType'));
    }

    public function approved(Request $request)
    {
        $approvedPartsQuery = Part::with(['category', 'creator', 'manufacturer', 'approver', 'partImages'])
            ->where('status', 'published')
            ->whereNotNull('approved_at')
            ->orderByDesc('approved_at');
        
        // Apply search filter if provided
        if ($search = $request->query('q')) {
            $approvedPartsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%")
                    ->orWhere('serial_id', 'like', "%{$search}%");
            })->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }
        
        $approvedParts = $approvedPartsQuery->paginate(15, ['*'], 'parts_page');
        $approvedVendorParts = PartVendor::with(['part', 'vendor', 'submittedBy'])->where('status', 'approved')->orderByDesc('approved_at')->paginate(15, ['*'], 'vendors_page');
        $filterType = $request->query('type');

        if ($request->ajax()) {
            return view('admin.partials.approved-list', compact('approvedParts', 'approvedVendorParts', 'filterType'))->render();
        }

        return view('admin.approved', compact('approvedParts', 'approvedVendorParts', 'filterType'));
    }

    public function rejected(Request $request)
    {
        $rejectedPartsQuery = Part::with(['category', 'creator', 'manufacturer', 'partImages'])
            ->where(function($query) {
                $query->where(function($q) {
                    $q->where('status', 'draft')
                      ->whereNotNull('rejected_at');
                })->orWhere(function($q) {
                    $q->where('status', 'draft')
                      ->whereNotNull('re_rejected_at');
                });
            });
        
        // Apply search filter if provided
        if ($search = $request->query('q')) {
            $rejectedPartsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%")
                    ->orWhere('serial_id', 'like', "%{$search}%");
            })->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }
        
        $rejectedParts = $rejectedPartsQuery->orderByRaw('COALESCE(re_rejected_at, rejected_at) DESC')->paginate(15, ['*'], 'parts_page');
        $rejectedVendorParts = PartVendor::with(['part', 'vendor', 'submittedBy'])->where('status', 'rejected')->orderByDesc('re_rejected_at')->paginate(15, ['*'], 'vendors_page');
        $filterType = $request->query('type');

        if ($request->ajax()) {
            return view('admin.partials.rejected-list', compact('rejectedParts', 'rejectedVendorParts', 'filterType'))->render();
        }

        return view('admin.rejected', compact('rejectedParts', 'rejectedVendorParts', 'filterType'));
    }

    public function review(Part $part)
    {
        $part->load([
            'category', 
            'manufacturer', 
            'tags', 
            'partImages', 
            'partFiles', 
            'partDatasheets',
            'partApplicationResources',
            'partManufacturers',
            'partVendors.vendor', 
            'partVendors.reApprover', 
            'partVendors.reRejector',
            'creator', 
            'approver', 
            'reApprover', 
            'reRejector'
        ]);

        return view('admin.review', compact('part'));
    }

    public function users()
    {
        $users = User::with('roles')->orderBy('name')->paginate(15);
        $roles = Role::orderBy('name')->get();

        // Add submission stats to each user
        foreach ($users as $user) {
            $user->parts_count = Part::where('created_by', $user->id)->count();
            $user->pending_parts_count = Part::where('created_by', $user->id)->pending()->count();
            $user->approved_parts_count = Part::where('created_by', $user->id)->published()->count();
            $user->vendor_parts_count = PartVendor::where('submitted_by', $user->id)->count();
            $user->pending_vendor_parts_count = PartVendor::where('submitted_by', $user->id)->pending()->count();
        }

        return view('admin.users', compact('users', 'roles'));
    }

    public function updateUserRoles(Request $request, User $user)
    {
        $validated = $request->validate([
            'roles' => ['array'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);

        $roles = $validated['roles'] ?? [];
        $user->syncRoles($roles);

        return redirect()->back()->with('success', 'User roles updated successfully.');
    }

    public function destroyUser(User $user)
    {
        // Prevent deleting yourself
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    public function approvePart(Part $part)
    {
        $part->update([
            'status' => 'published',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
            'published_at' => now(),
            'rejected_at' => null,
            'rejection_reason' => null,
        ]);

        $part->load('creator');
        if ($part->creator && $part->creator->email) {
            try {
                Mail::to($part->creator->email)->send(new PartApprovedMail($part));
            } catch (\Throwable $e) {
                report($e);
            }
        }
        if ($part->creator) {
            $part->creator->notify(new PartApprovedNotification($part));
        }

        // Notify vendors only (not admins): new part added – they can add their SKU and product link (mail + bell).
        // Admins must not see "Add your listing" notifications.
        $addDetailsUrl = route('vendor-parts.create', ['part_id' => $part->id]);
        $vendorUsers = User::role('vendor')->get();
        foreach ($vendorUsers as $vendorUser) {
            if ($vendorUser->hasRole('admin')) {
                continue;
            }
            if ($vendorUser->email) {
                try {
                    Mail::to($vendorUser->email)->send(new NewPartApprovedVendorMail($part, $addDetailsUrl));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
            $vendorUser->notify(new NewPartApprovedVendorNotification($part));
        }

        // Notify contributor if part was created from their suggestion
        if ($part->suggestion_id) {
            $suggestion = $part->suggestion;
            if ($suggestion) {
                $email = $suggestion->email ?? $suggestion->user?->email;
                if ($email) {
                    try {
                        Mail::to($email)->send(new PartCreatedFromSuggestionMail($part, $suggestion));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
        }

        // Notify contributor if part was updated from their feedback
        if ($part->source_feedback_id) {
            $feedback = $part->sourceFeedback;
            if ($feedback) {
                $email = $feedback->email ?? $feedback->user?->email;
                if ($email) {
                    try {
                        Mail::to($email)->send(new PartUpdatedFromFeedbackMail($part, $feedback));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
        }

        return redirect()->to($part->full_url)
            ->with('success', 'Part approved successfully.');
    }

    public function rejectPart(Request $request, Part $part)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $part->update([
            'status' => 'draft',
            'rejected_at' => now(),
            'rejection_reason' => $validated['rejection_reason'],
            'approved_at' => null,
            'approved_by' => null,
        ]);

        $part->load('creator');
        if ($part->creator) {
            $part->creator->notify(new PartRejectedNotification($part, $validated['rejection_reason']));
        }

        return redirect()->to($part->full_url)
            ->with('success', 'Part rejected successfully.');
    }

    public function reApprovePart(Part $part)
    {
        $part->update([
            'status' => 'published',
            're_approved_at' => now(),
            're_approved_by' => Auth::id(),
            're_rejected_at' => null,
            're_rejected_by' => null,
            're_rejection_reason' => null,
            'published_at' => now(),
        ]);

        $part->load('creator');
        if ($part->creator && $part->creator->email) {
            try {
                Mail::to($part->creator->email)->send(new PartApprovedMail($part));
            } catch (\Throwable $e) {
                report($e);
            }
        }
        if ($part->creator) {
            $part->creator->notify(new PartApprovedNotification($part));
        }

        // Notify vendors only (not admins): new part added – they can add their SKU and product link (mail + bell).
        // Admins must not see "Add your listing" notifications.
        $addDetailsUrl = route('vendor-parts.create', ['part_id' => $part->id]);
        $vendorUsers = User::role('vendor')->get();
        foreach ($vendorUsers as $vendorUser) {
            if ($vendorUser->hasRole('admin')) {
                continue;
            }
            if ($vendorUser->email) {
                try {
                    Mail::to($vendorUser->email)->send(new NewPartApprovedVendorMail($part, $addDetailsUrl));
                } catch (\Throwable $e) {
                    report($e);
                }
            }
            $vendorUser->notify(new NewPartApprovedVendorNotification($part));
        }

        // Notify contributor if part was created from their suggestion
        if ($part->suggestion_id) {
            $suggestion = $part->suggestion;
            if ($suggestion) {
                $email = $suggestion->email ?? $suggestion->user?->email;
                if ($email) {
                    try {
                        Mail::to($email)->send(new PartCreatedFromSuggestionMail($part, $suggestion));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
        }
        // Notify contributor if part was updated from their feedback
        if ($part->source_feedback_id) {
            $feedback = $part->sourceFeedback;
            if ($feedback) {
                $email = $feedback->email ?? $feedback->user?->email;
                if ($email) {
                    try {
                        Mail::to($email)->send(new PartUpdatedFromFeedbackMail($part, $feedback));
                    } catch (\Throwable $e) {
                        report($e);
                    }
                }
            }
        }

        return redirect()->route('admin.parts.review', $part)
            ->with('success', 'Part re-approved successfully.');
    }

    public function reRejectPart(Request $request, Part $part)
    {
        $validated = $request->validate([
            're_rejection_reason' => 'required|string|max:1000',
        ]);

        $part->update([
            'status' => 'draft',
            're_rejected_at' => now(),
            're_rejected_by' => Auth::id(),
            're_rejection_reason' => $validated['re_rejection_reason'],
        ]);

        $part->load('creator');
        if ($part->creator) {
            $part->creator->notify(new PartRejectedNotification($part, $validated['re_rejection_reason']));
        }

        return redirect()->route('admin.parts.review', $part)
            ->with('success', 'Part re-rejected successfully.');
    }

    public function approveVendorPart(PartVendor $partVendor)
    {
        $partVendor->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        $partVendor->load(['part', 'vendor', 'submittedBy']);
        $recipient = $partVendor->submittedBy;
        if ($recipient && $recipient->email) {
            try {
                Mail::to($recipient->email)->send(new VendorPartApprovedMail($partVendor));
            } catch (\Throwable $e) {
                report($e);
            }
        }
        if ($recipient) {
            $recipient->notify(new VendorPartApprovedNotification($partVendor));
        }

        return redirect()->route('admin.pending')
            ->with('success', 'Vendor part approved successfully.');
    }

    public function rejectVendorPart(Request $request, PartVendor $partVendor)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $partVendor->update([
            'status' => 'pending',
            'notes' => $validated['rejection_reason'],
            'approved_at' => null,
            'approved_by' => null,
        ]);

        $partVendor->load('submittedBy');
        if ($partVendor->submittedBy) {
            $partVendor->submittedBy->notify(new VendorPartRejectedNotification($partVendor, $validated['rejection_reason']));
        }

        return redirect()->route('admin.pending')
            ->with('success', 'Vendor part rejected successfully.');
    }

    public function reApproveVendorPart(PartVendor $partVendor)
    {
        $partVendor->update([
            'status' => 'approved',
            're_approved_at' => now(),
            're_approved_by' => Auth::id(),
            're_rejected_at' => null,
            're_rejected_by' => null,
            're_rejection_reason' => null,
            'approved_at' => now(),
            'approved_by' => Auth::id(),
        ]);

        $partVendor->load(['part', 'vendor', 'submittedBy']);
        $recipient = $partVendor->submittedBy;
        if ($recipient && $recipient->email) {
            try {
                Mail::to($recipient->email)->send(new VendorPartApprovedMail($partVendor));
            } catch (\Throwable $e) {
                report($e);
            }
        }
        if ($recipient) {
            $recipient->notify(new VendorPartApprovedNotification($partVendor));
        }

        return redirect()->back()
            ->with('success', 'Vendor part re-approved successfully.');
    }

    public function reRejectVendorPart(Request $request, PartVendor $partVendor)
    {
        $validated = $request->validate([
            're_rejection_reason' => 'required|string|max:1000',
        ]);

        $partVendor->update([
            'status' => 'pending',
            're_rejected_at' => now(),
            're_rejected_by' => Auth::id(),
            're_rejection_reason' => $validated['re_rejection_reason'],
            'notes' => $validated['re_rejection_reason'],
        ]);

        $partVendor->load('submittedBy');
        if ($partVendor->submittedBy) {
            $partVendor->submittedBy->notify(new VendorPartRejectedNotification($partVendor, $validated['re_rejection_reason']));
        }

        return redirect()->back()
            ->with('success', 'Vendor part re-rejected successfully.');
    }

    public function editVendorPart(PartVendor $partVendor)
    {
        $parts = Part::published()->orderBy('name')->get();
        $vendors = Vendor::orderBy('name')->get();

        return view('admin.vendor-parts.edit', compact('partVendor', 'parts', 'vendors'));
    }

    public function updateVendorPart(Request $request, PartVendor $partVendor)
    {
        $validated = $request->validate([
            'part_id' => 'required|exists:parts,id',
            'vendor_id' => 'required|exists:vendors,id',
            'vendor_company_name' => 'nullable|string|max:255',
            'vendor_part_number' => 'required|string|max:255',
            'product_url' => 'nullable|url|max:255',
            'status' => 'required|in:pending,approved,rejected',
            'is_active' => 'boolean',
        ]);

        $partVendor->update($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Vendor part updated successfully.');
    }

    public function destroyVendorPart(PartVendor $partVendor)
    {
        try {
            $partVendor->delete();

            return redirect()->route('admin.dashboard')
                ->with('success', 'Vendor part deleted successfully.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error deleting vendor part by admin: ' . $e->getMessage(), [
                'vendor_part_id' => $partVendor->id,
                'admin_id' => Auth::id(),
                'exception' => $e->getTraceAsString()
            ]);

            return redirect()->route('admin.dashboard')
                ->with('error', 'Failed to delete vendor part. Please try again or contact support.');
        }
    }

    /**
     * Build a unique key for a contributor (from suggestion or feedback row).
     */
    private static function contributorKey(?int $userId, ?string $email): string
    {
        if ($userId) {
            return 'u' . $userId;
        }
        $email = trim(strtolower((string) $email));
        if ($email === '') {
            return 'e.anonymous';
        }
        return 'e.' . str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($email));
    }

    /**
     * Resolve contributor key to email (for display and invite). Returns [email, name, user_id].
     */
    private function resolveContributorKey(string $key): ?array
    {
        if (str_starts_with($key, 'u')) {
            $userId = (int) substr($key, 1);
            $user = User::find($userId);
            return $user ? [$user->email, $user->name, $user->id] : null;
        }
        if (str_starts_with($key, 'e.')) {
            $slug = substr($key, 2);
            if ($slug === 'anonymous') {
                return null;
            }
            $email = base64_decode(str_replace(['-', '_'], ['+', '/'], $slug) . '==');
            return [$email, null, null];
        }
        return null;
    }

    public function contributorsIndex(Request $request)
    {
        $contributorsMap = [];

        Suggestion::with('user')->chunk(200, function ($suggestions) use (&$contributorsMap) {
            foreach ($suggestions as $s) {
                $key = self::contributorKey($s->user_id, $s->email);
                if (!isset($contributorsMap[$key])) {
                    $contributorsMap[$key] = [
                        'key' => $key,
                        'name' => $s->name ?? $s->user?->name ?? 'Anonymous',
                        'email' => $s->email ?? $s->user?->email,
                        'user_id' => $s->user_id,
                        'suggestion_ids' => [],
                        'feedback_ids' => [],
                    ];
                }
                $contributorsMap[$key]['suggestion_ids'][] = $s->id;
            }
        });

        PartFeedback::with('user')->chunk(200, function ($feedbackChunk) use (&$contributorsMap) {
            foreach ($feedbackChunk as $f) {
                $key = self::contributorKey($f->user_id, $f->email);
                if (!isset($contributorsMap[$key])) {
                    $contributorsMap[$key] = [
                        'key' => $key,
                        'name' => $f->name ?? $f->user?->name ?? 'Anonymous',
                        'email' => $f->email ?? $f->user?->email,
                        'user_id' => $f->user_id,
                        'suggestion_ids' => [],
                        'feedback_ids' => [],
                    ];
                }
                $contributorsMap[$key]['feedback_ids'][] = $f->id;
                if (empty($contributorsMap[$key]['name']) && $f->name) {
                    $contributorsMap[$key]['name'] = $f->name;
                }
                if (empty($contributorsMap[$key]['email']) && $f->email) {
                    $contributorsMap[$key]['email'] = $f->email;
                }
            }
        });

        $suggestionIdsByKey = [];
        $feedbackIdsByKey = [];
        foreach ($contributorsMap as $key => $data) {
            $suggestionIdsByKey[$key] = $data['suggestion_ids'];
            $feedbackIdsByKey[$key] = $data['feedback_ids'];
        }

        $allSuggestionIds = array_merge(...array_values($suggestionIdsByKey));
        $allFeedbackIds = array_merge(...array_values($feedbackIdsByKey));

        $approvedBySuggestion = [];
        if (!empty($allSuggestionIds)) {
            $approvedBySuggestion = Part::published()
                ->whereNotNull('suggestion_id')
                ->whereIn('suggestion_id', $allSuggestionIds)
                ->pluck('suggestion_id')
                ->countBy()
                ->all();
        }
        $approvedByFeedback = [];
        if (!empty($allFeedbackIds)) {
            $approvedByFeedback = Part::published()
                ->whereNotNull('source_feedback_id')
                ->whereIn('source_feedback_id', $allFeedbackIds)
                ->pluck('source_feedback_id')
                ->countBy()
                ->all();
        }

        $contributors = [];
        foreach ($contributorsMap as $key => $data) {
            $approvedSuggestions = 0;
            foreach ($data['suggestion_ids'] as $sid) {
                $approvedSuggestions += $approvedBySuggestion[$sid] ?? 0;
            }
            $approvedFeedback = 0;
            foreach ($data['feedback_ids'] as $fid) {
                $approvedFeedback += $approvedByFeedback[$fid] ?? 0;
            }
            $contributors[] = [
                'key' => $key,
                'name' => $data['name'] ?? 'Anonymous',
                'email' => $data['email'],
                'user_id' => $data['user_id'],
                'suggestions_count' => count($data['suggestion_ids']),
                'feedback_count' => count($data['feedback_ids']),
                'approved_suggestions' => $approvedSuggestions,
                'approved_feedback' => $approvedFeedback,
                'approved_total' => $approvedSuggestions + $approvedFeedback,
            ];
        }

        usort($contributors, function ($a, $b) {
            if ($b['approved_total'] !== $a['approved_total']) {
                return $b['approved_total'] <=> $a['approved_total'];
            }
            return ($b['suggestions_count'] + $b['feedback_count']) <=> ($a['suggestions_count'] + $a['feedback_count']);
        });

        $search = $request->query('q');
        if ($search) {
            $search = trim($search);
            $contributors = array_values(array_filter($contributors, function ($c) use ($search) {
                return stripos($c['name'] ?? '', $search) !== false
                    || stripos($c['email'] ?? '', $search) !== false;
            }));
        }

        return view('admin.contributors.index', compact('contributors'));
    }

    public function contributorsShow(string $contributorKey)
    {
        $resolved = $this->resolveContributorKey($contributorKey);
        if (!$resolved) {
            abort(404, 'Contributor not found.');
        }
        [$email, $name, $userId] = $resolved;

        $suggestionsQuery = Suggestion::with(['user'])->orderByDesc('created_at');
        $feedbackQuery = PartFeedback::with(['part', 'user'])->orderByDesc('created_at');

        if ($userId) {
            $suggestionsQuery->where('user_id', $userId);
            $feedbackQuery->where('user_id', $userId);
        } else {
            $suggestionsQuery->where('email', $email);
            $feedbackQuery->where('email', $email);
        }

        $suggestions = $suggestionsQuery->get();
        $feedbackList = $feedbackQuery->get();

        $suggestionIds = $suggestions->pluck('id')->all();
        $feedbackIds = $feedbackList->pluck('id')->all();

        $approvedSuggestions = empty($suggestionIds) ? 0 : Part::published()->whereNotNull('suggestion_id')->whereIn('suggestion_id', $suggestionIds)->count();
        $approvedFeedback = empty($feedbackIds) ? 0 : Part::published()->whereNotNull('source_feedback_id')->whereIn('source_feedback_id', $feedbackIds)->count();

        $displayName = $name ?? $suggestions->first()?->name ?? $feedbackList->first()?->name ?? 'Anonymous';
        // If contributor key is email-based, they may still be a registered user.
        $user = $userId ? User::find($userId) : ($email ? User::where('email', $email)->first() : null);
        $canInviteReviewer = $email && (!$user || !$user->hasRole('reviewer'));

        return view('admin.contributors.show', [
            'contributorKey' => $contributorKey,
            'name' => $displayName,
            'email' => $email,
            'user' => $user,
            'suggestions' => $suggestions,
            'feedbackList' => $feedbackList,
            'approved_suggestions' => $approvedSuggestions,
            'approved_feedback' => $approvedFeedback,
            'approved_total' => $approvedSuggestions + $approvedFeedback,
            'canInviteReviewer' => $canInviteReviewer,
        ]);
    }

    public function inviteContributorToReviewer(Request $request)
    {
        $request->validate(['email' => 'required|email', 'contributor_key' => 'required|string']);

        $key = $request->input('contributor_key');
        $resolved = $this->resolveContributorKey($key);
        if (!$resolved) {
            return back()->with('error', 'Contributor not found.');
        }
        [$resolvedEmail, $name] = $resolved;
        if (strtolower(trim($resolvedEmail ?? '')) !== strtolower(trim($request->input('email')))) {
            return back()->with('error', 'Email does not match contributor.');
        }

        $user = User::where('email', $resolvedEmail)->first();
        if ($user && $user->hasRole('reviewer')) {
            return back()->with('info', 'This contributor is already a reviewer.');
        }

        Mail::to($resolvedEmail)->send(new BecomeReviewerInviteMail($resolvedEmail, $name));

        return back()->with('success', 'Invitation to become a Maker Reviewer has been sent to ' . $resolvedEmail);
    }
}

