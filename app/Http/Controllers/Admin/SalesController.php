<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SalesController extends Controller
{
    /**
     * Display a listing of sales users.
     */
    public function index()
    {
        // Only admin can view sales management
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized');
        }

        $siteSettings = \App\Models\Setting::getPublicSettings();
        return view('admin.sales.index', compact('siteSettings'));
    }

    /**
     * Get sales users data for API
     */
    public function getSalesUsers()
    {
        // Only admin can view sales data
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $salesUsers = User::where('role', 'sales')
            ->select('id', 'name', 'email', 'is_active', 'last_login_at', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'sales_users' => $salesUsers
        ]);
    }

    /**
     * Store a newly created sales user.
     */
    public function store(Request $request)
    {
        // Only admin can create sales users
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $salesUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'sales',
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Sales user created successfully',
            'sales_user' => $salesUser
        ]);
    }

    /**
     * Display the specified sales user.
     */
    public function show($id)
    {
        // Only admin can view sales user details
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $salesUser = User::where('role', 'sales')->findOrFail($id);

        return response()->json([
            'sales_user' => $salesUser
        ]);
    }

    /**
     * Update the specified sales user.
     */
    public function update(Request $request, $id)
    {
        // Only admin can update sales users
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $salesUser = User::where('role', 'sales')->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $salesUser->id,
            'password' => 'nullable|string|min:8|confirmed',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'error' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $salesUser->name = $request->name;
        $salesUser->email = $request->email;
        $salesUser->is_active = $request->has('is_active') ? $request->is_active : $salesUser->is_active;

        if ($request->filled('password')) {
            $salesUser->password = Hash::make($request->password);
        }

        $salesUser->save();

        return response()->json([
            'success' => true,
            'message' => 'Sales user updated successfully',
            'sales_user' => $salesUser
        ]);
    }

    /**
     * Remove the specified sales user.
     */
    public function destroy($id)
    {
        // Only admin can delete sales users
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $salesUser = User::where('role', 'sales')->findOrFail($id);
        $salesUser->delete();

        return response()->json([
            'success' => true,
            'message' => 'Sales user deleted successfully'
        ]);
    }

    /**
     * Toggle active status of sales user
     */
    public function toggleStatus($id)
    {
        // Only admin can toggle status
        if (!auth()->user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $salesUser = User::where('role', 'sales')->findOrFail($id);
        $salesUser->is_active = !$salesUser->is_active;
        $salesUser->save();

        return response()->json([
            'success' => true,
            'message' => 'Sales user status updated successfully',
            'sales_user' => $salesUser
        ]);
    }
}
