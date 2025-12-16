<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'contact_info' => 'required|string|max:255',
            'role' => 'required|in:driver,parking_admin',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'contact_info' => $validated['contact_info'],
            'role' => $validated['role'],
            'account_status' => 'active',
        ]);

        Auth::login($user);

        if ($user->isParkingAdmin()) {
            return redirect()->route('parking-admin.dashboard');
        }

        return redirect()->route('driver.dashboard');
    }
}
