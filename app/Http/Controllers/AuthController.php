<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /** Show registration form */
    public function showRegisterForm()
    {
        return view('register');
    }

    /** Handle registration */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required','string','max:255'],
            'email'                 => ['required','email','max:255','unique:users,email'],
            'password'              => ['required','confirmed','min:6'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']), // HASH HERE
        ]);

        // (optional) log them in immediately
        Auth::login($user);

        return redirect()->route('items.index')->with('success', 'Registration successful!');
    }

    /** Show login form */
    public function showLoginForm()
    {
        return view('login');
    }

    /** Handle login */
    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required','email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email','password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('items.index'))
                ->with('success', 'Logged in successfully!');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password'])
            ->onlyInput('email');
    }

    /** Handle logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logged out successfully!');
    }
}
