<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Profile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use App\Notifications\NewUserRegistered;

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
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validatedData = $request->validate([
            'user_type' => ['required', 'string', 'in:staff,requester,personnel'],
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

        $user = User::create([
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'user_type' => $validatedData['user_type'],
            'status' => 'pending',
        ]);

        $signaturePath = null;
        if ($request->hasFile('e_signature')) {
            // Store the file in the public directory and retrieve the path
            $signaturePath = $request->file('e_signature')->storeAs('signatures', time() . '.png', 'public');
        }

        Profile::create([
            'user_id' => $user->id,
            'fname' => $validatedData['fname'],
            'midname' => $validatedData['midname'],
            'lname' => $validatedData['lname'],
            'prefix' => $validatedData['prefix'],
            'num' => $validatedData['num'],
            'department' => $validatedData['department'],
            'e_signature' => $signaturePath, // Store the path of the file
        ]);
        // Get the first admin and all staff members
        $usersToNotify = User::nonPending()
            ->where(function ($query) {
                $query->where('user_type', 'admin')
                    ->orWhere('user_type', 'staff');
            })
            ->get();

        // Notify each user
        foreach ($usersToNotify as $userToNotify) {
            $userToNotify->notify(new NewUserRegistered($user));
        }

        event(new Registered($user));

        if(Auth::check()){
            return redirect('/accounts');
        }else{
            Auth::logout();
            return redirect('/')->with('status', '<b>Account Successfully Created!</b><br> Wait for the admin to accept your account.');
        }
        
    }
}
