<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        $num1 = rand(1, 99);
        $num2 = rand(1, 99);
        session(['captcha_answer' => $num1 + $num2]);
        
        return view('auth.login', compact('num1', 'num2'));
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha' => 'required|numeric',
        ]);

        if ((int)$request->captcha !== session('captcha_answer')) {
            return back()->withErrors([
                'captcha' => 'Incorrect captcha answer. Please try again.',
            ])->onlyInput('email');
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            session()->forget('captcha_answer');
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showRegisterForm(): View
    {
        $num1 = rand(1, 99);
        $num2 = rand(1, 99);
        session(['captcha_answer' => $num1 + $num2]);
        
        return view('auth.register', compact('num1', 'num2'));
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'captcha' => 'required|numeric',
        ]);

        if ((int)$request->captcha !== session('captcha_answer')) {
            return back()->withErrors([
                'captcha' => 'Incorrect captcha answer. Please try again.',
            ])->withInput($request->except('password', 'password_confirmation'));
        }

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Illuminate\Support\Facades\Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        session()->forget('captcha_answer');

        return redirect()->route('dashboard');
    }
}
