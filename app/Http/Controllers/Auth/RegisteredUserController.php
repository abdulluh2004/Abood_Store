<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // dd($request);
        $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'image' => ['image', 'nullable' , 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'phone_number' => ['nullable','string', 'max:20'],
            'country' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'address1' => ['nullable' , 'string', 'max:255'],
            'address2' => ['nullable' , 'string', 'max:255'],
            'pincode' => ['nullable' , 'string' , 'max:255'],
        ]);

        if ($request->hasFile('image')) {
            $image_path = $request->file('image')->store('users', 'public');
        }else{
            $image_path = '';
        }

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $image_path,
            'phone_number' => $request->phone_number,
            'country' => $request->country,
            'city' => $request->city,
            'address1' => $request->address1,
            'address2' => $request->address2,
            'pincode' => $request->pincode,
        ]);

        event(new Registered($user));

        Auth::login($user);

        if (Auth::user()->is_admin == 0) {
            return redirect()->intended(route('website.index', absolute: true));
        } else {
            return redirect()->intended(route('admin.dashboard', absolute: true));
        }
    }
}
