<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\ProfileUpdateRequest;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->validated());
        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }
        $previous = $user->image;
        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('users', 'public');
            $user->image = $image;
        }
        if (!$request->hasFile('image')) {
            $user->image = '';
            // $user->image = Auth::user()->image;
        }

        $request->user()->save();

        flash()->success(__('messages.profile-updated'));
        return redirect()->back();

        if ($previous && $previous != $user->image) {
            if (Storage::disk('public')->exists($previous)) {
                Storage::disk('public')->delete($previous);
                // Storage::deleteDirectory($previous);
            }
        }
    }

    /**
     * Delete the user's account.
     */

    public function delete()
    {
        return view('profile.partials.delete-user-form');
    }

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
}
