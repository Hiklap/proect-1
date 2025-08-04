<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'login' => 'required|unique:users',
            'password' => 'required|min:6',
            'full_name' => 'required|string|max:100',
            'phone' => 'required|regex:/^\+7\d{10}$/',
            'email' => 'required|email|unique:users'
        ]);

        \App\Models\User::create([
            'login' => $validated['login'],
            'password' => Hash::make($validated['password']),
            'full_name' => $validated['full_name'],
            'phone' => $validated['phone'],
            'email' => $validated['email']
        ]);

        return redirect()->route('login')->with('success', 'Регистрация успешна! Теперь вы можете войти.');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        if ($credentials['login'] === 'adminka') {
            $user = \App\Models\User::where('login', 'adminka')->first();
            if ($user && Hash::check($credentials['password'], $user->password)) {
                $request->session()->put('admin', true);
                Auth::login($user);
                return redirect()->route('admin');
            }
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors(['login' => 'Неверный логин или пароль'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}