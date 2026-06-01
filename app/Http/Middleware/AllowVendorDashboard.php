<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AllowVendorDashboard
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }
        if ($user->hasRole('admin') || $user->hasRole('vendor') || $user->hasPendingRoleRequest('vendor')) {
            // After approval: vendors must complete profile once before using dashboard.
            if ($user->hasRole('vendor') && !$user->hasRole('admin')) {
                $required = ['company_name', 'contact_phone', 'city', 'country'];
                $missing = collect($required)->filter(fn ($f) => blank($user->{$f} ?? null))->values();
                if ($missing->isNotEmpty()) {
                    $request->session()->put('after_profile_complete', route('vendor.dashboard'));
                    return redirect()
                        ->route('profile.edit')
                        ->with('error', 'Please complete your profile details before accessing the Vendor dashboard.');
                }
            }

            return $next($request);
        }
        abort(403, 'You do not have access to the Vendor dashboard.');
    }
}
