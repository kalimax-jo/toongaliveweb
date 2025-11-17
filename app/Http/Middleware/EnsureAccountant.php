<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountant
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if (!$user || strtolower((string) ($user->role ?? '')) !== 'accountant') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Accountant access required.'], 403);
            }
            return redirect()->route('accountant.login');
        }

        return $next($request);
    }
}
