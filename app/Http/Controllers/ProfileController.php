<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile (read-only for regular users).
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        // Regular users can only view their profile, not edit
        if (!$user->isAdmin()) {
            return view('profile.show', [
                'user' => $user,
            ]);
        }

        // Admin can edit (redirect to admin edit page)
        return view('profile.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     * Only admin can update profiles (including their own).
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Only admin can update profiles
        if (!$user->isAdmin()) {
            abort(403, 'Only admin can update profiles.');
        }

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     * Only admin can delete accounts.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Only admin can delete accounts
        if (!$user->isAdmin()) {
            abort(403, 'Only admin can delete accounts.');
        }

        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

