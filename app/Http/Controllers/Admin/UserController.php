<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    // include 'client' role so admins can assign clients as a role
    protected $availableRoles = ['admin','sales','accountant','ads_manager','system','partner','vendor','client','driver'];

    public function index()
    {
        // Allow client role for development - TEMPORARY FIX
        if (!auth()->user() || !in_array(auth()->user()->role, ['admin', 'client'])) {
            abort(403, 'Unauthorized');
        }

        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.users', compact('siteSettings'));
    }

    public function list()
    {
        // Allow client role for development - TEMPORARY FIX
        if (!auth()->user() || !in_array(auth()->user()->role, ['admin', 'client'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $users = User::select('id','name','email','role','is_active','last_login_at','created_at')->orderBy('created_at','desc')->get();
        return response()->json(['users' => $users]);
    }

    public function store(Request $request)
    {
        // Allow client role for development - TEMPORARY FIX
        if (!auth()->user() || !in_array(auth()->user()->role, ['admin', 'client'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:' . implode(',', $this->availableRoles),
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'is_active' => $request->has('is_active') ? (bool)$request->is_active : true,
        ]);

        return response()->json(['success' => true, 'message' => 'User created', 'user' => $user]);
    }

    public function show($id)
    {
        // Allow client role for development - TEMPORARY FIX
        if (!auth()->user() || !in_array(auth()->user()->role, ['admin', 'client'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $user = User::findOrFail($id);
        return response()->json(['user' => $user]);
    }

    public function update(Request $request, $id)
    {
        // Allow client role for development - TEMPORARY FIX
        if (!auth()->user() || !in_array(auth()->user()->role, ['admin', 'client'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $user = User::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:' . implode(',', $this->availableRoles),
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => 'Validation failed', 'errors' => $validator->errors()], 422);
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->is_active = $request->has('is_active') ? (bool)$request->is_active : $user->is_active;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return response()->json(['success' => true, 'message' => 'User updated', 'user' => $user]);
    }

    public function destroy($id)
    {
        // Allow client role for development - TEMPORARY FIX
        if (!auth()->user() || !in_array(auth()->user()->role, ['admin', 'client'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['success' => true, 'message' => 'User deleted']);
    }

    public function toggleStatus($id)
    {
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $user = User::findOrFail($id);
        $user->is_active = !$user->is_active;
        $user->save();

        return response()->json(['success' => true, 'message' => 'User status updated', 'user' => $user]);
    }
}
