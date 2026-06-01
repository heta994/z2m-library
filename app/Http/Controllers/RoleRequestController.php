<?php

namespace App\Http\Controllers;

use App\Models\RoleRequest;
use App\Models\User;
use App\Notifications\RoleApplicationNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role');

        if ($role === 'vendor') {
            $request->validate([
                'role' => 'required|in:reviewer,vendor',
                'company_name' => ['required', 'string', 'max:255'],
                'website' => ['nullable', 'string', 'url', 'max:500'],
                'contact_email' => ['required', 'string', 'lowercase', 'email', 'max:255'],
                'phone_number' => ['nullable', 'string', 'max:50'],
                'city' => ['nullable', 'string', 'max:100'],
                'country' => ['nullable', 'string', 'max:100'],
                'additional_information' => ['nullable', 'string', 'max:2000'],
            ]);
            $requestData = [
                'company_name' => $request->company_name,
                'website' => $request->website,
                'contact_email' => $request->contact_email,
                'phone_number' => $request->phone_number,
                'city' => $request->city,
                'country' => $request->country,
                'additional_information' => $request->additional_information,
            ];
        } else {
            $request->validate(['role' => 'required|in:reviewer,vendor']);
            $requestData = null;
        }

        $user = $request->user();

        if ($user->hasRole($role)) {
            return back()->with('info', 'You already have the ' . ucfirst($role) . ' role.');
        }

        $existing = RoleRequest::where('user_id', $user->id)
            ->where('role', $role)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existing) {
            if ($existing->status === 'pending') {
                return back()->with('info', 'You already have a pending application for ' . ucfirst($role) . '.');
            }
            return back()->with('info', 'You already have the ' . ucfirst($role) . ' role.');
        }

        $roleRequest = RoleRequest::create([
            'user_id' => $user->id,
            'role' => $role,
            'status' => 'pending',
            'request_data' => $requestData,
        ]);

        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new RoleApplicationNotification($roleRequest));
        }

        return back()->with('success', 'Your application to become a ' . ucfirst($role) . ' has been submitted. Admin will review it shortly. You will receive an email when approved.');
    }
}
