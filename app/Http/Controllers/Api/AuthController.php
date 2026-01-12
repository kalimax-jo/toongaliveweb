<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\EmailVerificationCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Carbon\Carbon;

class AuthController extends Controller
{
    /**
     * Send verification code to email
     */
    public function sendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        // Basic resend throttle: 60s window
        $recent = EmailVerificationCode::where('email', $request->email)
            ->where('created_at', '>', Carbon::now()->subSeconds(60))
            ->latest()
            ->first();

        if ($recent && !$recent->used && $recent->expires_at->isFuture()) {
            $wait = max(1, 60 - $recent->created_at->diffInSeconds(Carbon::now()));
            return response()->json([
                'message' => 'A code was just sent. Please wait before requesting a new one.',
                'retry_after' => $wait,
            ], 429);
        }

        // Generate 6-digit code
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store code (expires in 10 minutes)
        EmailVerificationCode::create([
            'email' => $request->email,
            'code' => $code,
            'expires_at' => Carbon::now()->addMinutes(10),
            'used' => false
        ]);

        // Send email using Mailable
        try {
            $expires = (int) (env('OTP_EXP_MINUTES', 10));
            // Prefer configured from name/email if set in env
            Mail::to($request->email)
                ->send(new VerificationCodeMail($code));
        } catch (\Exception $e) {
            // For development, just return the code
            return response()->json([
                'message' => 'Verification code sent',
                'dev_code' => $code // Remove this in production!
            ]);
        }

        return response()->json([
            'message' => 'Verification code sent to your email'
        ]);
    }

    /**
     * Verify code and register/login user
     */
    public function verifyCodeAndAuth(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
            'name' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6'
        ]);

        // Find valid verification code
        $verification = EmailVerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$verification) {
            return response()->json([
                'message' => 'Invalid or expired verification code'
            ], 422);
        }

        // Mark code as used
        $verification->markAsUsed();

        // Find or create user
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Register new user
            $user = User::create([
                'name' => $request->name ?? explode('@', $request->email)[0],
                'email' => $request->email,
                'password' => $request->password ? Hash::make($request->password) : Hash::make(Str::random(32)),
                'email_verified_at' => Carbon::now(),
                'provider' => 'email'
            ]);
        } else {
            // Existing user - just verify email
            $user->update([
                'email_verified_at' => Carbon::now()
            ]);
        }

        // Track last login
        $user->forceFill([
            'last_login_at' => Carbon::now(),
        ])->save();

        // Create token
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Authentication successful',
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Login with email and password
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string'
        ]);

        if (!Auth::attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid credentials'
            ], 401);
        }

        $user = Auth::user();
        $user->forceFill([
            'last_login_at' => Carbon::now(),
        ])->save();
        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token
        ]);
    }

    /**
     * Redirect to Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google OAuth callback
     */
    public function handleGoogleCallback()
    {
        try {
            $driver = Socialite::driver('google');
            if (app()->environment('local')) {
                $driver = $driver->stateless();
            }
            $googleUser = $driver->user();

            $user = $this->findOrCreateGoogleUser($googleUser);

            Auth::login($user);
            $token = $user->createToken('auth-token')->plainTextToken;

            return redirect()->to(env('FRONTEND_URL', '/') . '?token=' . $token);
        } catch (\Exception $e) {
            if ($e instanceof \RuntimeException && $e->getMessage() === 'google_not_allowed') {
                return redirect()->to(env('FRONTEND_URL', '/login') . '?error=google_not_allowed');
            }
            \Log::error('Google OAuth callback failed', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            $msg = urlencode(substr($e->getMessage(), 0, 120));
            return redirect()->to(env('FRONTEND_URL', '/login') . '?error=google_auth_failed&reason=' . $msg);
        }
    }

    /**
     * Mobile Google login (expects id_token)
     */
    public function mobileGoogle(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string',
            'remember' => 'sometimes|boolean',
        ]);

        try {
            $googleUser = Socialite::driver('google')
                ->stateless()
                ->userFromToken($request->input('id_token'));
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Unable to verify Google credentials',
                'reason' => $e->getMessage(),
            ], 422);
        }

        try {
            $user = $this->findOrCreateGoogleUser($googleUser);
        } catch (\RuntimeException $e) {
            if ($e->getMessage() === 'google_not_allowed') {
                return response()->json([
                    'message' => 'Google sign-in is not allowed for this account',
                ], 403);
            }
            throw $e;
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Authentication successful',
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Shareable logic to find/install google-backed users.
     *
     * @param  \Laravel\Socialite\Contracts\User  $googleUser
     */
    private function findOrCreateGoogleUser($googleUser)
    {
        $user = User::where('google_id', $googleUser->id)
            ->orWhere('email', $googleUser->email)
            ->first();

        if ($user && $user->role && strtolower($user->role) !== 'user') {
            throw new \RuntimeException('google_not_allowed');
        }

        if ($user) {
            if (!$user->google_id) {
                $user->update([
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    'email_verified_at' => Carbon::now(),
                ]);
            }
        } else {
            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'password' => Hash::make(Str::random(32)),
                'email_verified_at' => Carbon::now(),
                'provider' => 'google',
                'role' => 'user',
            ]);
        }

        $user->forceFill([
            'last_login_at' => Carbon::now(),
        ])->save();

        return $user;
    }

    /**
     * Get authenticated user
     */
    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'first_name' => 'sometimes|nullable|string|max:120',
            'last_name' => 'sometimes|nullable|string|max:120',
            'date_of_birth' => 'sometimes|nullable|date',
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = '/storage/' . $path;
        }

        if (!array_key_exists('name', $validated) &&
            (array_key_exists('first_name', $validated) || array_key_exists('last_name', $validated))) {
            $first = $validated['first_name'] ?? $user->first_name;
            $last = $validated['last_name'] ?? $user->last_name;
            $fullName = trim(($first ?? '') . ' ' . ($last ?? ''));
            if ($fullName !== '') {
                $validated['name'] = $fullName;
            }
        }

        $user->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully',
            'user' => $user->fresh()
        ]);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }
}
