<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AllowReviewerDashboard
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            return redirect()->route('login');
        }
        if ($user->hasRole('admin') || $user->hasRole('reviewer') || $user->hasPendingRoleRequest('reviewer')) {
            // After approval: reviewers must complete profile once before using dashboard.
            if ($user->hasRole('reviewer') && !$user->hasRole('admin')) {
                $required = ['organization_name', 'role_title', 'phone_number', 'city', 'country'];
                $missing = collect($required)->filter(fn ($f) => blank($user->{$f} ?? null))->values();
                if ($missing->isNotEmpty()) {
                    $request->session()->put('after_profile_complete', route('reviewer.dashboard'));
                    return redirect()
                        ->route('profile.edit')
                        ->with('error', 'Please complete your profile details before accessing the Reviewer dashboard.');
                }
            }

            return $next($request);
        }
        abort(403, 'You do not have access to the Reviewer dashboard.');
    }
}
