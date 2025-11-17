<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDriver
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = \Illuminate\Support\Facades\Auth::guard('driver')->user() ?: auth()->user();
        $expectsJson = $request->expectsJson();

        if (!$user || strtolower((string) ($user->role ?? '')) !== 'driver') {
            if ($expectsJson) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
            return redirect()->route('driver.login');
        }

        if ($user->is_active === false) {
            if ($expectsJson) {
                return response()->json(['message' => 'Driver account disabled'], 403);
            }
            abort(403, 'Driver account disabled');
        }

        $request->attributes->set('driver_user_id', $user->id);

        return $next($request);
    }
}
