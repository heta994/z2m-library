<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Part;
use App\Models\Tag;
use App\Models\User;
use App\Models\PartImage;
use App\Notifications\PartSubmittedNotification;
use App\Models\PartFile;
use App\Models\PartDismissal;
use App\Models\PartFeedback;
use App\Models\Suggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReviewerController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Part::where('created_by', Auth::id());

        // Simple search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('part_number', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
            $query->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }

        // Apply filter based on request
        $filter = $request->query('filter', 'all');
        switch ($filter) {
            case 'approved':
                $query->where('status', 'published');
                break;
            case 'rejected':
                $query->where('status', 'draft')->where(function($q) {
                    $q->whereNotNull('rejected_at')->orWhereNotNull('re_rejected_at');
                });
                break;
            case 'pending':
                $query->where('status', 'pending');
                break;
        }

        $parts = $query->orderBy('updated_at', 'desc')->paginate(12);

        // Get dismissed rejections to pass to view
        $partIds = $parts->pluck('id')->toArray();
        $dismissedRejections = [];
        if (!empty($partIds)) {
            $dismissedRejections = PartDismissal::where('user_id', Auth::id())
                ->whereIn('part_id', $partIds)
                ->get()
                ->groupBy('part_id')
                ->map(function ($group) {
                    return $group->pluck('dismissal_type')->toArray();
                })
                ->toArray();
        }

        // Stats
        $stats = [
            'total' => Part::where('created_by', Auth::id())->count(),
            'approved' => Part::where('created_by', Auth::id())->where('status', 'published')->count(),
            'pending' => Part::where('created_by', Auth::id())->where('status', 'pending')->count(),
            'rejected' => Part::where('created_by', Auth::id())->where('status', 'draft')
                ->where(function($q) {
                    $q->whereNotNull('rejected_at')->orWhereNotNull('re_rejected_at');
                })->count(),
        ];

        // Popup shows on every visit while request is pending (no role yet). After admin approves, user gets role and popup no longer shows.
        $approvalPending = !Auth::user()->hasRole('reviewer') && !Auth::user()->hasRole('admin') && Auth::user()->hasPendingRoleRequest('reviewer');

        if ($request->ajax()) {
            return view('reviewer.partials.parts-list', compact('parts', 'dismissedRejections', 'filter'))->render();
        }

        return view('reviewer.dashboard', compact('parts', 'stats', 'filter', 'dismissedRejections', 'approvalPending'));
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

        return view('reviewer.feedback', compact('feedbackList'));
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

        // Suggestion IDs that already have a part created (do not show "Create part" again)
        $suggestionIdsWithPart = Part::whereIn('suggestion_id', $suggestions->pluck('id'))->pluck('suggestion_id')->unique();

        return view('reviewer.suggestions', compact('suggestions', 'suggestionIdsWithPart'));
    }

    public function dismissRejection(Request $request, Part $part)
    {
        if ($part->created_by !== Auth::id() && !Auth::user()->hasRole('admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'dismissal_type' => 'required|in:rejection_reason,re_rejection_reason',
        ]);

        // Check if already dismissed
        $existing = PartDismissal::where('user_id', Auth::id())
            ->where('part_id', $part->id)
            ->where('dismissal_type', $validated['dismissal_type'])
            ->first();

        if (!$existing) {
            PartDismissal::create([
                'user_id' => Auth::id(),
                'part_id' => $part->id,
                'dismissal_type' => $validated['dismissal_type'],
                'dismissed_at' => now(),
            ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Rejection dismissed from view.');
    }

    public function resubmit(Part $part)
    {
        // Allow reviewers to re-submit their own parts or admins to trigger it
        if (!Auth::user()->hasRole('admin') && $part->created_by !== Auth::id()) {
            abort(403);
        }

        $part->update([
            'status' => 'pending',
            'submitted_at' => now(),
            'rejected_at' => null,
            'rejection_reason' => null,
            're_rejected_at' => null,
            're_rejection_reason' => null,
            're_rejected_by' => null,
        ]);

        $part->load('creator');
        
        // Notify admins
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new PartSubmittedNotification($part));
        }

        return redirect()->back()->with('success', 'Part re-submitted for approval.');
    }

    public function create(Request $request)
    {
        // Reviewer can only create parts from a suggestion (suggestion-based workflow)
        if (Auth::user()->hasRole('reviewer') && !Auth::user()->hasRole('admin') && !$request->has('suggestion_id')) {
            return redirect()->route('reviewer.suggestions')
                ->with('info', 'Create a part from a viewer suggestion: use "Create part" on a suggestion row below.');
        }

        $suggestion = null;
        if ($suggestionId = $request->query('suggestion_id')) {
            $suggestion = Suggestion::find($suggestionId);
        }

        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();

        return view('reviewer.parts.create', compact('categories', 'manufacturers', 'suggestion'));
    }

    public function edit(Part $part)
    {
        // Admin can edit any part; reviewer can edit any part (e.g. from feedback); others only own
        if (!Auth::user()->hasRole('admin') && !Auth::user()->hasRole('reviewer') && $part->created_by !== Auth::id()) {
            abort(403, 'You do not have permission to edit this part.');
        }

        // Load relationships to ensure we can access partImages and partFiles
        $part->load(['partImages', 'partFiles', 'partManufacturers', 'partApplicationResources', 'tags']);

        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();

        return view('reviewer.parts.edit', compact('part', 'categories', 'manufacturers'));
    }

    public function update(Request $request, Part $part)
    {
        try {
            // Admin can update any part; reviewer can update any part (e.g. from feedback); others only own
            if (!Auth::user()->hasRole('admin') && !Auth::user()->hasRole('reviewer') && $part->created_by !== Auth::id()) {
                abort(403, 'You do not have permission to update this part.');
            }

            $part->load('partImages');

            Log::info('Update request received', [
                'part_id' => $part->id,
                'user_id' => Auth::id(),
                'request_data' => $request->except(['images', 'files'])
            ]);

            return DB::transaction(function() use ($request, $part) {
                $validated = $request->validate([
                    'part_number' => 'required|string|max:255|unique:parts,part_number,' . $part->id,
                    'sku' => 'nullable|string|max:255',
                    'name' => 'required|string|max:255',
                    'subtitle' => 'required|string|max:40',
                    'description' => 'nullable|string',
                    'specification' => 'nullable|string',
                    'specifications' => 'nullable|array',
                    'specifications.*.key' => 'required_with:specifications.*.value|nullable|string|max:255',
                    'specifications.*.value' => 'required_with:specifications.*.key|nullable|string|max:2000',
                    'category_id' => 'required|exists:categories,id',
                    'manufacturers' => 'nullable|array',
                    'manufacturers.*.manufacturer_name' => 'nullable|string|max:255',
                    'manufacturers.*.manufacturer_part_number' => 'nullable|string|max:255',
                    'app_resources' => 'nullable|array',
                    'app_resources.*.description' => 'nullable|string|max:255',
                    'app_resources.*.url' => 'nullable|url|max:500',
                    'tags_input' => 'nullable|string',
                    'images' => 'nullable|array|max:5',
                    'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                    'image_urls' => 'nullable|array',
                    'image_urls.*' => 'nullable|url',
                    'files' => 'nullable|array',
                    'files.*' => 'file|max:10240',
                    'datasheets' => 'nullable|array',
                    'datasheets.*.source_name' => 'nullable|string|max:255',
                    'datasheets.*.url' => 'nullable|url|max:500',
                    'feedback_id' => 'nullable|exists:part_feedback,id',

                    'application_note' => 'nullable|string',
                    'subcategory_id' => 'nullable|exists:subcategories,id',
                ]);

                // Slug logic
                $slug = $part->slug;
                if ($part->name !== $validated['name']) {
                    $slug = Str::slug($validated['name']);
                    $originalSlug = $slug;
                    $counter = 1;
                    while (Part::where('slug', $slug)->where('id', '!=', $part->id)->exists()) {
                        $slug = $originalSlug . '-' . $counter;
                        $counter++;
                    }
                }

                // Sync manufacturers only when request has at least one non-empty entry (avoids wiping on truncated POST e.g. with image upload)
                $manufacturersInput = $request->input('manufacturers', []);
                $hasValidManufacturer = collect($manufacturersInput)->contains(function ($m) {
                    return !empty(trim($m['manufacturer_name'] ?? '')) || !empty(trim($m['manufacturer_part_number'] ?? ''));
                });
                if ($hasValidManufacturer) {
                    $part->partManufacturers()->delete();
                    foreach ($validated['manufacturers'] as $index => $mfgData) {
                        $name = trim($mfgData['manufacturer_name'] ?? '');
                        $partNo = trim($mfgData['manufacturer_part_number'] ?? '');
                        if ($name === '' && $partNo === '') {
                            continue;
                        }
                        $part->partManufacturers()->create([
                            'manufacturer_id' => null,
                            'manufacturer_name' => $name ?: null,
                            'manufacturer_part_number' => $partNo ?: null,
                            'is_primary' => $index === 0
                        ]);
                    }
                }

                // Sync application resources
                if ($request->filled('app_resources')) {
                    $part->partApplicationResources()->delete();

                    foreach ($validated['app_resources'] as $resourceData) {
                        if (!empty($resourceData['description']) || !empty($resourceData['url'])) {
                            $part->partApplicationResources()->create([
                                'description' => $resourceData['description'] ?? null,
                                'url' => $resourceData['url'] ?? null,
                            ]);
                        }
                    }
                }

                $specification = null;
                if ($request->filled('specifications')) {
                    $specLines = [];
                    foreach ($request->input('specifications', []) as $row) {
                        $key = trim($row['key'] ?? '');
                        $value = trim($row['value'] ?? '');
                        if ($key === '' || $value === '') {
                            continue;
                        }
                        $specLines[] = $key . ': ' . $value;
                    }
                    if (!empty($specLines)) {
                        $specification = implode("\n", $specLines);
                    }
                }
                if ($specification === null) {
                    $specification = $validated['specification'] ?? null;
                }

                $newLocalCount = $request->hasFile('images') ? count($request->file('images')) : 0;
                $newExternalCount = $request->has('image_urls')
                    ? count(array_filter((array) $request->image_urls, fn ($u) => filled(trim((string) $u))))
                    : 0;
                if ($newLocalCount + $newExternalCount + $part->partImages()->count() < 1) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'images' => 'At least one part image is required.',
                    ]);
                }

                $updateData = [
                    'part_number' => $validated['part_number'],
                    'name' => $validated['name'],
                    'subtitle' => $validated['subtitle'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                    'specification' => $specification,
                    'category_id' => $validated['category_id'],
                    'sku' => null,
                    'application_note_source' => null,
                    'application_note' => $validated['application_note'] ?? null,
                    'subcategory_id' => $validated['subcategory_id'] ?? null,

                ];
                if ($request->filled('feedback_id')) {
                    $updateData['source_feedback_id'] = $validated['feedback_id'];
                }
                $part->update($updateData);

                if ($request->filled('tags_input')) {
                    $tagNames = array_map('trim', explode(',', $request->tags_input));
                    $tagIds = [];
                    foreach ($tagNames as $tagName) {
                        if (empty($tagName)) continue;
                        $tag = Tag::firstOrCreate(['name' => $tagName], ['slug' => Str::slug($tagName)]);
                        $tagIds[] = $tag->id;
                    }
                    $part->tags()->sync($tagIds);
                } else {
                    $part->tags()->sync([]);
                }

                // Local Images
                $imageCount = $part->partImages()->max('sort_order') + 1;
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $imageFile) {
                        // Generate unique filename
                        // Store file using standard store() which auto-hashes logic, safer than storeAs with custom UUIDs potentially
                        $path = $imageFile->store('parts/images', 'public');

                        if (!$path) {
                            Log::error('Failed to store image file');
                            continue;
                        }

                        $part->partImages()->create([
                            'path' => $path,
                            'disk' => 'public',
                            'type' => 'local',
                            'status' => 'pending',
                            'uploaded_by' => Auth::id(),
                            'sort_order' => $imageCount++,
                        ]);

                        // Legacy compatibility
                        if (!$part->image_path) {
                            $imageUrl = Storage::disk('public')->url($path);
                            $part->update([
                                'source_link' => $imageUrl,
                                'image_path' => $path,
                                'image_source' => 'local',
                            ]);
                        }
                    }
                }

                // URL Images
                if ($request->filled('image_urls')) {
                    foreach ($request->image_urls as $url) {
                        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) continue;
                        
                        $part->partImages()->create([
                            'path' => null,
                            'disk' => null,
                            'type' => 'external',
                            'external_url' => $url,
                            'url' => $url, // Legacy
                            'status' => 'pending',
                            'uploaded_by' => Auth::id(),
                            'sort_order' => $imageCount++,
                        ]);

                        // Legacy compatibility
                        if (!$part->source_link) {
                            $part->update([
                                'source_link' => $url,
                                'image_source' => 'external', // Updated from 'url' to 'external' to match convention if applicable, or keep as 'url' if legacy depends on it. sticking to 'external' for consistency with PartController logic
                            ]);
                        }
                    }
                }

                // Files
                if ($request->hasFile('files')) {
                    $fileNames = $request->input('file_names', []);
                    foreach ($request->file('files') as $index => $file) {
                        if ($file && $file->isValid()) {
                            $path = $file->store('parts/files', 'public');
                            if ($index === 0 && !$part->datasheet_source) {
                                $part->update(['datasheet_source' => Storage::disk('public')->url($path)]);
                            }
                            $customName = $fileNames[$index] ?? $file->getClientOriginalName();
                            // If custom name doesn't have extension, append distinct extension from original file to avoid confusion? 
                            // Or just trust the user. Let's trust the user or just store the name they gave. 
                            // But usually best to keep extension if missing.
                            // However, let's keep it simple as requested: "add locally with name".
                            
                            $part->partFiles()->create([
                                'path' => $path,
                                'disk' => 'public',
                                'original_name' => $customName,
                                'mime_type' => $file->getClientMimeType(),
                                'size' => $file->getSize(),
                                'type' => 'datasheet',
                                'uploaded_by' => Auth::id(),
                            ]);
                        }
                    }
                }
                $part->partDatasheets()->delete();
                if ($request->filled('datasheets')) {
                    $sortOrder = 0;
                    foreach ($request->datasheets as $ds) {
                        if (empty(trim($ds['url'] ?? ''))) continue;
                        $part->partDatasheets()->create([
                            'source_name' => !empty(trim($ds['source_name'] ?? '')) ? trim($ds['source_name']) : 'Document',
                            'url' => trim($ds['url']),
                            'sort_order' => $sortOrder++,
                        ]);
                    }
                }

                $part->refresh();

                // Reviewer updates go to admin for approval (set pending, notify admins)
                // Reviewer updates go to admin for approval (set pending, notify admins)
                if (Auth::user()->hasRole('reviewer') && !Auth::user()->hasRole('admin')) {
                    $part->update([
                        'status' => 'pending',
                        'submitted_at' => now(),
                        'rejected_at' => null,
                        'rejection_reason' => null,
                        // Clear re-rejection fields to ensure clean state
                        're_rejected_at' => null,
                        're_rejection_reason' => null,
                        're_rejected_by' => null,
                    ]);
                    $part->load('creator');
                    $admins = User::role('admin')->get();
                    foreach ($admins as $admin) {
                        $admin->notify(new PartSubmittedNotification($part));
                    }
                }

                return redirect()->route('reviewer.dashboard')->with('success', Auth::user()->hasRole('reviewer') && !Auth::user()->hasRole('admin')
                    ? 'Part updated and submitted for admin approval.'
                    : 'Part updated successfully.');
            });
        } catch (\Exception $e) {
            Log::error('Update error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error updating part: ' . $e->getMessage())->withInput();
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'suggestion_id' => 'nullable|exists:suggestions,id',
                'part_number' => 'required|string|max:255|unique:parts,part_number',
                'sku' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
                'subtitle' => 'required|string|max:40',
                'description' => 'nullable|string',
                'specification' => 'nullable|string',
                'specifications' => 'nullable|array',
                'specifications.*.key' => 'required_with:specifications.*.value|nullable|string|max:255',
                'specifications.*.value' => 'required_with:specifications.*.key|nullable|string|max:2000',
                'category_id' => 'required|exists:categories,id',
                'manufacturers' => 'nullable|array',
                'manufacturers.*.manufacturer_name' => 'nullable|string|max:255',
                'manufacturers.*.manufacturer_part_number' => 'nullable|string|max:255',
                'app_resources' => 'nullable|array',
                'app_resources.*.description' => 'nullable|string|max:255',
                'app_resources.*.url' => 'nullable|url|max:500',
                'tags_input' => 'nullable|string',
                'images' => 'nullable|array|max:5',
                'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg,webp|max:5120',
                'image_urls' => 'nullable|array',
                'image_urls.*' => 'nullable|url',
                'files' => 'nullable|array',
                'files.*' => 'file|max:10240',
                'datasheets' => 'nullable|array',
                'datasheets.*.source_name' => 'nullable|string|max:255',
                'datasheets.*.url' => 'nullable|url|max:500',

                'application_note' => 'nullable|string',
                'subcategory_id' => 'nullable|exists:subcategories,id',
            ]);

            $newLocalCount = $request->hasFile('images') ? count($request->file('images')) : 0;
            $newExternalCount = $request->has('image_urls')
                ? count(array_filter((array) $request->image_urls, fn ($u) => filled(trim((string) $u))))
                : 0;
            if ($newLocalCount + $newExternalCount < 1) {
                return redirect()->back()
                    ->withErrors(['images' => 'At least one part image is required.'])
                    ->withInput();
            }

            return DB::transaction(function() use ($request, $validated) {
                $specification = null;
                if ($request->filled('specifications')) {
                    $specLines = [];
                    foreach ($request->input('specifications', []) as $row) {
                        $key = trim($row['key'] ?? '');
                        $value = trim($row['value'] ?? '');
                        if ($key === '' || $value === '') {
                            continue;
                        }
                        $specLines[] = $key . ': ' . $value;
                    }
                    if (!empty($specLines)) {
                        $specification = implode("\n", $specLines);
                    }
                }
                if ($specification === null) {
                    $specification = $validated['specification'] ?? null;
                }

                $slug = Str::slug($validated['name']);
                $originalSlug = $slug;
                $counter = 1;
                while (Part::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                $firstMfgId = null;
                $firstMfgName = trim($validated['manufacturers'][0]['manufacturer_name'] ?? '');
                if ($firstMfgName !== '') {
                    $firstMfg = Manufacturer::where('name', $firstMfgName)->first();
                    if ($firstMfg) {
                        $firstMfgId = $firstMfg->id;
                    }
                }

                $part = Part::create([
                    'part_number' => $validated['part_number'],
                    'name' => $validated['name'],
                    'subtitle' => $validated['subtitle'],
                    'slug' => $slug,
                    'description' => $validated['description'] ?? null,
                    'specification' => $specification,
                    'category_id' => $validated['category_id'],
                    'manufacturer_id' => $firstMfgId,
                    'status' => 'pending',
                    'created_by' => Auth::id(),
                    'submitted_at' => now(),
                    'suggestion_id' => $validated['suggestion_id'] ?? null,

                    'application_note' => $validated['application_note'] ?? null,
                    'subcategory_id' => $validated['subcategory_id'] ?? null,
                ]);

                foreach ($validated['manufacturers'] ?? [] as $index => $mfgData) {
                    $mfgName = trim($mfgData['manufacturer_name'] ?? '');
                    $mfgPart = trim($mfgData['manufacturer_part_number'] ?? '');
                    if ($mfgName === '' && $mfgPart === '') {
                        continue;
                    }
                    $existingMfg = $mfgName !== '' ? Manufacturer::where('name', $mfgName)->first() : null;
                    $part->partManufacturers()->create([
                        'manufacturer_id' => $existingMfg ? $existingMfg->id : null,
                        'manufacturer_name' => $mfgName ?: null,
                        'manufacturer_part_number' => $mfgPart ?: null,
                        'is_primary' => $index === 0,
                    ]);
                }

                if ($request->filled('tags_input')) {
                    $tagNames = array_map('trim', explode(',', $request->tags_input));
                    $tagIds = [];
                    foreach ($tagNames as $tagName) {
                        if (empty($tagName)) continue;
                        $tag = Tag::firstOrCreate(['name' => $tagName], ['slug' => Str::slug($tagName)]);
                        $tagIds[] = $tag->id;
                    }
                    $part->tags()->sync($tagIds);
                } else {
                    $part->tags()->sync([]);
                }

                if ($request->filled('app_resources')) {
                    foreach ($request->app_resources as $resourceData) {
                        if ((!empty(trim($resourceData['description'] ?? '')) || !empty(trim($resourceData['url'] ?? '')))) {
                            $part->partApplicationResources()->create([
                                'description' => !empty(trim($resourceData['description'] ?? '')) ? trim($resourceData['description']) : null,
                                'url' => !empty(trim($resourceData['url'] ?? '')) ? trim($resourceData['url']) : null,
                            ]);
                        }
                    }
                }

                $imageCount = 0;
                if ($request->hasFile('images')) {
                    foreach ($request->file('images') as $imageFile) {
                        $path = $imageFile->store('parts/images', 'public');
                        $part->partImages()->create([
                            'path' => $path,
                            'disk' => 'public',
                            'uploaded_by' => Auth::id(),
                            'sort_order' => $imageCount++,
                        ]);

                        if ($imageCount === 1) {
                            $part->update([
                                'image_path' => $path,
                                'source_link' => Storage::disk('public')->url($path),
                                'image_source' => 'local'
                            ]);
                        }
                    }
                }

                if ($request->filled('image_urls')) {
                    foreach ($request->image_urls as $url) {
                        if (empty($url) || !filter_var($url, FILTER_VALIDATE_URL)) continue;
                        $part->partImages()->create([
                            'path' => null,
                            'disk' => null,
                            'url' => $url, // Legacy
                            'external_url' => $url, // New
                            'type' => 'external', // New
                            'uploaded_by' => Auth::id(),
                            'sort_order' => $imageCount++,
                            'status' => 'pending',
                        ]);

                        if ($imageCount === 1) {
                            $part->update([
                                'source_link' => $url,
                                'image_source' => 'external'
                            ]);
                        }
                    }
                }

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $index => $file) {
                        $path = $file->store('parts/files', 'public');
                        if ($index === 0 && !$part->datasheet_source) {
                            $part->update(['datasheet_source' => Storage::disk('public')->url($path)]);
                        }
                        $part->partFiles()->create([
                            'path' => $path,
                            'disk' => 'public',
                            'original_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getClientMimeType(),
                            'size' => $file->getSize(),
                            'type' => 'datasheet',
                            'uploaded_by' => Auth::id(),
                        ]);
                    }
                }
                if ($request->filled('datasheets')) {
                    $sortOrder = 0;
                    foreach ($request->datasheets as $ds) {
                        if (empty(trim($ds['url'] ?? ''))) continue;
                        $part->partDatasheets()->create([
                            'source_name' => !empty(trim($ds['source_name'] ?? '')) ? trim($ds['source_name']) : 'Document',
                            'url' => trim($ds['url']),
                            'sort_order' => $sortOrder++,
                        ]);
                    }
                }

                $part->load('creator');
                $admins = User::role('admin')->get();
                foreach ($admins as $admin) {
                    $admin->notify(new PartSubmittedNotification($part));
                }

                // If created from a suggestion, mark suggestion as read
                if ($request->filled('suggestion_id')) {
                    Suggestion::where('id', $request->suggestion_id)->update(['status' => 'read']);
                }

                return redirect()->route('reviewer.dashboard')->with('success', 'Part submitted for admin approval. It will appear on the public site once approved.');
            });
        } catch (\Exception $e) {
            Log::error('Store error: ' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function markNotificationsRead(Request $request)
    {
        Auth::user()->unreadNotifications->markAsRead();
        return back();
    }
}
