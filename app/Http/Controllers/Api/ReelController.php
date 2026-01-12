<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reel;
use App\Models\ReelLike;
use App\Models\ReelComment;
use App\Models\ReelSave;
use App\Models\ReelView;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReelController extends Controller
{
    public function index(Request $request)
    {
        $userId = optional($request->user('sanctum') ?? $request->user() ?? auth()->user())->id;

        $reels = Reel::with([
            'vendor',
            'vendorProfile',
            'product.vendor',
            'product.currency',
            'offer.product',
            'offer.vendor',
            'offer.ticket',
        ])
        ->withCount(['vendorFollowers as followers_count'])
        ->when($userId, fn($q) => $q->withExists([
            'saves as is_saved_by_user' => fn($query) => $query->where('user_id', $userId),
        ]))
        ->orderByDesc('created_at')
        ->paginate(12);
        return response()->json($reels);
    }

    public function show(Request $request, $id)
    {
        $userId = optional($request->user('sanctum') ?? $request->user() ?? auth()->user())->id;

        $reel = Reel::with([
            'vendor',
            'vendorProfile',
            'product.vendor',
            'product.currency',
            'offer.product',
            'offer.vendor',
            'offer.ticket',
            'comments.user',
            'likes',
            'saves'
        ])
        ->withCount(['vendorFollowers as followers_count'])
        ->when($userId, fn($q) => $q->withExists([
            'saves as is_saved_by_user' => fn($query) => $query->where('user_id', $userId),
        ]))
        ->findOrFail($id);
        return response()->json($reel);
    }

    public function saved(Request $request)
    {
        $user = $request->user('sanctum') ?? $request->user() ?? auth()->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $reels = Reel::with([
            'vendor',
            'vendorProfile',
            'product.vendor',
            'product.currency',
            'offer.product',
            'offer.vendor',
            'offer.ticket',
        ])
        ->withCount(['vendorFollowers as followers_count'])
        ->withExists(['saves as is_saved_by_user' => fn($q) => $q->where('user_id', $user->id)])
        ->whereHas('saves', fn($q) => $q->where('user_id', $user->id))
        ->where(function ($q) {
            $q->whereNull('status')
              ->orWhereIn(DB::raw('LOWER(TRIM(status))'), ['approved', 'published', 'active']);
        })
        ->where(function ($q) {
            $q->whereNull('is_active')
              ->orWhereIn('is_active', [true, 1, '1']);
        })
        ->orderByDesc('reels.created_at')
        ->paginate(12);

        return response()->json($reels);
    }

    public function like(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $reel = Reel::findOrFail($id);

        $existing = ReelLike::where('reel_id', $id)->where('user_id', $user->id)->first();

        DB::beginTransaction();
        try {
            if ($existing) {
                // unlike
                $existing->delete();
                $reel->decrement('likes_count');
                $liked = false;
            } else {
                ReelLike::create(['reel_id' => $id, 'user_id' => $user->id]);
                $reel->increment('likes_count');
                $liked = true;
            }
            DB::commit();
            return response()->json(['liked' => $liked, 'likes_count' => $reel->likes_count]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function comment(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate(['comment' => 'required|string']);
        $reel = Reel::findOrFail($id);

        DB::beginTransaction();
        try {
            $comment = ReelComment::create(['reel_id' => $id, 'user_id' => $user->id, 'comment' => $request->input('comment')]);
            $reel->increment('comments_count');
            DB::commit();
            return response()->json(['comment' => $comment, 'comments_count' => $reel->comments_count]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function save(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $reel = Reel::findOrFail($id);
        $existing = ReelSave::where('reel_id', $id)->where('user_id', $user->id)->first();

        DB::beginTransaction();
        try {
            if ($existing) {
                $existing->delete();
                $reel->decrement('saves_count');
                $saved = false;
            } else {
                ReelSave::create(['reel_id' => $id, 'user_id' => $user->id]);
                $reel->increment('saves_count');
                $saved = true;
            }
            DB::commit();
            return response()->json(['saved' => $saved, 'saves_count' => $reel->saves_count]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // Record a view if watched for >= 3 seconds. Public access.
    public function view(Request $request, $id)
    {
        $reel = Reel::findOrFail($id);

        $seconds = (int) ($request->input('watched_seconds', 0));
        if ($seconds < 3) {
            return response()->json(['counted' => false, 'views_count' => $reel->views_count]);
        }

        $sessionId = $request->session()->getId();
        $ip = $request->ip();
        $ua = substr((string) $request->userAgent(), 0, 1000);

        // De-duplicate: one count per session per reel per hour
        $recent = ReelView::where('reel_id', $reel->id)
            ->where(function ($q) use ($sessionId, $ip) {
                if ($sessionId) $q->orWhere('session_id', $sessionId);
                if ($ip) $q->orWhere('ip', $ip);
            })
            ->where('created_at', '>=', now()->subHour())
            ->exists();

        if ($recent) {
            return response()->json(['counted' => false, 'views_count' => $reel->views_count]);
        }

        ReelView::create([
            'reel_id' => $reel->id,
            'user_id' => optional($request->user())->id,
            'session_id' => $sessionId,
            'ip' => $ip,
            'user_agent' => $ua,
            'watched_seconds' => $seconds,
        ]);

        $reel->increment('views_count');

        return response()->json(['counted' => true, 'views_count' => $reel->views_count]);
    }
}
