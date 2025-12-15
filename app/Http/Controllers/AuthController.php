<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLogin()
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.login');
    }

    public function showRegister()
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        return view('auth.register');
    }

    public function login(Request $request)
    {
        // Debug: log attempt
        \Log::info('Login attempt', [
            'email' => $request->email,
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            \Log::info('Login successful', ['user_id' => Auth::id(), 'name' => Auth::user()->name]);
            
            // Redirect intended atau ke dashboard
            return redirect()->intended(route('dashboard'));
        }

        \Log::warning('Login failed', ['email' => $request->email]);
        
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email'));
    }

    public function register(Request $request)
    {
        \Log::info('Registration attempt', ['email' => $request->email]);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'npm' => 'required|string|max:20',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'institution' => 'required|string|max:255',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,user',
        ]);

        if ($validator->fails()) {
            \Log::warning('Registration validation failed', $validator->errors()->toArray());
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'npm' => $request->npm,
            'email' => $request->email,
            'phone' => $request->phone,
            'institution' => $request->institution,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        Auth::login($user);

        \Log::info('Registration successful', ['user_id' => $user->id]);
        
        return redirect()->route('dashboard')->with('success', 'Registrasi berhasil! Selamat datang di SITARIS ESO.');
    }

    public function logout(Request $request)
    {
        \Log::info('Logout', ['user_id' => Auth::id()]);
        
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login')->with('success', 'Logout berhasil.');
    }
}