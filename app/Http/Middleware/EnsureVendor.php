<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVendor
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = \Illuminate\Support\Facades\Auth::guard('vendor')->user() ?: auth()->user();
        if (!$user || strtolower((string)($user->role ?? '')) !== 'vendor') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            abort(403, 'Unauthorized');
        }

        // Attach vendor_id for downstream use
        $vendor = \App\Models\Vendor::where('user_id', $user->id)->first();
        if (!$vendor) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Vendor account not linked'], 403);
            }
            abort(403, 'Vendor account not linked');
        }

        // Ensure vendor account is active/approved
        if (strtolower((string)($vendor->status ?? '')) !== 'approved') {
            $message = strtolower((string)($vendor->status ?? 'pending')) === 'pending'
                ? 'Vendor account pending approval'
                : 'Vendor account not active';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            abort(403, $message);
        }

        $request->attributes->set('vendor_id', $vendor->id);
        return $next($request);
    }
}
