<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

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

        // Update User model
        $user->update(['email' => $request->validated('email')]);

        // Update Profile model
        $user->profile->update($request->only([
            'fname',
            'midname',
            'lname',
            'prefix',
            'num',
            'department',
        ]));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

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

    public function updateSignature(Request $request)
    {
        $user = $request->user();

        // Validate the uploaded image
        $request->validate([
            'e_signature' => 'required|image|max:2048|mimes:jpeg,png,jpg', // Validate image file types and size
        ], [
            'e_signature.max' => 'The image size should be less than 2MB',
        ]);

        if ($request->hasFile('e_signature')) {
            // Delete the old profile image if it exists
            if ($user->profile && $user->profile->e_signature) {
                // Assuming e_signature is the path stored in the database
                Storage::disk('public')->delete($user->profile->e_signature);
            }

            // Get the new file
            $file = $request->file('e_signature');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Store the new image
            $path = $file->storeAs('signatures', $fileName, 'public');

            // Update the profile with the new image path
            if ($user->profile) {
                // If profile exists, update the image
                $user->profile->e_signature = $path;
                $user->profile->save();
            } else {
                // If no profile exists, create a new one
                $user->profile()->create([
                    'e_signature' => $path,
                ]);
            }
        }

        // Redirect with a success message
        return redirect()->route('profile.edit')->with('status', 'signature-updated');
    }

    public function updateProfileImage(Request $request)
    {
        $user = $request->user();

        // Validate the uploaded image
        $request->validate([
            'profile_image' => 'required|image|max:2048|mimes:jpeg,png,jpg', // Validate image file types and size
        ], [
            'profile_image.max' => 'The image size should be less than 2MB',
        ]);

        if ($request->hasFile('profile_image')) {
            // Delete the old profile image if it exists
            if ($user->profile && $user->profile->profile_image) {
                // Assuming profile_image is the path stored in the database
                Storage::disk('public')->delete($user->profile->profile_image);
            }

            // Get the new file
            $file = $request->file('profile_image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // Store the new image
            $path = $file->storeAs('profile-image', $fileName, 'public');

            // Update the profile with the new image path
            if ($user->profile) {
                // If profile exists, update the image
                $user->profile->profile_image = $path;
                $user->profile->save();
            } else {
                // If no profile exists, create a new one
                $user->profile()->create([
                    'profile_image' => $path,
                ]);
            }
        }

        // Redirect with a success message
        return redirect()->route('profile.edit')->with('status', 'profile-image-updated');
    }

    public function showSignature($filename)
    {
        $profile = Auth::user()->profile;

        if ($profile && $profile->e_signature && $filename === basename($profile->e_signature)) {
            $path = storage_path('app/public/' . $profile->e_signature);

            if (file_exists($path)) {
                return response()->file($path);
            }
        }

        abort(404); // If no valid file or file not found
    }
    public function showProfileImage($filename)
    {
        $profile = Auth::user()->profile;

        if ($profile && $profile->profile_image && $filename === basename($profile->profile_image)) {
            $path = storage_path('app/public/' . $profile->profile_image);

            if (file_exists($path)) {
                return response()->file($path);
            }
        }

        abort(404); // If no valid file or file not found
    }
}
