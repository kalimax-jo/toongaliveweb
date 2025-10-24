<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // For demo purposes, check demo credentials
        if ($credentials['email'] === 'test@example.com' && $credentials['password'] === 'password') {
            // Create or find demo user
            $user = User::firstOrCreate(
                ['email' => 'test@example.com'],
                [
                    'name' => 'Admin User',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ]
            );

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Login successful',
                    'redirect' => '/admin'
                ]);
            }

            return redirect()->intended('/admin');
        }

        // Try normal authentication
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Login successful',
                    'redirect' => '/admin'
                ]);
            }

            return redirect()->intended('/admin');
        }

        $errorMessage = 'The provided credentials do not match our records.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $errorMessage,
                'errors' => [
                    'email' => [$errorMessage]
                ]
            ], 422);
        }

        return back()->withErrors([
            'email' => $errorMessage,
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Logged out successfully']);
        }

        return redirect('/login');
    }
}
