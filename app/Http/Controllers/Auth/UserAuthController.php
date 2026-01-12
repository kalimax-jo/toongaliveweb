<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserAuthController extends Controller
{
    public function showLoginForm(Request $request)
    {
        $redirect = $request->query('redirect');
        if (is_string($redirect) && $redirect !== '') {
            $intended = null;

            // Allow relative redirects like /reels?reel=123#reel-123
            if (str_starts_with($redirect, '/')) {
                $intended = $redirect;
            } else {
                // Allow absolute URLs only if same host
                $parts = parse_url($redirect);
                if (is_array($parts)) {
                    $scheme = $parts['scheme'] ?? null;
                    $host = $parts['host'] ?? null;
                    if (($scheme === 'http' || $scheme === 'https') && $host === $request->getHost()) {
                        $intended = ($parts['path'] ?? '/')
                            . (isset($parts['query']) ? ('?' . $parts['query']) : '')
                            . (isset($parts['fragment']) ? ('#' . $parts['fragment']) : '');
                    }
                }
            }

            if (is_string($intended) && $intended !== '') {
                $request->session()->put('url.intended', $intended);
            }
        }

        // Login page is responsive and works on all devices
        return view('user.auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $pendingCart = $request->session()->get('cart');
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            if ($pendingCart) {
                $request->session()->put('cart', $pendingCart);
            }
            $user = Auth::user();
            if (strtolower((string)($user->role ?? '')) !== 'user') {
                Auth::logout();
                return back()->withErrors(['email' => 'This portal is for customer accounts only. Please use the correct sign-in page for your role.'])->onlyInput('email');
            }
            return redirect()->intended('/account');
        }

        return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('user.login');
    }
}
