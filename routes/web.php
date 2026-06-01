<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ImageUploadController;
use App\Http\Controllers\KitController;
use App\Http\Controllers\PartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\StickerController;
use App\Http\Controllers\Sticker2Controller;
use App\Http\Controllers\VendorPartController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;

// Sitemap
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/parts-sitemap.xml', [App\Http\Controllers\PartsSitemapController::class, 'index'])->name('parts-sitemap');

// Serve storage files through Laravel ONLY if file doesn't exist in public/storage
// This is a fallback - normally files are served directly by web server
// This route handles cases where symlink is broken or file needs dynamic serving
Route::get('/storage/{path}', function ($path) {
    try {
        // Decode URL-encoded path (handles spaces, special characters, etc.)
        $path = urldecode($path);

        // Remove any query parameters (e.g., ?v=timestamp)
        $path = strtok($path, '?');

        // Remove leading/trailing slashes
        $path = trim($path, '/');

        // Security: Remove any attempts at directory traversal
        if (strpos($path, '..') !== false || strpos($path, '//') !== false) {
            Log::warning('Directory traversal attempt detected', [
                'requested_path' => $path,
                'ip' => request()->ip(),
            ]);
            abort(403, 'Access denied');
        }

        // Log the request for debugging (remove in production if needed)
        if (config('app.debug')) {
            Log::debug('Storage file request', [
                'requested_path' => $path,
                'full_url' => request()->fullUrl(),
            ]);
        }

        // Build full file path
        $filePath = storage_path('app/public/' . $path);

        // Security: Prevent directory traversal
        // First check if file exists
        if (!file_exists($filePath) || !is_file($filePath)) {
            Log::warning('Storage file does not exist', [
                'requested_path' => $path,
                'file_path' => $filePath,
            ]);
            abort(404, 'File not found');
        }

        // Security: Ensure file is within storage directory
        // Simple check - ensure path doesn't contain directory traversal
        if (strpos($path, '..') !== false) {
            Log::warning('Directory traversal attempt detected', [
                'requested_path' => $path,
            ]);
            abort(403, 'Access denied');
        }

        // Additional security: Ensure path starts with allowed directories
        $allowedPrefixes = ['parts/', 'files/'];
        $pathStartsWithAllowed = false;
        foreach ($allowedPrefixes as $prefix) {
            if (strpos($path, $prefix) === 0) {
                $pathStartsWithAllowed = true;
                break;
            }
        }

        // Allow files directly in storage root (for backward compatibility)
        if (!$pathStartsWithAllowed && strpos($path, '/') === false) {
            $pathStartsWithAllowed = true; // Single filename in root
        }

        if (!$pathStartsWithAllowed) {
            Log::warning('Invalid storage path requested', [
                'requested_path' => $path,
                'allowed_prefixes' => $allowedPrefixes,
            ]);
            abort(403, 'Access denied');
        }

        // Check if file is readable
        if (!is_readable($filePath)) {
            Log::error('Storage file is not readable', [
                'requested_path' => $path,
                'file_path' => $filePath,
            ]);
            abort(500, 'File is not readable');
        }

        // Get file mime type
        $mimePath = $filePath;
        $mimeType = mime_content_type($mimePath);
        if (!$mimeType || $mimeType === 'application/octet-stream') {
            $extension = strtolower(pathinfo($mimePath, PATHINFO_EXTENSION));
            $mimeTypes = [
                'jpg' => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png' => 'image/png',
                'gif' => 'image/gif',
                'webp' => 'image/webp',
                'pdf' => 'application/pdf',
                'svg' => 'image/svg+xml',
                'ico' => 'image/x-icon',
            ];
            $mimeType = $mimeTypes[$extension] ?? 'application/octet-stream';
        }

        // Read file content
        $fileContent = file_get_contents($filePath);
        if ($fileContent === false) {
            Log::error('Failed to read storage file', [
                'file_path' => $filePath,
            ]);
            abort(500, 'Unable to read file');
        }

        // Get file size for Content-Length header
        $fileSize = filesize($filePath);

        return Response::make($fileContent, 200, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($filePath) . '"',
            'Cache-Control' => 'public, max-age=31536000',
            'Content-Length' => $fileSize,
            'Accept-Ranges' => 'bytes',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
        // Re-throw HTTP exceptions (404, 403, 500) as-is
        throw $e;
    } catch (\Exception $e) {
        Log::error('Error serving storage file: ' . $e->getMessage(), [
            'path' => $path,
            'exception' => $e->getTraceAsString(),
        ]);
        abort(500, 'Error serving file');
    }
})->where('path', '.*')->name('storage.serve');

// Debug route for testing image URLs (remove in production or protect with auth)
Route::get('/debug/image/{partId}', function ($partId) {
    $part = \App\Models\Part::with('partImages')->find($partId);
    if (!$part) {
        return response()->json(['error' => 'Part not found'], 404);
    }

    $images = [];
    foreach ($part->partImages as $image) {
        $filePath = storage_path('app/public/' . $image->path);
        $images[] = [
            'id' => $image->id,
            'path' => $image->path,
            'url' => $image->image_url,
            'file_exists' => file_exists($filePath),
            'file_readable' => file_exists($filePath) ? is_readable($filePath) : false,
            'file_path' => $filePath,
            'storage_path' => storage_path('app/public'),
        ];
    }

    return response()->json([
        'part_id' => $partId,
        'part_number' => $part->part_number,
        'source_link' => $part->source_link,
        'primary_image_url' => $part->primary_image_url,
        'images' => $images,
        'app_url' => config('app.url'),
        'asset_base' => asset(''),
    ]);
})->middleware('auth')->name('debug.image');

// Debug route for specific part number
Route::get('/debug/part/{partNumber}', function ($partNumber) {
    $part = \App\Models\Part::where('part_number', $partNumber)->with('partImages')->first();
    if (!$part) {
        return response()->json(['error' => 'Part not found'], 404);
    }

    $images = [];
    foreach ($part->partImages as $image) {
        $filePath = storage_path('app/public/' . $image->path);
        $images[] = [
            'id' => $image->id,
            'path' => $image->path,
            'url' => $image->image_url,
            'file_exists' => file_exists($filePath),
            'file_readable' => file_exists($filePath) ? is_readable($filePath) : false,
            'file_path' => $filePath,
        ];
    }

    return response()->json([
        'part_id' => $part->id,
        'part_number' => $part->part_number,
        'source_link' => $part->source_link,
        'primary_image_url' => $part->primary_image_url,
        'images' => $images,
    ]);
})->middleware('auth')->name('debug.part');

// Image upload route (AJAX)
Route::post('/images/upload', [ImageUploadController::class, 'upload'])->middleware('auth')->name('images.upload');

// Simple image upload route (form-based)
Route::post('/upload-image', [ImageUploadController::class, 'upload'])->middleware('auth')->name('upload.image');

Route::post('/suggestions', [App\Http\Controllers\SuggestionController::class, 'store'])->name('suggestions.store');

Route::get('/', [PartController::class, 'index'])->name('home');

// Public kit routes
Route::get('/kits', [KitController::class, 'publicIndex'])->name('kits.public.index');
Route::get('/kits/{kit}', [KitController::class, 'publicShow'])->name('kits.public.show');

Route::get('/parts', [PartController::class, 'index'])->name('parts.index');
Route::get('/parts/export', [PartController::class, 'export'])->name('parts.export');
Route::get('/api/parts/search-by-tag', [PartController::class, 'apiSearchByTag'])->name('api.parts.search-by-tag');
// Add Part (library): reviewer and admin only; vendor only adds vendor listings
Route::middleware(['auth', 'role:reviewer|admin'])->group(function () {
    Route::get('/parts/create', [PartController::class, 'create'])->name('parts.create');
    Route::post('/parts', [PartController::class, 'store'])->name('parts.store');
});
Route::get('/parts/{category}/{name}/{part}', [PartController::class, 'show'])->name('parts.show');
Route::get('/parts/{part}', [PartController::class, 'show'])->name('parts.show.simple');
Route::get('/parts/{part}/download-pdf', [PartController::class, 'downloadPdf'])->name('parts.download-pdf');
Route::get('/parts/{part}/download-csv', [PartController::class, 'downloadCsv'])->name('parts.download-csv');
Route::post('/parts/{part}/feedback', [PartController::class, 'submitFeedback'])->name('parts.feedback.submit');
Route::post('/parts/{part}/feedback/verify', [PartController::class, 'verifyFeedback'])->name('parts.feedback.verify');

// Public contributor route
Route::get('/contributors/{contributorKey}', [AdminController::class, 'contributorsShow'])->name('contributors.show')->where('contributorKey', '[a-zA-Z0-9._-]+');



Route::middleware(['auth', 'role:reviewer|admin'])->group(function () {
    Route::get('/parts/{part}/edit', [PartController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{part}', [PartController::class, 'update'])->name('parts.update');
    Route::delete('/parts/{part}', [PartController::class, 'destroy'])->name('parts.destroy');
    Route::post('/parts/{part}/submit', [PartController::class, 'submit'])->name('parts.submit');
    Route::delete('/parts/{partId}/images/{imageId}', [PartController::class, 'deleteImage'])->name('parts.images.delete');
    Route::delete('/parts/{part}/files/{fileId}', [PartController::class, 'deleteFile'])->name('parts.files.delete');
});

Route::middleware(['auth', 'verified', 'allow.reviewer.dashboard'])->prefix('reviewer')->name('reviewer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\ReviewerController::class, 'dashboard'])->name('dashboard');
    Route::post('/notifications/mark-read', [\App\Http\Controllers\ReviewerController::class, 'markNotificationsRead'])->name('notifications.mark-read');
    Route::get('/feedback', [\App\Http\Controllers\ReviewerController::class, 'feedback'])->name('feedback');
    Route::get('/suggestions', [\App\Http\Controllers\ReviewerController::class, 'suggestions'])->name('suggestions');
    Route::get('/parts/create', [\App\Http\Controllers\ReviewerController::class, 'create'])->name('parts.create');
    Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [\App\Http\Controllers\CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
    Route::delete('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::post('/parts', [\App\Http\Controllers\ReviewerController::class, 'store'])->name('parts.store');
    Route::get('/parts/{part}/edit', [\App\Http\Controllers\ReviewerController::class, 'edit'])->name('parts.edit');
    Route::put('/parts/{part}', [\App\Http\Controllers\ReviewerController::class, 'update'])->name('parts.update');
    Route::post('/parts/{part}/dismiss-rejection', [\App\Http\Controllers\ReviewerController::class, 'dismissRejection'])->name('parts.dismiss-rejection');
    Route::post('/parts/{part}/resubmit', [\App\Http\Controllers\ReviewerController::class, 'resubmit'])->name('parts.resubmit');
    Route::delete('/parts/{part}', [\App\Http\Controllers\PartController::class, 'destroy'])->name('parts.destroy');
    // Use IDs instead of model binding for image deletion to avoid 404 errors
    Route::delete('/parts/{partId}/images/{imageId}', [\App\Http\Controllers\PartController::class, 'deleteImage'])->name('parts.images.delete');
    Route::delete('/parts/{part}/files/{fileId}', [\App\Http\Controllers\PartController::class, 'deleteFile'])->name('parts.files.delete');
    Route::get('/api/categories/{category}/subcategories', [\App\Http\Controllers\CategoryController::class, 'subcategories'])->name('api.categories.subcategories');
});

Route::middleware(['auth', 'verified', 'allow.vendor.dashboard'])->prefix('vendor')->name('vendor.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\VendorController::class, 'dashboard'])->name('dashboard');
    Route::get('/library', [\App\Http\Controllers\VendorController::class, 'library'])->name('library');
    Route::post('/notifications/mark-read', [\App\Http\Controllers\VendorController::class, 'markNotificationsRead'])->name('notifications.mark-read');
    Route::post('/parts/{part}/dismiss-rejection', [\App\Http\Controllers\VendorController::class, 'dismissRejection'])->name('parts.dismiss-rejection');
    Route::post('/vendor-parts/{vendorPart}/dismiss-rejection', [\App\Http\Controllers\VendorController::class, 'dismissVendorPartRejection'])->name('vendor-parts.dismiss-rejection');
});

Route::middleware(['auth', 'verified', 'role:vendor|admin'])->group(function () {
    Route::get('/vendor-parts/create', [VendorPartController::class, 'create'])->name('vendor-parts.create');
    Route::post('/vendor-parts', [VendorPartController::class, 'store'])->name('vendor-parts.store');
    Route::get('/vendor-parts/{vendorPart}/edit', [VendorPartController::class, 'edit'])->name('vendor-parts.edit');
    Route::put('/vendor-parts/{vendorPart}', [VendorPartController::class, 'update'])->name('vendor-parts.update');
    Route::patch('/vendor-parts/{vendorPart}/toggle-active', [VendorPartController::class, 'toggleActive'])->name('vendor-parts.toggle-active');
    Route::delete('/vendor-parts/{vendorPart}', [VendorPartController::class, 'destroy'])->name('vendor-parts.destroy');
});


Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/categories', [\App\Http\Controllers\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [\App\Http\Controllers\CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [\App\Http\Controllers\CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [\App\Http\Controllers\CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [\App\Http\Controllers\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/api/categories/{category}/subcategories', [\App\Http\Controllers\CategoryController::class, 'subcategories'])->name('api.categories.subcategories');
    Route::get('/feedback', [AdminController::class, 'feedback'])->name('feedback');
    Route::delete('/feedback/{partFeedback}', [AdminController::class, 'destroyFeedback'])->name('feedback.destroy');
    Route::get('/suggestions', [AdminController::class, 'suggestions'])->name('suggestions');
    Route::delete('/suggestions/{suggestion}', [AdminController::class, 'destroySuggestion'])->name('suggestions.destroy');
    Route::get('/contributors', [AdminController::class, 'contributorsIndex'])->name('contributors.index');
    Route::post('/contributors/invite-reviewer', [AdminController::class, 'inviteContributorToReviewer'])->name('contributors.invite-reviewer');
    Route::get('/role-requests', [AdminController::class, 'roleRequests'])->name('role-requests');
    Route::post('/role-requests/{roleRequest}/approve', [AdminController::class, 'approveRoleRequest'])->name('role-requests.approve');
    Route::post('/role-requests/{roleRequest}/reject', [AdminController::class, 'rejectRoleRequest'])->name('role-requests.reject');
    Route::post('/notifications/mark-read', [AdminController::class, 'markNotificationsRead'])->name('notifications.mark-read');
    Route::get('/pending', [AdminController::class, 'pending'])->name('pending');
    Route::get('/approved', [AdminController::class, 'approved'])->name('approved');
    Route::get('/rejected', [AdminController::class, 'rejected'])->name('rejected');
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::post('/users/{user}/roles', [AdminController::class, 'updateUserRoles'])->name('users.roles');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/parts/{part}/review', [AdminController::class, 'review'])->name('parts.review');
    Route::post('/parts/{part}/approve', [AdminController::class, 'approvePart'])->name('parts.approve');
    Route::post('/parts/{part}/reject', [AdminController::class, 'rejectPart'])->name('parts.reject');
    Route::post('/parts/{part}/re-approve', [AdminController::class, 'reApprovePart'])->name('parts.re-approve');
    Route::post('/parts/{part}/re-reject', [AdminController::class, 'reRejectPart'])->name('parts.re-reject');
    Route::post('/vendor-parts/{partVendor}/approve', [AdminController::class, 'approveVendorPart'])->name('vendor-parts.approve');
    Route::post('/vendor-parts/{partVendor}/reject', [AdminController::class, 'rejectVendorPart'])->name('vendor-parts.reject');
    Route::post('/vendor-parts/{partVendor}/re-approve', [AdminController::class, 'reApproveVendorPart'])->name('vendor-parts.re-approve');
    Route::post('/vendor-parts/{partVendor}/re-reject', [AdminController::class, 'reRejectVendorPart'])->name('vendor-parts.re-reject');
    Route::get('/vendor-parts/{partVendor}/edit', [AdminController::class, 'editVendorPart'])->name('vendor-parts.edit');
    Route::put('/vendor-parts/{partVendor}', [AdminController::class, 'updateVendorPart'])->name('vendor-parts.update');
    Route::delete('/vendor-parts/{partVendor}', [AdminController::class, 'destroyVendorPart'])->name('vendor-parts.destroy');

    // Kits management
    Route::get('/kits', [KitController::class, 'index'])->name('kits.index');
    Route::get('/kits/create', [KitController::class, 'create'])->name('kits.create');
    Route::post('/kits', [KitController::class, 'store'])->name('kits.store');
    Route::get('/kits/{kit}/edit', [KitController::class, 'edit'])->name('kits.edit');
    Route::put('/kits/{kit}', [KitController::class, 'update'])->name('kits.update');
    Route::get('/kits/{kit}/review', [KitController::class, 'review'])->name('kits.review');
    Route::post('/kits/{kit}/approve', [KitController::class, 'approve'])->name('kits.approve');
    Route::post('/kits/{kit}/reject', [KitController::class, 'reject'])->name('kits.reject');
    Route::post('/kits/{kit}/re-approve', [KitController::class, 'reApprove'])->name('kits.re-approve');
    Route::post('/kits/{kit}/re-reject', [KitController::class, 'reReject'])->name('kits.re-reject');
    Route::delete('/kits/{kit}', [KitController::class, 'destroy'])->name('kits.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/updates', [\App\Http\Controllers\NotificationController::class, 'getUpdates'])->name('notifications.updates');
    Route::post('/notifications/mark-read', [\App\Http\Controllers\NotificationController::class, 'markAllRead'])->name('notifications.mark-read');
    Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'readAndRedirect'])->name('notifications.read-redirect');
    Route::post('/role-requests', [App\Http\Controllers\RoleRequestController::class, 'store'])->name('role-requests.store');
    Route::get('/my-submissions', [\App\Http\Controllers\MySubmissionsController::class, 'index'])->name('my-submissions.index');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/reviewer', [ProfileController::class, 'updateReviewer'])->name('profile.reviewer.update');
    Route::patch('/profile/vendor', [ProfileController::class, 'updateVendor'])->name('profile.vendor.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->get('/dashboard', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->hasRole('reviewer')) {
        return redirect()->route('reviewer.dashboard');
    }

    if ($user->hasRole('vendor')) {
        return redirect()->route('vendor.dashboard');
    }

    // Pending role request: send to the dashboard they applied for so they see the "under review" popup
    if ($user->hasPendingRoleRequest('reviewer')) {
        return redirect()->route('reviewer.dashboard');
    }
    if ($user->hasPendingRoleRequest('vendor')) {
        return redirect()->route('vendor.dashboard');
    }

    return redirect()->route('parts.index');
})->name('dashboard');

