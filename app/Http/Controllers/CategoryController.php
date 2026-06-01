<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * List all categories. Used by reviewer and admin.
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('parts')->orderBy('name')->get();
        $indexRoute = $request->route()->getName();
        $prefix = str_starts_with($indexRoute, 'admin.') ? 'admin' : 'reviewer';
        $dashboardRoute = $prefix === 'admin' ? route('admin.dashboard') : route('reviewer.dashboard');
        $createRoute = $prefix === 'admin' ? route('admin.categories.create') : route('reviewer.categories.create');
        $storeRoute = $prefix === 'admin' ? route('admin.categories.store') : route('reviewer.categories.store');

        return view('categories.index', compact('categories', 'dashboardRoute', 'createRoute', 'storeRoute', 'prefix'));
    }

    /**
     * Show form to add a new category.
     */
    public function create(Request $request)
    {
        $createRoute = $request->route()->getName();
        $prefix = str_starts_with($createRoute, 'admin.') ? 'admin' : 'reviewer';
        $dashboardRoute = $prefix === 'admin' ? route('admin.dashboard') : route('reviewer.dashboard');
        $indexRoute = $prefix === 'admin' ? route('admin.categories.index') : route('reviewer.categories.index');
        $storeRoute = $prefix === 'admin' ? route('admin.categories.store') : route('reviewer.categories.store');

        return view('categories.create', compact('dashboardRoute', 'indexRoute', 'storeRoute', 'prefix'));
    }

    /**
     * Store a new category. Handles both form submit (redirect) and AJAX (JSON).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'subcategories' => 'nullable|array',
            'subcategories.*.name' => 'required|string|max:50',
            'subcategories.*.long_name' => 'nullable|string|max:255',
        ]);

        $baseSlug = Str::slug($validated['name']);
        if (! empty($validated['code'] ?? null)) {
            $baseSlug = Str::slug($validated['code']) . '-' . $baseSlug;
        }
        $slug = $baseSlug;
        $n = 1;
        while (Category::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $n++;
        }

        $category = Category::create([
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'description' => $validated['description'] ?? null,
            'slug' => $slug,
            'is_active' => true,
        ]);

        if (!empty($validated['subcategories'])) {
            foreach ($validated['subcategories'] as $sub) {
                // Skip empty rows if any
                if (empty($sub['name'])) continue;

                $category->subcategories()->create([
                    'name' => $sub['name'],
                    'long_name' => $sub['long_name'] ?? null,
                ]);
            }
        }

        if ($request->wantsJson()) {
            return response()->json([
                'id' => $category->id,
                'display_name' => $category->display_name,
            ]);
        }

        $indexRoute = str_starts_with($request->route()->getName(), 'admin.') ? 'admin.categories.index' : 'reviewer.categories.index';

        return redirect()->route($indexRoute)->with('success', 'Category added successfully.');
    }

    /**
     * Delete a category. Parts that used this category will have their category_id set to null (DB onDelete set null).
     */
    public function destroy(Request $request, Category $category)
    {
        $category->loadCount('parts');
        $partsCount = $category->parts_count;
        $category->delete();

        $indexRoute = str_starts_with($request->route()->getName(), 'admin.') ? 'admin.categories.index' : 'reviewer.categories.index';
        if ($partsCount > 0) {
            return redirect()->route($indexRoute)->with('success', 'Category deleted. ' . $partsCount . ' part(s) are now uncategorized. You can reassign them from the part edit screen.');
        }
        return redirect()->route($indexRoute)->with('success', 'Category deleted successfully.');
    }

    /**
     * Show form to edit a category.
     */
    public function edit(Category $category)
    {
        $category->load('subcategories');
        $dashboardRoute = route('admin.dashboard');
        $indexRoute = route('admin.categories.index');
        $updateRoute = route('admin.categories.update', $category);
        $prefix = 'admin';

        return view('categories.edit', compact('category', 'dashboardRoute', 'indexRoute', 'updateRoute', 'prefix'));
    }

    /**
     * Update a category and its subcategories.
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:1000',
            'subcategories' => 'nullable|array',
            'subcategories.*.id' => 'nullable|integer',
            'subcategories.*.name' => 'required|string|max:50',
            'subcategories.*.long_name' => 'nullable|string|max:255',
        ]);

        $baseSlug = Str::slug($validated['name']);
        if (! empty($validated['code'] ?? null)) {
            $baseSlug = Str::slug($validated['code']) . '-' . $baseSlug;
        }
        
        // Update basic info
        $slug = $baseSlug;
        if ($slug !== $category->slug) {
             $n = 1;
             while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
                 $slug = $baseSlug . '-' . $n++;
             }
        }

        $category->update([
            'name' => $validated['name'],
            'code' => $validated['code'] ?? null,
            'description' => $validated['description'] ?? null,
            'slug' => $slug,
        ]);

        // Sync Subcategories
        // 1. Get existing IDs from request
        $submittedIds = collect($validated['subcategories'] ?? [])->pluck('id')->filter();
        
        // 2. Delete subcategories not in the list associated with this category
        $category->subcategories()->whereNotIn('id', $submittedIds)->delete();

        // 3. Update or Create
        if (!empty($validated['subcategories'])) {
            foreach ($validated['subcategories'] as $sub) {
                if (!empty($sub['id'])) {
                    $category->subcategories()->where('id', $sub['id'])->update([
                        'name' => $sub['name'],
                        'long_name' => $sub['long_name'] ?? null,
                    ]);
                } else {
                    $category->subcategories()->create([
                        'name' => $sub['name'],
                        'long_name' => $sub['long_name'] ?? null,
                    ]);
                }
            }
        }

        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

    public function subcategories(Category $category)
    {
        return response()->json($category->subcategories()->orderBy('name')->get());
    }
}
