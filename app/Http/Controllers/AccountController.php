<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use App\Notifications\ApprovedNewUser;
use App\Models\User;


class AccountController extends Controller
{
    public function store(Request $request, $id)
    {
        // Find the user by ID
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',
            ], 404);
        }

        // Validate the request
        $validated = $request->validate([
            'status' => 'required|string|in:pending,accept',
        ], [
            'status.in' => 'The status must be either pending or accept.',
        ]);

        // Update user status
        $user->update(['status' => $validated['status']]);

        // Send notification only if the status is 'accept'
        if ($validated['status'] === 'accept') {
            $user->notify(new ApprovedNewUser());
        }

        return response()->json([
            'success' => true,
            'message' => 'User status updated successfully.',
        ]);
    }

    public function show(Request $request, $id)
    {
        // Define the cache key
        $cacheKey = "user_{$id}";

        // Try to get the user data from cache
        $user = Cache::remember($cacheKey, 60, function () use ($id) {
            return User::select('users.id', 'users.email', 'profiles.lname', 'profiles.fname')
                ->join('profiles', 'users.id', '=', 'profiles.user_id')
                ->where('users.id', '=', $id)
                ->first();
        });

        // Check if a user was found
        if ($user) {
            return response()->json($user); // Return the user as JSON
        } else {
            return response()->json(['error' => 'User not found'], 404); // Handle case where user is not found
        }
    }



    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(9)
                    ->mixedCase()
                    ->letters()
                    ->numbers()
                    ->symbols(),
            ],
            'fname' => ['required', 'string', 'max:255'],
            'midname' => ['nullable', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'prefix' => ['nullable', 'string', 'max:10'],
            'num' => ['required', 'digits:11'],
            'department' => ['nullable', 'string', 'max:255'],
            'e_signature' => ['required', 'image', 'mimes:png', 'max:2048'],
        ]);
    }

    public function oicupdate(Request $request, $auth): \Illuminate\Http\JsonResponse
    {
        // Validate request
        $request->validate([
            'userId' => 'required|exists:users,id',
            'oicdata' => 'required|string|in:admin,gsu,both',
        ]);

        // Check if auth is valid
        if (!in_array($auth, ['enable', 'disable'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid authorization action.',
            ], 400);
        }

        // Retrieve the user
        $user = User::findOrFail($request->userId);

        // Determine update data
        $isEnabled = $auth === 'enable';
        $updateData = match ($request->oicdata) {
            'admin' => ['oic_admin' => $isEnabled],
            'gsu' => ['oic_gsuhead' => $isEnabled],
            'both' => ['oic_admin' => $isEnabled, 'oic_gsuhead' => $isEnabled],
        };

        // Perform update
        $user->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'User OIC status updated successfully.',
        ]);
    }
}
