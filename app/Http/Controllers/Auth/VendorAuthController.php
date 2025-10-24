<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;

class VendorAuthController extends Controller
{
    protected $guard = 'vendor';

    public function showLoginForm()
    {
        return view('vendor.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'remember' => 'nullable',
        ]);

        // Look up the user explicitly to enforce vendor-only login requirements
        $user = \App\Models\User::where('email', $data['email'])->first();

        $error = null;

        if (!$user) {
            $error = 'The provided credentials do not match our records.';
        } elseif (!\Illuminate\Support\Facades\Hash::check($data['password'], $user->password)) {
            $error = 'The provided credentials do not match our records.';
        } elseif (strtolower((string)($user->role ?? '')) !== 'vendor') {
            $error = 'This account is not a vendor account.';
        } else {
            // Ensure a linked Vendor record exists and is approved
            $vendor = Vendor::where('user_id', $user->id)->first();
            if (!$vendor) {
                $error = 'No vendor account is linked to this user. Please contact support.';
            } elseif (strtolower((string)($vendor->status ?? '')) !== 'approved') {
                $status = strtolower((string)($vendor->status ?? 'pending'));
                $error = $status === 'pending'
                    ? 'Your vendor account is pending approval.'
                    : 'Your vendor account is not active.';
            }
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

        // Login via the vendor guard
        Auth::guard($this->guard)->login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Vendor login successful',
                'redirect' => '/vendor/dashboard',
            ]);
        }

        return redirect()->to('/vendor/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard($this->guard)->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Vendor logged out successfully']);
        }

        return redirect()->route('vendor.login');
    }
}
