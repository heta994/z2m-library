<?php

namespace App\Http\Controllers;

use App\Models\Part;
use App\Models\Suggestion;
use App\Models\User;
use App\Notifications\SuggestionSubmittedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuggestionController extends Controller
{
    public function store(Request $request)
    {
        // Only contributors can submit; vendor and reviewer cannot
        if (Auth::check() && (Auth::user()->hasRole('vendor') || Auth::user()->hasRole('reviewer'))) {
            return back()->with('error', 'Suggestions can only be submitted by contributors. Use your dashboard for other actions.');
        }

        $rules = [
            'message' => 'required|string|max:2000',
            'subject' => 'nullable|string|max:255',
            'type' => 'nullable|string|in:part_number,general,correction,other',
        ];
        if (!Auth::check()) {
            $rules['name'] = 'required|string|max:255';
            $rules['email'] = 'required|email';
        }
        $validated = $request->validate($rules);

        // Enforce unique part name per suggestion: no duplicate suggestions or existing part
        $subject = isset($validated['subject']) ? trim($validated['subject']) : null;
        if ($subject !== null && $subject !== '') {
            $normalized = strtolower($subject);
            $alreadySuggested = Suggestion::whereRaw('LOWER(TRIM(subject)) = ?', [$normalized])->exists();
            if ($alreadySuggested) {
                return back()->withInput()->with('error', 'This part name has already been suggested. We will review existing suggestions and add it to the library if appropriate.');
            }
            // Check against both part_number AND name for completeness
            $alreadyInLibrary = Part::withTrashed()
                ->where(function($q) use ($normalized) {
                    $q->whereRaw('LOWER(TRIM(part_number)) = ?', [$normalized])
                      ->orWhereRaw('LOWER(TRIM(name)) = ?', [$normalized]);
                })->exists();
            if ($alreadyInLibrary) {
                return back()->withInput()->with('error', 'This part already exists in the library.');
            }
        }

        $suggestion = Suggestion::create([
            'user_id' => Auth::id(),
            'type' => $validated['type'] ?? 'part_number',
            'subject' => $validated['subject'] ?? null,
            'message' => $validated['message'],
            'name' => Auth::check() ? Auth::user()->name : $validated['name'],
            'email' => Auth::check() ? Auth::user()->email : $validated['email'],
            'status' => 'new',
        ]);

        $recipients = User::role(['admin', 'reviewer'])->get();
        foreach ($recipients as $recipient) {
            $url = $recipient->hasRole('admin') ? route('admin.suggestions') : route('reviewer.suggestions');
            $recipient->notify(new SuggestionSubmittedNotification($suggestion, $url));
        }

        return back()->with('success', 'Thank you! Your suggestion has been submitted. We will review it shortly.');
    }
}
