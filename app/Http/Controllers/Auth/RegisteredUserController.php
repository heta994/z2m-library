<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeToPartNumberMail;
use App\Models\RoleRequest;
use App\Models\User;
use App\Notifications\RoleApplicationNotification;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     * Creates a pending role request (reviewer/vendor) and notifies admins.
     * Role is assigned only after admin approval.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role');

        if ($role === 'vendor') {
            $request->validate([
                'company_name' => ['required', 'string', 'max:255'],
                'contact_email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class.',email'],
                'website' => ['nullable', 'string', 'url', 'max:500'],
                'phone_number' => ['nullable', 'string', 'max:50'],
                'city' => ['nullable', 'string', 'max:100'],
                'country' => ['nullable', 'string', 'max:100'],
                'additional_information' => ['nullable', 'string', 'max:2000'],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'role' => ['required', 'string', 'in:reviewer,vendor'],
            ]);

            $user = User::create([
                'name' => $request->company_name,
                'email' => $request->contact_email,
                'password' => Hash::make($request->password),
            ]);

            $roleRequest = RoleRequest::create([
                'user_id' => $user->id,
                'role' => 'vendor',
                'status' => 'pending',
                'request_data' => [
                    'company_name' => $request->company_name,
                    'website' => $request->website,
                    'contact_email' => $request->contact_email,
                    'phone_number' => $request->phone_number,
                    'city' => $request->city,
                    'country' => $request->country,
                    'additional_information' => $request->additional_information,
                ],
            ]);
        } else {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
                'password' => ['required', 'confirmed', Rules\Password::defaults()],
                'role' => ['required', 'string', 'in:reviewer,vendor'],
            ]);

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);

            $roleRequest = RoleRequest::create([
                'user_id' => $user->id,
                'role' => $role,
                'status' => 'pending',
            ]);
        }

        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new RoleApplicationNotification($roleRequest));
        }

        event(new Registered($user));

        // Welcome email: application received (admin will review)
        try {
            Mail::to($user->email)->send(new WelcomeToPartNumberMail($user, $request->role));
        } catch (\Throwable $e) {
            report($e);
        }

        Auth::login($user);

        // Redirect to dashboard (pending users see "Request under review" popup there)
        return redirect(route('dashboard', absolute: false));
    }
}
