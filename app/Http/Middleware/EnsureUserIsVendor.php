<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsVendor
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user() || $request->user()->role !== 'vendor') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized. Vendor access required.'], 403);
            }
            return redirect()->route('vendor.login');
        }

        return $next($request);
    }
}