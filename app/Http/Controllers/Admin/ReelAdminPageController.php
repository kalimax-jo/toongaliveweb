<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reel;

class ReelAdminPageController extends Controller
{
    public function preview($id)
    {
        // Allow authenticated users (admin or sales) to preview reels
        if (!auth()->check()) {
            abort(403, 'You must be logged in to view this page.');
        }

        $user = auth()->user();
        $role = strtolower((string) ($user->role ?? ''));
        
        // Allow admin and sales users
        if (!in_array($role, ['admin', 'sales']) && !method_exists($user, 'isAdmin')) {
            abort(403, 'You do not have permission to view reels.');
        }
        
        if (method_exists($user, 'isAdmin') && !$user->isAdmin() && $role !== 'sales') {
            abort(403, 'You do not have permission to view reels.');
        }

        $reel = Reel::with(['product.currency'])->findOrFail($id);
        return view('admin.reel-preview', compact('reel'));
    }
}
