<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // show register form
    public function showRegister()
    {
        return view('auth.register');
    }

    // handle register
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'phone'    => 'nullable|string|max:20',
            'address'  => 'nullable|string|max:255',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'address'  => $request->address,
        ]);

        Auth::login($user);

        // save user name in cookie for 7 days (just for greeting)
        $cookie = Cookie::make('user_name', $user->name, 60 * 24 * 7);

        return redirect()->route('vehicles.index')->withCookie($cookie)->with('success', 'Welcome ' . $user->name . '!');
    }

    // show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // handle login
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        // remember me checkbox
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // store last login time in cookie
            $cookie = Cookie::make('last_login', now()->toDateTimeString(), 60 * 24 * 30);

            return redirect()->intended(route('vehicles.index'))
                ->withCookie($cookie)
                ->with('success', 'Welcome back, ' . Auth::user()->name . '!');
        }

        return back()->withErrors(['email' => 'Wrong email or password.'])->withInput();
    }

    // handle logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // forget the user_name cookie on logout
        $cookie = Cookie::forget('user_name');

        return redirect()->route('login')->withCookie($cookie)->with('success', 'Logged out successfully.');
    }
}
