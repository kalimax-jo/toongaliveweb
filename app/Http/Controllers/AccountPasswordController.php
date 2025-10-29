<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;

class AccountPasswordController extends Controller
{
    /**
     * Update the authenticated user's password.
     *
     * - If the account was created via Google (google_id present) and no local
     *   password exists, allow setting a new password without the current password.
     * - Otherwise require the current password to be provided and validated.
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'current_password' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $needsCurrent = true;
        // If user signed up via Google and no local password exists, allow setting one
        if (!empty($user->google_id) && (empty($user->password) || $user->password === null)) {
            $needsCurrent = false;
        }

        if ($needsCurrent) {
            if (empty($data['current_password']) || !Hash::check($data['current_password'], $user->getAuthPassword())) {
                return Redirect::back()->withErrors(['current_password' => 'Current password is incorrect'])->withInput();
            }
        }

        $user->password = $data['password'];
        $user->save();

        return Redirect::to('/account?tab=reset')->with('success', 'Password updated successfully');
    }
}
