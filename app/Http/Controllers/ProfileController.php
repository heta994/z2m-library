<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->load('roles');
        
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    /**
     * Update the vendor's business information.
     */
    public function updateVendor(Request $request): RedirectResponse
    {
        $user = $request->user();
        
        if (!$user->hasRole('vendor')) {
            return Redirect::route('profile.edit')
                ->with('error', 'You do not have permission to update vendor information.');
        }

        $validated = $request->validate([
            'brand_name' => ['nullable', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:2'],
            'vendor_metadata' => ['nullable', 'json'],
        ]);

        // Parse vendor_metadata if provided
        if (isset($validated['vendor_metadata']) && !empty($validated['vendor_metadata'])) {
            $decoded = json_decode($validated['vendor_metadata'], true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $validated['vendor_metadata'] = $decoded;
            } else {
                return Redirect::back()
                    ->withInput()
                    ->withErrors(['vendor_metadata' => 'Invalid JSON format']);
            }
        } else {
            $validated['vendor_metadata'] = null;
        }

        // Update user record directly with vendor information
        $user->update([
            'brand_name' => $validated['brand_name'] ?? null,
            'company_name' => $validated['company_name'] ?? null,
            'website' => $validated['website'] ?? null,
            'contact_email' => $validated['contact_email'] ?? null,
            'contact_phone' => $validated['contact_phone'] ?? null,
            'city' => $validated['city'] ?? null,
            'country' => $validated['country'] ?? null,
            'vendor_metadata' => $validated['vendor_metadata'],
        ]);

        $redirectTo = $request->session()->pull('after_profile_complete');
        if ($redirectTo) {
            return Redirect::to($redirectTo)->with('success', 'Profile completed successfully.');
        }

        return Redirect::route('profile.edit')->with('vendor-updated', 'Vendor information updated successfully.');
    }

    /**
     * Update the reviewer's profile information.
     */
    public function updateReviewer(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (!$user->hasRole('reviewer')) {
            return Redirect::route('profile.edit')
                ->with('error', 'You do not have permission to update reviewer information.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'organization_name' => ['nullable', 'string', 'max:255'],
            'role_title' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone_number' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:255'],
            'country' => ['nullable', 'string', 'max:2'],
            'website' => ['nullable', 'url', 'max:255'],
            'linkedin_profile' => ['nullable', 'url', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'expertise_tags' => ['nullable', 'string'],
        ]);

        // Process expertise tags - convert comma-separated string to array
        if (isset($validated['expertise_tags']) && !empty($validated['expertise_tags'])) {
            $tags = array_map('trim', explode(',', $validated['expertise_tags']));
            $tags = array_filter($tags); // Remove empty values
            $validated['expertise_tags'] = array_values($tags); // Re-index array
        } else {
            $validated['expertise_tags'] = null;
        }

        // Update user information
        $user->fill($validated);
        $user->save();

        $redirectTo = $request->session()->pull('after_profile_complete');
        if ($redirectTo) {
            return Redirect::to($redirectTo)->with('success', 'Profile completed successfully.');
        }

        return Redirect::route('profile.edit')->with('reviewer-updated', 'Reviewer profile updated successfully.');
    }
}
