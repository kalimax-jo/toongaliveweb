<?php

namespace App\Http\Middleware;

use App\Models\Partner;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsurePartner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('web')->user();

        if (!$user || strtolower((string) ($user->role ?? '')) !== 'partner') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Partner access required.'], 403);
            }
            return redirect()->route('partner.login');
        }

        $partner = Partner::where('email', $user->email)->first();
        if (!$partner) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Partner profile not found.'], 403);
            }
            abort(403, 'Partner profile not found.');
        }

        if (strtolower((string) ($partner->status ?? 'pending')) !== 'approved') {
            $message = $partner->status === 'pending'
                ? 'Partner profile is pending approval.'
                : 'Partner profile is not active.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            abort(403, $message);
        }

        $request->attributes->set('partner_id', $partner->id);
        $request->attributes->set('partner_record', $partner);

        return $next($request);
    }
}
