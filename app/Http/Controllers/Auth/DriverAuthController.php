<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DriverAuthController extends Controller
{
    protected string $guard = 'driver';

    public function showLoginForm()
    {
        return view('driver.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember' => 'nullable',
        ]);

        $user = \App\Models\User::where('email', $data['email'])->first();

        $error = null;

        if (!$user) {
            $error = 'The provided credentials do not match our records.';
        } elseif (!Hash::check($data['password'], $user->password)) {
            $error = 'The provided credentials do not match our records.';
        } elseif (strtolower((string) ($user->role ?? '')) !== 'driver') {
            $error = 'This account is not authorized for the driver portal.';
        } elseif ($user->is_active === false) {
            $error = 'This driver account has been disabled.';
        }

        if ($error) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $error,
                    'errors' => ['email' => [$error]],
                ], 422);
            }

            return back()->withErrors(['email' => $error])->onlyInput('email');
        }

        Auth::guard($this->guard)->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Driver login successful',
                'redirect' => '/driver/dashboard',
            ]);
        }

        return redirect()->to('/driver/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard($this->guard)->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Driver logged out successfully']);
        }

        return redirect()->route('driver.login');
    }
}
