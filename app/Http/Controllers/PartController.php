<?php

namespace App\Http\Controllers;

use App\Models\Kit;
use App\Models\Part;
use App\Models\PartFeedback;
use App\Models\PartImage;
use App\Models\User;
use App\Notifications\PartSubmittedNotification;
use App\Notifications\PartFeedbackNotification;
use App\Models\PartFile;
use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Tag;
use App\Models\PartManufacturer;
use App\Models\PartApplicationResource;
use App\Models\PartProjectCode;
use App\Models\PartDatasheet;
use App\Models\PartVendor;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Barryvdh\DomPDF\Facade\Pdf;

class PartController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('q', ''));
        $requestedKitIds = array_values(array_filter(array_map('intval', (array) $request->query('kits', []))));
        $kitsAsPrimaryResults = $requestedKitIds !== [];

        $partsQuery = Part::with(['category', 'manufacturer', 'tags', 'partImages'])
            ->published();

        // Search
        if ($search !== '') {
            $terms = array_filter(explode(' ', $search), function ($t) {
                return trim($t) !== '';
            });
            $partsQuery->where(function ($q) use ($terms) {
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
                            })
                            ->orWhereHas('kits', function ($k) use ($term) {
                                $k->where('kits.status', 'published')
                                    ->where(function ($kq) use ($term) {
                                        $kq->where('kits.name', 'like', "%{$term}%")
                                            ->orWhere('kits.description', 'like', "%{$term}%");
                                    });
                            });
                    });
                }
            });
            // Prioritize results where the search term is found in the name
            $partsQuery->orderByRaw("CASE WHEN name LIKE ? THEN 0 ELSE 1 END", ["%{$search}%"]);
        }

        // Category filter (multiple or singular)
        if ($categories = $request->query('categories') ?: $request->query('category')) {
            $categoryIds = is_array($categories) ? $categories : [$categories];
            $partsQuery->whereIn('category_id', $categoryIds);
        }

        // Manufacturer filter (multiple) – from part_manufacturers table
        if ($manufacturers = $request->query('manufacturers')) {
            $manufacturerNames = is_array($manufacturers) ? $manufacturers : [$manufacturers];
            $partsQuery->whereHas('partManufacturers', function ($query) use ($manufacturerNames) {
                $query->whereIn('manufacturer_name', $manufacturerNames);
            });
        }

        // Tags filter (multiple)
        if ($tags = $request->query('tags')) {
            $tagIds = is_array($tags) ? $tags : [$tags];
            $partsQuery->whereHas('tags', function ($query) use ($tagIds) {
                $query->whereIn('tags.id', $tagIds);
            });
        }

        // Kits filter on parts list: only when not browsing by kit (see $kitsAsPrimaryResults below).
        if (! $kitsAsPrimaryResults) {
            if ($kits = $request->query('kits')) {
                $kitIds = is_array($kits) ? $kits : [$kits];
                $kitIds = array_values(array_filter(array_map('intval', $kitIds)));
                if ($kitIds !== []) {
                    $partsQuery->whereHas('kits', function ($query) use ($kitIds) {
                        $query->where('kits.status', 'published')
                            ->whereIn('kits.id', $kitIds);
                    });
                }
            }
        }

        // Status filter
        if ($status = $request->query('status')) {
            $partsQuery->where('status', $status);
        }

        // Sort
        $sort = $request->query('sort', 'latest');
        switch ($sort) {
            case 'name_asc':
                $partsQuery->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $partsQuery->orderBy('name', 'desc');
                break;
            case 'oldest':
                $partsQuery->oldest();
                break;
            default:
                $partsQuery->latest();
        }

        if ($kitsAsPrimaryResults) {
            // Kit-first browse: show kit cards, not a flat list of components.
            $parts = Part::published()
                ->whereRaw('1 = 0')
                ->paginate(12)
                ->withQueryString();
        } else {
            $parts = $partsQuery->paginate(12)->withQueryString();
        }

        $filteredKits = collect();
        if ($kitsAsPrimaryResults) {
            $filteredKits = Kit::published()
                ->whereIn('id', $requestedKitIds)
                ->with(['parts' => static function ($q) {
                    $q->published()->with('partImages');
                }])
                ->get();

            $filteredKits = (match ($sort) {
                'name_asc' => $filteredKits->sortBy('name', SORT_NATURAL | SORT_FLAG_CASE),
                'name_desc' => $filteredKits->sortByDesc('name', SORT_NATURAL | SORT_FLAG_CASE),
                'oldest' => $filteredKits->sortBy('published_at'),
                default => $filteredKits->sortByDesc('published_at'),
            })->values();
        }

        $categories = Category::orderBy('name')->get();
        // Distinct manufacturer names from part_manufacturers (published parts only)
        $manufacturers = PartManufacturer::whereHas('part', function ($query) {
            $query->published();
        })->select('manufacturer_name')->distinct()->orderBy('manufacturer_name')->pluck('manufacturer_name');
        $tags = Tag::orderBy('name')->get();
        $kits = Kit::published()
            ->whereHas('parts', function ($q) {
                $q->published();
            })
            ->orderBy('name')
            ->get();
        $matchedKits = collect();

        if ($search !== '') {
            $matchedKits = Kit::published()
                ->with(['parts.partImages'])
                ->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                })
                ->latest('published_at')
                ->limit(3)
                ->get();
        }

        return view('parts.index', compact(
            'parts',
            'categories',
            'manufacturers',
            'tags',
            'kits',
            'matchedKits',
            'filteredKits',
            'kitsAsPrimaryResults'
        ));
    }

    public function show($category, $name = null, $part = null)
    {
        // If $part is null, we matched the simple route /parts/{part}
        // In that case, $category is actually the part identifier
        $partIdentifier = $part ?? $category;

        // Manually resolve the part since we're not using standard model binding anymore
        $partModel = new Part();
        $part = $partModel->resolveRouteBinding($partIdentifier);

        if (!$part) {
            abort(404);
        }

        // Check if part is soft deleted
        if ($part->trashed()) {
            // Show professional deleted message with dashboard link
            return view('parts.deleted', compact('part'));
        }

        // Rejected parts should never be visible to public
        if ($part->status === 'draft' && $part->rejected_at && !Auth::check()) {
            abort(404);
        }

        // Allow viewing if published, or if user is authenticated (can view their own pending/rejected parts or has vendor listing)
        if ($part->status !== 'published' && !Auth::check()) {
            abort(404);
        }

        // If part is pending/draft and user is authenticated, allow: creator, admin, or vendor who has a listing for this part
        if (in_array($part->status, ['pending', 'draft']) && Auth::check()) {
            $user = Auth::user();
            $isCreator = $part->created_by === $user->id;
            $isAdmin = $user->hasRole('admin');
            $hasVendorListing = $user->vendor_id && $part->partVendors()->where('vendor_id', $user->vendor_id)->exists();
            if (!$isCreator && !$isAdmin && !$hasVendorListing) {
                abort(404);
            }
        }

        $part->load([
            'category',
            'manufacturer',
            'creator',
            'tags',
            'partVendors.vendor',
            'partImages',
            'partFiles',
            'partDatasheets',
            'partApplicationResources',
            'partProjectCodes',
            'subcategory',
            'suggestion',
        ]);

        $contributorsMap = collect();

        // 1. Efficiently get counts from Suggestions and Feedback
        $suggestionCounts = \App\Models\Suggestion::selectRaw('user_id, name, email, count(*) as count')
            ->groupBy('user_id', 'name', 'email')
            ->get();
            
        $feedbackCounts = \App\Models\PartFeedback::selectRaw('user_id, name, email, count(*) as count')
            ->groupBy('user_id', 'name', 'email')
            ->get();

        // 2. Aggregate counts into a unified map
        $stats = [];
        
        $getContributorKey = function (?int $userId, ?string $email) {
            if ($userId) return 'u' . $userId;
            $email = trim(strtolower((string) $email));
            if ($email === '') return 'e.anonymous';
            return 'e.' . str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($email));
        };

        foreach ($suggestionCounts as $s) {
            $name = trim($s->name ?? ($s->user ? $s->user->name : ''));
            if (empty($name) || strlen($name) < 2) continue;
            
            $key = $getContributorKey($s->user_id, $s->email);
            if (!isset($stats[$key])) {
                $stats[$key] = ['name' => $name, 'count' => 0, 'key' => $key];
            }
            $stats[$key]['count'] += $s->count;
        }

        foreach ($feedbackCounts as $f) {
            $name = trim($f->name ?? ($f->user ? $f->user->name : ''));
            if (empty($name) || strlen($name) < 2) continue;
            
            $key = $getContributorKey($f->user_id, $f->email);
            if (!isset($stats[$key])) {
                $stats[$key] = ['name' => $name, 'count' => 0, 'key' => $key];
            }
            $stats[$key]['count'] += $f->count;
        }

        // 3. Convert to collection and sort by activity
        $sortedContributors = collect($stats)->sortByDesc('count')->values();

        // 4. Map to final objects for the view
        $partContributors = $sortedContributors->map(function($item, $index) {
            $contributor = new \stdClass();
            $contributor->display_name = $item['name'];
            $contributor->contribution_count = $item['count'];
            $contributor->key = $item['key'];
            // Rank top 5 based on total count
            $contributor->rank = $index < 5 ? $index + 1 : null;
            return $contributor;
        });

        return view('parts.show', compact('part', 'partContributors'));
    }

    public function submitFeedback(Request $request, Part $part)
    {
        // Only contributors can submit feedback; vendor and reviewer cannot
        if (Auth::check() && (Auth::user()->hasRole('vendor') || Auth::user()->hasRole('reviewer'))) {
            return back()->with('error', 'Feedback can only be submitted by contributors. Use your dashboard for other actions.');
        }

        $rules = [
            'message' => 'required|string|max:2000',
        ];
        if (!Auth::check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email:rfc,dns';
        }
        $validated = $request->validate($rules, [
            'email.email' => 'please check the email id and try again',
            'email.rfc' => 'please check the email id and try again',
            'email.dns' => 'please check the email id and try again',
        ]);

        // OTP Verification for guests
        if (!Auth::check()) {
            $otp = rand(100000, 999999);
            
            // Store in session
            session([
                'pending_feedback' => [
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'message' => $validated['message'],
                ],
                'feedback_otp' => $otp,
                'feedback_part_id' => $part->id,
                'feedback_otp_expires_at' => now()->addMinutes(5)
            ]);

            // Send email with OTP
            \Illuminate\Support\Facades\Mail::raw("Your OTP for feedback is: {$otp}", function ($message) use ($validated) {
                $message->to($validated['email'])
                        ->subject('Email Verification for Feedback');
            });

            return back()->with('show_otp_modal', true)->with('success', 'An OTP has been sent to your email. Please enter it to verify.');
        }


        $feedback = $part->partFeedback()->create([
            'user_id' => Auth::id(),
            'name' => Auth::check() ? Auth::user()->name : $validated['name'],
            'email' => Auth::check() ? Auth::user()->email : $validated['email'],
            'message' => $validated['message'],
        ]);

        $recipients = User::role(['admin', 'reviewer'])->get();
        foreach ($recipients as $recipient) {
            $url = $recipient->hasRole('admin') ? route('admin.feedback') : route('reviewer.feedback');
            $recipient->notify(new PartFeedbackNotification($feedback, $url));
        }

        return back()->with('success', 'Thank you! Your feedback has been submitted.');
    }

    public function verifyFeedback(Request $request, Part $part)
    {
        $request->validate([
            'otp' => 'required|string',
        ]);

        $sessionOtp = session('feedback_otp');
        $pendingFeedback = session('pending_feedback');
        $partId = session('feedback_part_id');
        $expiresAt = session('feedback_otp_expires_at');

        \Illuminate\Support\Facades\Log::info('OTP Verification Attempt', [
            'submitted_otp' => $request->otp,
            'session_otp' => $sessionOtp,
            'part_id' => $part->id,
            'session_part_id' => $partId,
            'has_pending' => !empty($pendingFeedback),
        ]);

        if (!$expiresAt || now()->isAfter($expiresAt)) {
            return back()->withErrors(['otp' => 'OTP has expired. Please request a new one.'])->with('show_otp_modal', true);
        }

        if ($request->otp != $sessionOtp || $part->id != $partId || !$pendingFeedback) {
            return back()->withErrors(['otp' => 'Invalid OTP.'])->with('show_otp_modal', true);
        }

        // Create feedback
        $feedback = $part->partFeedback()->create([
            'user_id' => null, // Guests only
            'name' => $pendingFeedback['name'],
            'email' => $pendingFeedback['email'],
            'message' => $pendingFeedback['message'],
        ]);

        // Clear session
        session()->forget(['pending_feedback', 'feedback_otp', 'feedback_part_id']);

        // Send notifications
        $recipients = User::role(['admin', 'reviewer'])->get();
        foreach ($recipients as $recipient) {
            $url = $recipient->hasRole('admin') ? route('admin.feedback') : route('reviewer.feedback');
            $recipient->notify(new \App\Notifications\PartFeedbackNotification($feedback, $url));
        }

        return back()->with('success', 'Thank you! Your feedback has been submitted.');
    }

    public function create(Request $request)
    {
        // Reviewers can only create parts from suggestions (use reviewer suggestions page)
        if (Auth::check() && Auth::user()->hasRole('reviewer') && !Auth::user()->hasRole('admin')) {
            return redirect()->route('reviewer.suggestions')
                ->with('info', 'Create a part from a viewer suggestion: use "Create part" on a suggestion row.');
        }

        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        $submittedPart = null;
        if ($request->has('submitted_part')) {
            $submittedPart = Part::with(['category', 'manufacturer', 'tags', 'partImages'])
                ->find($request->submitted_part);
            // Refresh to ensure latest data including images
            if ($submittedPart) {
                $submittedPart->refresh();
                $submittedPart->load(['partImages', 'partFiles']);
            }
        } elseif ($request->has('submitted_part_id')) {
            $submittedPart = Part::with(['category', 'manufacturer', 'tags', 'partImages'])
                ->find($request->submitted_part_id);
            // Refresh to ensure latest data including images
            if ($submittedPart) {
                $submittedPart->refresh();
                $submittedPart->load(['partImages', 'partFiles']);
            }
        } elseif (session('submitted_part_id')) {
            // Also check session for submitted part ID
            $submittedPart = Part::with(['category', 'manufacturer', 'tags', 'partImages'])
                ->find(session('submitted_part_id'));
            if ($submittedPart) {
                $submittedPart->refresh();
                $submittedPart->load(['partImages', 'partFiles']);
            }
        }

        return view('parts.create', compact('categories', 'manufacturers', 'tags', 'submittedPart'));
    }

    public function store(Request $request)
    {
        $rules = [
            'part_number' => 'required|string|max:20|unique:parts,part_number',
            'sku' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'subtitle' => 'required|string|max:40',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => [
                'nullable',
                'exists:subcategories,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->category_id) {
                        $exists = \App\Models\Subcategory::where('id', $value)
                            ->where('category_id', $request->category_id)
                            ->exists();
                        if (!$exists) {
                            $fail('The selected subcategory does not belong to the selected category.');
                        }
                    }
                },
            ],
            'specification' => 'nullable|string',
            'specifications' => 'nullable|array',
            'specifications.*.key' => 'required_with:specifications.*.value|nullable|string|max:255',
            'specifications.*.value' => 'required_with:specifications.*.key|nullable|string|max:2000',
            
            // Manufacturers (Repeatable) — optional at create; can be filled on edit
            'manufacturers' => 'nullable|array',
            'manufacturers.*.manufacturer_name' => 'nullable|string|max:255',
            'manufacturers.*.manufacturer_part_number' => 'nullable|string|max:255',
            
            // Application Resources (Repeatable)
            'app_resources' => 'nullable|array',
            'app_resources.*.description' => 'nullable|required_with:app_resources.*.url|string|max:255',
            'app_resources.*.url' => 'nullable|required_with:app_resources.*.description|url',
            
            // Datasheets (Link Only)
            'datasheets' => 'nullable|array',
            'datasheets.*.source_name' => 'nullable|required_with:datasheets.*.url|string|max:255',
            'datasheets.*.url' => 'nullable|required_with:datasheets.*.source_name|url',
            
            // Tags
            'tags_input' => 'nullable|string',
            
            // Application Note
            'application_note' => 'nullable|string|max:5000',
            
            // Images
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url',
        ];

        $rules['description'] = 'nullable|string';

        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('reviewer')) {
            $rules['vendor_listings'] = 'nullable|array';
            $rules['vendor_listings.*.name'] = 'nullable|required_with:vendor_listings.*.url|string|max:255';
            $rules['vendor_listings.*.url'] = 'nullable|required_with:vendor_listings.*.name|url|max:500';
            $rules['vendor_listings.*.id'] = 'nullable|integer';
        }

        $validated = $request->validate($rules);

        try {
            $this->assertPartHasAtLeastOneImage($request);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        $newLocalCount = $request->hasFile('images') ? count($request->file('images')) : 0;
        $newExternalCount = $request->filled('image_urls') ? count(array_filter($request->image_urls)) : 0;
        
        if (($newLocalCount + $newExternalCount) > 5) {
             return back()->withErrors(['images' => 'Maximum 5 images allowed per part.'])->withInput();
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

        // Generate slug
        $slug = Str::slug($validated['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (Part::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        // Create Part
        $part = Part::create([
            'part_number' => $validated['part_number'],
            'sku' => $validated['sku'] ?? null,
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'specification' => $specification,
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'application_note' => $validated['application_note'] ?? null,
            'status' => 'pending',
            'submitted_at' => now(),
            'created_by' => Auth::id(),
            // Legacy fields - null or filled later
            'manufacturer_id' => null, 
        ]);


        // Handle Manufacturers (when provided)
        foreach ($validated['manufacturers'] ?? [] as $index => $mfg) {
            $mfgName = trim($mfg['manufacturer_name'] ?? '');
            $mfgPart = trim($mfg['manufacturer_part_number'] ?? '');
            if ($mfgName === '' && $mfgPart === '') {
                continue;
            }
            // Try to find existing manufacturer to link
            $existingMfg = $mfgName !== '' ? Manufacturer::where('name', $mfgName)->first() : null;
            
            $part->partManufacturers()->create([
                'manufacturer_id' => $existingMfg ? $existingMfg->id : null,
                'manufacturer_name' => $mfgName ?: null,
                'manufacturer_part_number' => $mfgPart ?: null,
                'is_primary' => $index === 0
            ]);
            
            // Set legacy manufacturer_id for backward compatibility
            if ($index === 0 && $existingMfg) {
                $part->update(['manufacturer_id' => $existingMfg->id]);
            }
        }

        // Handle Tags (Free text)
        if ($request->filled('tags_input')) {
            $tagNames = array_map('trim', explode(',', $request->tags_input));
            $tagIds = [];
            foreach ($tagNames as $tagName) {
                if (empty($tagName)) continue;
                // Find or create tag case-insensitively ideally, but simple for now
                $tag = Tag::firstOrCreate(['name' => $tagName], ['slug' => Str::slug($tagName)]);
                $tagIds[] = $tag->id;
            }
            $part->tags()->sync($tagIds);
        }

        // Handle App Resources
        if (!empty($validated['app_resources'])) {
            foreach ($validated['app_resources'] as $index => $res) {
                $description = trim($res['description'] ?? '');
                $url = trim($res['url'] ?? '');
                if ($description === '' && $url === '') {
                    continue;
                }

                $part->partApplicationResources()->create([
                    'description' => $description,
                    'url' => $url,
                    'sort_order' => $index
                ]);
            }
        }

        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('reviewer')) {
            $this->syncVendorListings($part, $request->input('vendor_listings', []), Auth::user());
        }

        // Handle Datasheets
        if (!empty($validated['datasheets'])) {
            foreach ($validated['datasheets'] as $ds) {
                $sourceName = trim($ds['source_name'] ?? '');
                $url = trim($ds['url'] ?? '');
                if ($sourceName === '' && $url === '') {
                    continue;
                }

                $part->partDatasheets()->create([
                    'source_name' => $sourceName,
                    'url' => $url
                ]);
                
                // Set legacy datasheet_source for first one
                if (!$part->datasheet_source) {
                    $part->update(['datasheet_source' => $url]);
                }
            }
        }

        // Handle Images
        $imageCount = 0;
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $imageFile) {
                $path = $imageFile->store('parts/images', 'public');
                
                $part->partImages()->create([
                    'path' => $path,
                    'uploaded_by' => Auth::id(),
                    'sort_order' => $imageCount,
                    'disk' => 'public'
                ]);
                
                // Update legacy link for first image
                if ($imageCount === 0) {
                     $imageUrl = Storage::disk('public')->url($path);
                     $part->update([
                        'source_link' => $imageUrl,
                        'image_path' => $path,
                        'image_source' => 'local',
                    ]);
                }
                $imageCount++;
            }
        }

        // Handle External Image URLs
        if ($request->filled('image_urls')) {
            foreach ($request->image_urls as $index => $url) {
                if (empty($url)) continue;
                
                $part->partImages()->create([
                    'path' => null,
                    'disk' => null,
                    'url' => $url, // Legacy
                    'external_url' => $url, // New
                    'type' => 'external', // New
                    'uploaded_by' => Auth::id(),
                    'sort_order' => $imageCount,
                    'status' => 'pending',
                ]);

                // Update legacy link if no image yet
                if ($imageCount === 0) {
                    $part->update([
                        'source_link' => $url,
                        'image_source' => 'external',
                    ]);
                }
                $imageCount++;
            }
        }

        $part->refresh();

        // Notify admins of new part submission
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new PartSubmittedNotification($part));
        }
        
        // Redirect
        if (Auth::user()->hasRole('admin')) {
             return redirect()->route('parts.index')
                ->with('success', 'Part submitted successfully! ID: ' . $part->part_number);
        }

        return redirect()->route('parts.create')
            ->with('success', 'Part submitted successfully! ID: ' . $part->part_number);
    }

    public function edit(Part $part)
    {
        try {
            $this->authorize('update', $part);
        } catch (\Illuminate\Auth\Access\AuthorizationException $e) {
            abort(403, 'You do not have permission to edit this part.');
        }

        $categories = Category::orderBy('name')->get();
        $manufacturers = Manufacturer::orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();
        
        // Refresh to get latest data
        $part->refresh();
        $part->load([
            'tags',
            'partImages',
            'partFiles',
            'category',
            'manufacturer',
            'partManufacturers',
            'partApplicationResources',
            'partProjectCodes',
            'partDatasheets',
            'partVendors.vendor',
        ]);

        return view('parts.edit', compact('part', 'categories', 'manufacturers', 'tags'));
    }

    public function update(Request $request, Part $part)
    {
        $this->authorize('update', $part);
        
        // Load relationships to ensure we can access partImages
        $part->load('partImages');

        $rules = [
            'part_number' => 'required|string|max:20|unique:parts,part_number,' . $part->id,
            'sku' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'subtitle' => 'required|string|max:40',
            'description' => 'nullable|string',
            'specification' => 'nullable|string',
            'specifications' => 'nullable|array',
            'specifications.*.key' => 'required_with:specifications.*.value|nullable|string|max:255',
            'specifications.*.value' => 'required_with:specifications.*.key|nullable|string|max:2000',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => [
                'nullable',
                'exists:subcategories,id',
                function ($attribute, $value, $fail) use ($request) {
                    if ($value && $request->category_id) {
                        $exists = \App\Models\Subcategory::where('id', $value)
                            ->where('category_id', $request->category_id)
                            ->exists();
                        if (!$exists) {
                            $fail('The selected subcategory does not belong to the selected category.');
                        }
                    }
                },
            ],
            
            // Manufacturers (Repeatable) — optional at create; can be filled on edit
            'manufacturers' => 'nullable|array',
            'manufacturers.*.manufacturer_name' => 'nullable|string|max:255',
            'manufacturers.*.manufacturer_part_number' => 'nullable|string|max:255',
            
            // Application Resources (Repeatable)
            'app_resources' => 'nullable|array',
            'app_resources.*.description' => 'nullable|required_with:app_resources.*.url|string|max:255',
            'app_resources.*.url' => 'nullable|required_with:app_resources.*.description|url',

            'datasheets' => 'nullable|array',
            'datasheets.*.source_name' => 'nullable|required_with:datasheets.*.url|string|max:255',
            'datasheets.*.url' => 'nullable|required_with:datasheets.*.source_name|url',
            
            // Tags
            'tags_input' => 'nullable|string',
            
            // Application Note
            'application_note' => 'nullable|string|max:5000',
            
            // Images
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'image_urls' => 'nullable|array',
            'image_urls.*' => 'nullable|url',
            
            // Files (Legacy/Storage)
            'files' => 'nullable|array',
            'files.*' => 'file|max:10240',
        ];

        // Admin-only: allow status change
        if (Auth::user()->hasRole('admin')) {
            $rules['status'] = 'nullable|in:draft,pending,published,rejected';
        }

        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('reviewer')) {
            $rules['vendor_listings'] = 'nullable|array';
            $rules['vendor_listings.*.name'] = 'nullable|required_with:vendor_listings.*.url|string|max:255';
            $rules['vendor_listings.*.url'] = 'nullable|required_with:vendor_listings.*.name|url|max:500';
            $rules['vendor_listings.*.id'] = 'nullable|integer';
        }

        $validated = $request->validate($rules);

        try {
            $this->assertPartHasAtLeastOneImage($request, $part);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        // Server-side Image Count Validation
        $currentImageCount = $part->partImages()->count();
        $newLocalCount = $request->hasFile('images') ? count($request->file('images')) : 0;
        $newExternalCount = $request->filled('image_urls') ? count(array_filter($request->image_urls)) : 0;
        
        if (($currentImageCount + $newLocalCount + $newExternalCount) > 5) {
             return back()->withErrors(['images' => 'Maximum 5 images allowed per part (existing + new).'])->withInput();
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

        // Generate slug from name if name changed
        $slug = $part->slug;
        if ($part->name !== $validated['name']) {
            $slug = Str::slug($validated['name']);
            $originalSlug = $slug;
            $counter = 1;
            
            // Ensure slug is unique (excluding current part)
            while (Part::where('slug', $slug)->where('id', '!=', $part->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $updateData = [
            'part_number' => $validated['part_number'],
            'sku' => $validated['sku'] ?? null,
            'name' => $validated['name'],
            'subtitle' => $validated['subtitle'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'specification' => $specification,
            'category_id' => $validated['category_id'],
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'application_note' => $validated['application_note'] ?? null,
        ];

        // Admin-only: apply status change with appropriate timestamps
        if (Auth::user()->hasRole('admin') && isset($validated['status'])) {
            $newStatus = $validated['status'];
            $updateData['status'] = $newStatus;
            if ($newStatus === 'published' && $part->status !== 'published') {
                $updateData['approved_at'] = now();
                $updateData['approved_by'] = Auth::id();
                $updateData['published_at'] = now();
            } elseif ($newStatus === 'rejected' && $part->status !== 'rejected') {
                $updateData['rejected_at'] = now();
            }
        }

        $part->update($updateData);

        // Sync Manufacturers (only when at least one non-empty row is submitted)
        $manufacturersInput = $validated['manufacturers'] ?? [];
        $hasValidManufacturer = collect($manufacturersInput)->contains(function ($m) {
            return filled(trim($m['manufacturer_name'] ?? '')) || filled(trim($m['manufacturer_part_number'] ?? ''));
        });
        if ($hasValidManufacturer) {
            $part->partManufacturers()->delete();
            foreach ($manufacturersInput as $index => $mfg) {
                $mfgName = trim($mfg['manufacturer_name'] ?? '');
                $mfgPart = trim($mfg['manufacturer_part_number'] ?? '');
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

                if ($index === 0 && $existingMfg) {
                    $part->update(['manufacturer_id' => $existingMfg->id]);
                }
            }
        }
        // Sync Application Resources
        $part->partApplicationResources()->delete();
        if (!empty($validated['app_resources'])) {
            foreach ($validated['app_resources'] as $index => $res) {
                $description = trim($res['description'] ?? '');
                $url = trim($res['url'] ?? '');
                if ($description === '' && $url === '') {
                    continue;
                }

                $part->partApplicationResources()->create([
                    'description' => $description,
                    'url' => $url,
                    'sort_order' => $index
                ]);
            }
        }
        
        if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('reviewer')) {
            $this->syncVendorListings($part, $request->input('vendor_listings', []), Auth::user());
        }

        // Sync Datasheets (Links)
        $part->partDatasheets()->delete();
        if (!empty($validated['datasheets'])) {
            foreach ($validated['datasheets'] as $index => $ds) {
                $sourceName = trim($ds['source_name'] ?? '');
                $url = trim($ds['url'] ?? '');
                if ($sourceName === '' && $url === '') {
                    continue;
                }

                $part->partDatasheets()->create([
                    'source_name' => $sourceName,
                    'url' => $url,
                    'sort_order' => $index
                ]);
                if ($part->datasheet_source === null) {
                    $part->update(['datasheet_source' => $url]);
                }
            }
        }

        // Sync Tags (Free text)
        if ($request->filled('tags_input')) {
            $tagNames = array_map('trim', explode(',', $request->tags_input));
            $tagIds = [];
            foreach ($tagNames as $tagName) {
                if (empty($tagName)) continue;
                $tag = Tag::firstOrCreate(['name' => $tagName], ['slug' => Str::slug($tagName)]);
                $tagIds[] = $tag->id;
            }
            $part->tags()->sync($tagIds);
        }

        // Handle Multiple Images (Local)
        $imageCount = $part->partImages()->max('sort_order') + 1;
        
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                // Generate unique filename
                $extension = $imageFile->getClientOriginalExtension();
                $filename = Str::uuid() . '.' . $extension;
                
                // Store file
                $path = $imageFile->storeAs('parts/images', $filename, 'public');
                
                // Create DB record
                $part->partImages()->create([
                    'path' => $path,
                    'disk' => 'public',
                    'type' => 'local',
                    'status' => 'pending', // Default to pending
                    'uploaded_by' => Auth::id(),
                    'sort_order' => $imageCount++,
                ]);
                
                // Legacy compatibility: Update first image links if missing
                if (!$part->image_path && $part->partImages()->count() === 1) {
                     $imageUrl = Storage::disk('public')->url($path);
                     $part->update([
                        'source_link' => $imageUrl,
                        'image_path' => $path,
                        'image_source' => 'local',
                    ]);
                }
            }
        }

        // Handle External Image URLs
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
                if (!$part->source_link && $part->partImages()->count() === 1) {
                    $part->update([
                        'source_link' => $url,
                        'image_source' => 'external',
                    ]);
                }
            }
        }

            // Handle file uploads (datasheets)
        $uploadedFilesCount = 0;
        if ($request->hasFile('files')) {
            $files = $request->file('files');
            $firstDatasheetUrl = null;
            foreach ($files as $index => $file) {
                if ($file && $file->isValid()) {
                    try {
                        $path = $file->store('parts/files', 'public');
                        $fileUrl = Storage::disk('public')->url($path);
                        
                        // Store first datasheet URL in datasheet_source
                        if ($index === 0) {
                            $firstDatasheetUrl = $fileUrl;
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
                        $uploadedFilesCount++;
                    } catch (\Exception $e) {
                        Log::error('File upload error: ' . $e->getMessage());
                    }
                }
            }
            
            // Update datasheet_source with first datasheet URL
            if ($firstDatasheetUrl) {
                $part->update(['datasheet_source' => $firstDatasheetUrl]);
            }
        }

        // Refresh relationships to ensure updated images are available
        $part->refresh();
        $part->load(['partImages', 'partFiles']);
        
        $message = 'Part updated successfully.';
        if ($uploadedFilesCount > 0) {
            $message .= ' ' . $uploadedFilesCount . ' datasheet(s) uploaded.';
        }

        // Redirect based on user role - success only, errors stay on edit page
        if (Auth::user()->hasRole('admin')) {
            $source = $request->input('source');
            if ($source === 'pending') {
                return redirect()->route('admin.pending')->with('success', $message);
            } elseif ($source === 'approved') {
                return redirect()->route('admin.approved')->with('success', $message);
            } elseif ($source === 'rejected') {
                return redirect()->route('admin.rejected')->with('success', $message);
            }

            return redirect()->route('parts.edit', $part)
                ->with('success', $message);
        } elseif (Auth::user()->hasRole('reviewer')) {
            return redirect()->route('reviewer.dashboard')
                ->with('success', $message);
        }

        // Fallback: redirect back to edit page
        return redirect()->route('parts.edit', $part)
            ->with('success', $message);
    }

    public function submit(Part $part)
    {
        $this->authorize('submit', $part);

        $part->update([
            'status' => 'pending',
            'submitted_at' => now(),
        ]);

        return redirect()->back()
            ->with('success', 'Part submitted for approval.');
    }

    public function destroy(Part $part)
    {
        $this->authorize('delete', $part);

        try {
            // Delete associated images and files
            foreach ($part->partImages as $image) {
                if ($image->path && Storage::disk($image->disk ?? 'public')->exists($image->path)) {
                    Storage::disk($image->disk ?? 'public')->delete($image->path);
                }
                $image->delete();
            }

            foreach ($part->partFiles as $file) {
                if ($file->path && Storage::disk($file->disk ?? 'public')->exists($file->path)) {
                    Storage::disk($file->disk ?? 'public')->delete($file->path);
                }
                $file->delete();
            }

            // Delete the part
            $part->delete();

            // Redirect based on user role
            if (Auth::user()->hasRole('admin')) {
                return redirect()->route('admin.dashboard')
                    ->with('success', 'Part deleted successfully.');
            }

            if (Auth::user()->hasRole('vendor')) {
                return redirect()->route('vendor.dashboard')
                    ->with('success', 'Part deleted successfully.');
            }

            return redirect()->route('reviewer.dashboard')
                ->with('success', 'Part deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting part: ' . $e->getMessage(), [
                'part_id' => $part->id,
                'user_id' => Auth::id(),
                'exception' => $e->getTraceAsString()
            ]);

            $redirectRoute = 'reviewer.dashboard';
            if (Auth::user()->hasRole('admin')) {
                $redirectRoute = 'admin.dashboard';
            } elseif (Auth::user()->hasRole('vendor')) {
                $redirectRoute = 'vendor.dashboard';
            }
            
            return redirect()->route($redirectRoute)
                ->with('error', 'Failed to delete part. Please try again or contact support.');
        }
    }

    public function deleteImage(Request $request, $partId, $imageId)
    {
        try {
            // Convert to integers if they're strings
            $partId = is_numeric($partId) ? (int)$partId : $partId;
            $imageId = is_numeric($imageId) ? (int)$imageId : $imageId;
            
            // Handle route model binding if models were passed
            if ($partId instanceof Part) {
                $partId = $partId->id;
            }
            if ($imageId instanceof PartImage) {
                $imageId = $imageId->id;
            }
            
            // Find the image first
            $imageModel = PartImage::findOrFail($imageId);
            
            // Try to find the part, but don't fail if it doesn't exist
            $partModel = Part::find($partId);
            
            // If part doesn't exist, check if user owns the image directly
            if (!$partModel) {
                // Check if the image's part_id matches the requested part_id
                if ($imageModel->part_id != $partId) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Image does not belong to this part.'
                        ], 403);
                    }
                    abort(403, 'Image does not belong to this part.');
                }
                
                // If part is deleted but image exists, check if user can delete it
                // Allow deletion if user created the image or is admin
                if ($imageModel->uploaded_by !== Auth::id() && !Auth::user()->hasRole('admin')) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'You do not have permission to delete this image.'
                        ], 403);
                    }
                    abort(403);
                }
            } else {
                // Part exists, use normal authorization
                $this->authorize('update', $partModel);
                
                // Ensure the image belongs to this part
                if ($imageModel->part_id !== $partModel->id) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Image does not belong to this part.'
                        ], 403);
                    }
                    abort(403);
                }
            }

        // Delete the file from storage
        if ($imageModel->path && Storage::disk($imageModel->disk ?? 'public')->exists($imageModel->path)) {
            Storage::disk($imageModel->disk ?? 'public')->delete($imageModel->path);
        }

        // If part exists, update source_link if needed
        if ($partModel) {
            // If this was the first image and it's in source_link, clear source_link
            if ($partModel->source_link && $imageModel->url && $partModel->source_link === $imageModel->url) {
                $nextImage = $partModel->partImages()->where('id', '!=', $imageModel->id)->orderBy('sort_order')->first();
                if ($nextImage && $nextImage->url) {
                    $partModel->update(['source_link' => $nextImage->url]);
                } else {
                    $partModel->update(['source_link' => null]);
                }
            }
        }

        $imageModel->delete();

        // If this is an AJAX request, return JSON response
        if ($request->expectsJson() || $request->ajax()) {
            $remainingImages = 0;
            if ($partModel) {
                $partModel->refresh();
                $remainingImages = $partModel->partImages()->count();
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Image deleted successfully.',
                'remaining_images' => $remainingImages
            ]);
        }
        
        // Determine redirect URL based on referer
        if ($partModel) {
            $referer = $request->header('referer');
            if ($referer && str_contains($referer, '/reviewer/parts/')) {
                return redirect()->route('reviewer.parts.edit', $partModel)
                    ->with('success', 'Image deleted successfully.');
            }
        }
        
        return redirect()->back()
            ->with('success', 'Image deleted successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error('Model not found when deleting image: ' . $e->getMessage(), [
                'part_id' => $partId,
                'image_id' => $imageId,
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Part or image not found. Please refresh the page and try again.'
                ], 404);
            }
            
            return redirect()->back()
                ->with('error', 'Part or image not found.');
        } catch (\Exception $e) {
            Log::error('Error deleting image: ' . $e->getMessage(), [
                'part_id' => $partId,
                'image_id' => $imageId,
                'exception' => $e->getTraceAsString()
            ]);
            
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete image: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Failed to delete image. Please try again.');
        }
    }

    public function deleteFile(Part $part, int $fileId)
    {
        try {
            $this->authorize('update', $part);

            $file = PartFile::where('id', $fileId)->where('part_id', $part->id)->first();
            if (!$file) {
                if (request()->wantsJson() || request()->ajax()) {
                    return response()->json(['message' => 'File not found or already deleted.'], 404);
                }
                return redirect()->back()->with('error', 'File not found or already deleted.');
            }

            // Get the file URL before deletion (for checking if it's in datasheet_source)
            $fileUrl = null;
            if ($file->source_url) {
                $fileUrl = $file->source_url;
            } elseif ($file->path) {
                $fileUrl = Storage::disk($file->disk ?? 'public')->url($file->path);
            }

            // Delete the file from storage
            if ($file->path && Storage::disk($file->disk ?? 'public')->exists($file->path)) {
                Storage::disk($file->disk ?? 'public')->delete($file->path);
            }

            $file->delete();

            // Update datasheet_source if this file was referenced
            if ($file->type === 'datasheet') {
                // Check if this datasheet URL matches the datasheet_source
                if ($part->datasheet_source && $fileUrl && $part->datasheet_source === $fileUrl) {
                    // Find the next available datasheet
                    $nextDatasheet = $part->partFiles()
                        ->where('type', 'datasheet')
                        ->where('id', '!=', $file->id)
                        ->first();
                    
                    if ($nextDatasheet) {
                        // Update to next datasheet URL
                        $nextUrl = null;
                        if ($nextDatasheet->source_url) {
                            $nextUrl = $nextDatasheet->source_url;
                        } elseif ($nextDatasheet->path) {
                            $nextUrl = Storage::disk($nextDatasheet->disk ?? 'public')->url($nextDatasheet->path);
                        }
                        if ($nextUrl) {
                            $part->update(['datasheet_source' => $nextUrl]);
                        }
                    } else {
                        // No more datasheets, clear datasheet_source
                        $part->update(['datasheet_source' => null]);
                    }
                }
            }

            $part->refresh();

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'File deleted successfully.']);
            }

            $referer = request()->header('referer');
            if ($referer && str_contains($referer, '/reviewer/parts/')) {
                return redirect()->route('reviewer.parts.edit', $part)
                    ->with('success', 'File deleted successfully.');
            }

            return redirect()->back()
                ->with('success', 'File deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting file: ' . $e->getMessage(), [
                'part_id' => $part->id,
                'file_id' => $file->id ?? null,
                'exception' => $e->getTraceAsString()
            ]);

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete file. Please try again.'], 500);
            }

            return redirect()->back()
                ->with('error', 'Failed to delete file. Please try again.');
        }
    }

    public function export(Request $request)
    {
        $format = $request->get('format', 'csv');
        
        // Get all parts with same filters as index (eager-load relations used by CSV/PDF export)
        $partsQuery = Part::with([
            'category',
            'subcategory',
            'manufacturer',
            'tags',
            'partImages',
            'partManufacturers',
            'partDatasheets',
            'partApplicationResources',
            'partProjectCodes',
        ])
            ->published();

        // Apply same filters as index method
        if ($search = $request->query('q')) {
            $partsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('keywords', 'like', "%{$search}%");
            });
        }

        if ($categories = $request->query('categories')) {
            $categoryIds = is_array($categories) ? $categories : [$categories];
            $partsQuery->whereIn('category_id', $categoryIds);
        }

        if ($manufacturers = $request->query('manufacturers')) {
            $manufacturerNames = is_array($manufacturers) ? $manufacturers : [$manufacturers];
            $partsQuery->whereHas('partManufacturers', function ($query) use ($manufacturerNames) {
                $query->whereIn('manufacturer_name', $manufacturerNames);
            });
        }

        if ($tags = $request->query('tags')) {
            $tagIds = is_array($tags) ? $tags : [$tags];
            $partsQuery->whereHas('tags', function ($query) use ($tagIds) {
                $query->whereIn('tags.id', $tagIds);
            });
        }

        if ($kits = $request->query('kits')) {
            $kitIds = is_array($kits) ? $kits : [$kits];
            $kitIds = array_values(array_filter(array_map('intval', $kitIds)));
            if ($kitIds !== []) {
                $partsQuery->whereHas('kits', function ($query) use ($kitIds) {
                    $query->where('kits.status', 'published')
                        ->whereIn('kits.id', $kitIds);
                });
            }
        }

        $parts = $partsQuery->orderBy('part_number')->get();

        $filename = 'parts_export_' . date('Y-m-d_His') . '.' . $format;

        if ($format === 'csv') {
            return $this->exportCsv($parts, $filename);
        } elseif ($format === 'pdf') {
            return $this->exportPdf($parts, $filename);
        } else {
            return $this->exportCsv($parts, $filename);
        }
    }

    private function exportCsv($parts, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        return new StreamedResponse(function () use ($parts) {
            $file = fopen('php://output', 'w');
            
            // Add CSV headers
            fputcsv($file, [
                'Part Number',
                'Internal Entry ID',
                'Name',
                'Category',
                'Subcategory',
                'Manufacturers',
                'Manufacturer Part Numbers',
                'Description',
                'Application Note',
                'Specification',
                'Tags',
                'Status',
                'Datasheet URLs',
                'Resource URLs',
                'Project Codes',
                'Created At'
            ]);

            // Add data rows
            foreach ($parts as $part) {
                $tags = $part->tags->pluck('name')->join(', ');
                $mfrNames = $part->partManufacturers->pluck('manufacturer_name')->join(', ');
                $mfrPartNums = $part->partManufacturers->pluck('manufacturer_part_number')->join(', ');
                $datasheets = $part->partDatasheets->pluck('url')->filter()->join('; ');
                $resources = $part->partApplicationResources->pluck('url')->filter()->join('; ');
                $projectCodes = $part->partProjectCodes->map(function ($pc) {
                    return "{$pc->text}: {$pc->link}";
                })->join('; ');

                fputcsv($file, [
                    $part->part_number,
                    $part->serial_id ?: '',
                    $part->name,
                    $part->category?->display_name ?? 'N/A',
                    $part->subcategory?->name ?? 'N/A',
                    $mfrNames ?: ($part->manufacturer ? $part->manufacturer->name : 'N/A'),
                    $mfrPartNums ?: 'N/A',
                    strip_tags($part->description ?? ''),
                    strip_tags($part->application_note ?? ''),
                    strip_tags($part->specification ?? ''),
                    $tags,
                    $part->status,
                    $datasheets,
                    $resources,
                    $projectCodes,
                    $part->created_at ? $part->created_at->format('Y-m-d H:i:s') : ''
                ]);
            }

            fclose($file);
        }, 200, $headers);
    }

    private function exportPdf($parts, $filename)
    {
        try {
            // Use DomPDF to generate proper PDF
            $pdf = Pdf::loadView('parts.export-pdf', compact('parts'));
            $pdf->setPaper('a4', 'landscape');
            $pdf->setOption('enable-local-file-access', true);
            // Images are embedded as data URIs; avoid HTTP fetches (slow/hangs and blocks the dev server)
            $pdf->setOption('isRemoteEnabled', false);
            
            // Force download instead of displaying
            return $pdf->download($filename);
        } catch (\Exception $e) {
            Log::error('PDF generation error: ' . $e->getMessage());
            
            // Fallback: Return HTML file that can be printed to PDF
            $html = view('parts.export-pdf', compact('parts'))->render();
            $htmlFilename = str_replace('.pdf', '.html', $filename);
            return response($html)
                ->header('Content-Type', 'text/html; charset=utf-8')
                ->header('Content-Disposition', 'attachment; filename="' . $htmlFilename . '"');
        }
    }

    public function downloadPdf(Part $part)
    {
        $part->load(['category', 'subcategory', 'manufacturer', 'tags', 'partImages', 'partDatasheets', 'partManufacturers', 'partApplicationResources', 'partProjectCodes', 'creator']);
        
        try {
            $pdf = Pdf::loadView('parts.datasheet-pdf', compact('part'));
            $pdf->setPaper('a4', 'portrait');
            $pdf->setOption('enable-local-file-access', true);
            $pdf->setOption('isRemoteEnabled', true);
            
            return $pdf->download($part->part_number . '.pdf');
        } catch (\Exception $e) {
            Log::error('Single PDF generation error: ' . $e->getMessage());
            return view('parts.datasheet-pdf', compact('part'));
        }
    }

    public function downloadCsv(Part $part)
    {
        $part->load(['category', 'subcategory', 'tags', 'partManufacturers', 'partDatasheets', 'partApplicationResources', 'partProjectCodes']);
        $filename = $part->part_number . '_details.csv';
        return $this->exportCsv(collect([$part]), $filename);
    }

    public function apiSearchByTag(Request $request)
    {
        $query = Part::published()->with(['tags', 'category', 'manufacturer', 'partImages']);

        if ($tagId = $request->query('tag_id')) {
            $query->whereHas('tags', function ($q) use ($tagId) {
                $q->where('tags.id', $tagId);
            });
        } elseif ($search = $request->query('q')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('part_number', 'like', "%{$search}%")
                    ->orWhere('specification', 'like', "%{$search}%")
                    ->orWhereHas('partManufacturers', function ($m) use ($search) {
                        $m->where('manufacturer_name', 'like', "%{$search}%")
                          ->orWhere('manufacturer_part_number', 'like', "%{$search}%");
                    });
            });
        } else {
            return response()->json([]);
        }

        $parts = $query->limit(5)->get()->map(function ($part) {
            return [
                'id' => $part->id,
                'part_number' => $part->part_number,
                'name' => \Illuminate\Support\Str::limit($part->name, 40),
                'thumb' => resolve_part_image($part),
                'url' => route('parts.show.simple', $part->id),
            ];
        });

        return response()->json($parts);
    }

    private function syncVendorListings(Part $part, ?array $listings, User $user): void
    {
        $listings = $listings ?? [];
        $existingIds = $part->partVendors()->pluck('id')->all();
        $keptIds = [];

        foreach ($listings as $listing) {
            $name = trim($listing['name'] ?? '');
            $url = trim($listing['url'] ?? '');
            if ($name === '' || $url === '') {
                continue;
            }

            $vendor = Vendor::where('name', $name)->first();
            if (!$vendor) {
                $slug = Str::slug($name);
                $originalSlug = $slug;
                $counter = 1;
                while (Vendor::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter++;
                }
                $vendor = Vendor::create([
                    'name' => $name,
                    'slug' => $slug,
                    'is_active' => true,
                ]);
            }

            $data = [
                'vendor_id' => $vendor->id,
                'vendor_company_name' => $name,
                'product_url' => $url,
                'vendor_part_number' => $part->part_number,
                'vendor_sku' => null,
            ];

            if (!empty($listing['id'])) {
                $partVendor = PartVendor::where('part_id', $part->id)->find($listing['id']);
                if ($partVendor) {
                    $partVendor->update($data);
                    $keptIds[] = $partVendor->id;
                    continue;
                }
            }

            $partVendor = PartVendor::create(array_merge($data, [
                'part_id' => $part->id,
                'status' => $user->hasRole('admin') ? 'approved' : 'pending',
                'submitted_by' => $user->id,
                'submitted_at' => now(),
                'approved_by' => $user->hasRole('admin') ? $user->id : null,
                'approved_at' => $user->hasRole('admin') ? now() : null,
                'is_active' => true,
            ]));
            $keptIds[] = $partVendor->id;
        }

        $toDelete = array_diff($existingIds, $keptIds);
        if (!empty($toDelete)) {
            PartVendor::where('part_id', $part->id)->whereIn('id', $toDelete)->delete();
        }
    }

    /**
     * Minimum required media for part create/update: at least one image (upload or URL).
     */
    private function assertPartHasAtLeastOneImage(Request $request, ?Part $part = null): void
    {
        $newLocal = $request->hasFile('images') ? count($request->file('images')) : 0;
        $newExternal = 0;
        if ($request->has('image_urls')) {
            $newExternal = count(array_filter((array) $request->image_urls, fn ($u) => filled(trim((string) $u))));
        }
        $existing = $part ? $part->partImages()->count() : 0;

        if ($newLocal + $newExternal + $existing < 1) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'images' => 'At least one part image is required.',
            ]);
        }
    }
}

