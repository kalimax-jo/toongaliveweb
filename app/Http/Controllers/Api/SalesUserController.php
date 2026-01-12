<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class SalesUserController extends Controller
{
    protected array $allowedRoles = ['partner', 'vendor', 'driver'];

    public function index()
    {
        $users = User::select('id','name','email','role','is_active','last_login_at','created_at')
            ->whereIn('role', $this->allowedRoles)
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['users' => $users]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required','string', Rule::in($this->allowedRoles)],
            'is_active' => 'nullable|boolean',
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ];

        if (Schema::hasColumn('users', 'is_active')) {
            $payload['is_active'] = $request->has('is_active') ? (bool) $validated['is_active'] : true;
        }

        $user = User::create($payload);

        return response()->json([
            'success' => true,
            'message' => 'User created',
            'user' => $user,
        ]);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        if (!in_array($user->role, $this->allowedRoles, true)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required','string', Rule::in($this->allowedRoles)],
            'is_active' => 'nullable|boolean',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (Schema::hasColumn('users', 'is_active') && $request->has('is_active')) {
            $user->is_active = (bool) $validated['is_active'];
        }

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'User updated',
            'user' => $user,
        ]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if (!in_array($user->role, $this->allowedRoles, true)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $user->delete();

        return response()->json(['success' => true, 'message' => 'User deleted']);
    }

    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);
        if (!in_array($user->role, $this->allowedRoles, true)) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if (!Schema::hasColumn('users', 'is_active')) {
            return response()->json(['error' => 'Status not available'], 422);
        }

        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json(['success' => true, 'message' => 'User status updated', 'user' => $user]);
    }
}