// Sticker Generator (public)
Route::get('/sticker',                          [StickerController::class, 'index'])->name('sticker.index');
Route::post('/sticker/generate',                [StickerController::class, 'generate'])->name('sticker.generate');
Route::get('/sticker/print',                    [StickerController::class, 'print'])->name('sticker.print');
Route::get('/sticker/history',                  [StickerController::class, 'history'])->name('sticker.history');
Route::get('/sticker/regenerate/{batchId}',     [StickerController::class, 'regenerate'])->name('sticker.regenerate');
Route::get('/sticker/download/{batchId}',       [StickerController::class, 'downloadPdf'])->name('sticker.download');
Route::delete('/sticker/batch/{batchId}',       [StickerController::class, 'destroyBatch'])->name('sticker.batch.destroy');
Route::delete('/sticker/{sticker}',             [StickerController::class, 'destroy'])->name('sticker.destroy');

// Avery label printing (sticker2 — separate from /sticker)
Route::get('/sticker2',                         [Sticker2Controller::class, 'home'])->name('sticker2.home');
Route::get('/sticker2/create',                  [Sticker2Controller::class, 'index'])->name('sticker2.index');
Route::post('/sticker2/generate',               [Sticker2Controller::class, 'generate'])->name('sticker2.generate');
Route::post('/sticker2/batch/{batchId}/layout',  [Sticker2Controller::class, 'updateLayout'])->name('sticker2.batch.layout');
Route::get('/sticker2/preview',                 [Sticker2Controller::class, 'preview'])->name('sticker2.preview');
Route::get('/sticker2/history',                 [Sticker2Controller::class, 'history'])->name('sticker2.history');
Route::get('/sticker2/regenerate/{batchId}',    [Sticker2Controller::class, 'regenerate'])->name('sticker2.regenerate');
Route::get('/sticker2/download/{batchId}',      [Sticker2Controller::class, 'downloadPdf'])->name('sticker2.download');
Route::delete('/sticker2/batch/{batchId}',      [Sticker2Controller::class, 'destroyBatch'])->name('sticker2.batch.destroy');
Route::get('/sticker2/typography-sample/{template}', [Sticker2Controller::class, 'typographySample'])->name('sticker2.typography-sample');

// Static pages
Route::get('/appnotes', function () {
    return view('pages.appnotes');
})->name('appnotes');

Route::get('/terms-of-use', function () {
    return view('pages.terms-of-use');
})->name('terms-of-use');

Route::get('/terms-conditions', function () {
    return view('pages.terms-conditions');
})->name('terms-conditions');

Route::get('/privacy-policy', function () {
    return view('pages.privacy-policy');
})->name('privacy-policy');

require __DIR__ . '/auth.php';
