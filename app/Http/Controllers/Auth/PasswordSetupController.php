<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class PasswordSetupController extends Controller
{
    public function show(string $token)
    {
        $data = Cache::get('password_setup:' . $token);
        if (!$data || empty($data['user_id'])) {
            abort(404, 'Invalid or expired link.');
        }
        return view('auth.set_password', ['token' => $token]);
    }

    public function store(Request $request, string $token)
    {
        $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $data = Cache::get('password_setup:' . $token);
        if (!$data || empty($data['user_id'])) {
            return back()->withErrors(['token' => 'This link is invalid or has expired.']);
        }

        $user = User::find($data['user_id']);
        if (!$user) {
            return back()->withErrors(['user' => 'User not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        Cache::forget('password_setup:' . $token);

        return redirect('/vendor/login')->with('status', 'Password set successfully. Please log in.');
    }
}

