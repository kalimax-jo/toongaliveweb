<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use App\Models\Category;
use App\Models\ReelLike;
use App\Models\VendorFollow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PublicReelsController extends Controller
{
    /**
     * Check if Night Life category is active
     */
    private function isNightLifeActive()
    {
        $category = Category::where('slug', 'nightlife')
            ->orWhere('name', 'Night Life')
            ->first();
        
        return $category && $category->is_active;
    }

    /**
     * Get approved reels for public viewing
     */
    public function index(Request $request)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable',
                'data' => []
            ], 403);
        }

        $user = $request->user('sanctum') ?? $request->user() ?? auth()->user();
        $userId = $user?->id;
        $recentBoostDate = now()->subDay();
        $freshBoostDate = now()->subDays(3);
        $enforceActiveOnly = $request->boolean('active_only', false);

        $reelsQuery = Reel::query()
            ->with([
                'product.currency',
                'product.vendor',
                'vendor',
                'vendorProfile',
                'offer.product',
                'offer.vendor',
            ])
            ->when(Schema::hasColumn('reels', 'status'), function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('status')
                        ->orWhereIn(DB::raw('LOWER(TRIM(status))'), ['approved', 'published', 'active']);
                });
            })
            ->when($enforceActiveOnly && Schema::hasColumn('reels', 'is_active'), function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('is_active')
                        ->orWhereIn('is_active', [true, 1, '1']);
                });
            });

        if ($userId) {
            $reelsQuery->withExists([
                'likes as is_liked_by_user' => fn ($query) => $query->where('user_id', $userId),
                'saves as is_saved_by_user' => fn ($query) => $query->where('user_id', $userId),
            ]);

            $reelsQuery->select('reels.*');
            $reelsQuery->leftJoin('products as linked_product', 'linked_product.id', '=', 'reels.linked_product_id');

            $followSub = VendorFollow::select('vendor_follows.vendor_id')
                ->where('vendor_follows.user_id', $userId);

            $reelsQuery->leftJoinSub($followSub, 'vf', function ($join) {
                $join->on('vf.vendor_id', '=', 'reels.vendor_id');
            });

            $vendorPreferenceSub = DB::table('reel_likes')
                ->select('reels.vendor_id', DB::raw('COUNT(*) as weight'))
                ->join('reels', 'reels.id', '=', 'reel_likes.reel_id')
                ->where('reel_likes.user_id', $userId)
                ->groupBy('reels.vendor_id');

            $reelsQuery->leftJoinSub($vendorPreferenceSub, 'vendor_pref', function ($join) {
                $join->on('vendor_pref.vendor_id', '=', 'reels.vendor_id');
            });

            $categoryPreferenceSub = DB::table('reel_likes')
                ->select('products.category_id', DB::raw('COUNT(*) as weight'))
                ->join('reels', 'reels.id', '=', 'reel_likes.reel_id')
                ->join('products', 'products.id', '=', 'reels.linked_product_id')
                ->where('reel_likes.user_id', $userId)
                ->groupBy('products.category_id');

            $reelsQuery->leftJoinSub($categoryPreferenceSub, 'category_pref', function ($join) {
                $join->on('category_pref.category_id', '=', 'linked_product.category_id');
            });

            $productPreferenceSub = DB::table('reel_likes')
                ->select('reels.linked_product_id as product_id', DB::raw('COUNT(*) as weight'))
                ->join('reels', 'reels.id', '=', 'reel_likes.reel_id')
                ->where('reel_likes.user_id', $userId)
                ->whereNotNull('reels.linked_product_id')
                ->groupBy('reels.linked_product_id');

            $reelsQuery->leftJoinSub($productPreferenceSub, 'product_pref', function ($join) {
                $join->on('product_pref.product_id', '=', 'reels.linked_product_id');
            });

            $reelsQuery->addSelect([
                'is_following_vendor' => DB::raw('CASE WHEN vf.vendor_id IS NULL THEN 0 ELSE 1 END'),
            ]);

            $reelsQuery->selectRaw(
                '((CASE WHEN vf.vendor_id IS NULL THEN 0 ELSE 1 END) * 100) +
                 (COALESCE(vendor_pref.weight, 0) * 10) +
                 (COALESCE(category_pref.weight, 0) * 5) +
                 (COALESCE(product_pref.weight, 0) * 2) +
                 CASE
                    WHEN reels.created_at >= ? THEN 8
                    WHEN reels.created_at >= ? THEN 4
                    ELSE 0
                 END AS personalization_score',
                [$recentBoostDate, $freshBoostDate]
            );

            $reelsQuery->orderByDesc('personalization_score');
        }

        $reelsQuery->orderByDesc('reels.created_at');

        $reels = $reelsQuery->get();

        $reels->transform(function ($reel) use ($userId) {
            $reel->setAttribute('is_liked_by_user', $userId ? (bool) $reel->is_liked_by_user : false);
            $reel->setAttribute('is_following_vendor', $userId ? (bool) ($reel->is_following_vendor ?? false) : false);
            $reel->setAttribute('is_saved_by_user', $userId ? (bool) ($reel->is_saved_by_user ?? false) : false);

            if (isset($reel->personalization_score)) {
                unset($reel->personalization_score);
            }

            return $reel;
        });

        return response()->json(['data' => $reels]);
    }

    /**
     * Get a single reel
     */
    public function show(Request $request, $id)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable'
            ], 403);
        }

        $user = $request->user('sanctum') ?? $request->user() ?? auth()->user();
        $userId = $user?->id;
        $enforceActiveOnly = $request->boolean('active_only', false);

        $reelQuery = Reel::with(['product.currency', 'product.vendor', 'vendor', 'vendorProfile', 'offer.product', 'offer.vendor'])
            ->when(Schema::hasColumn('reels', 'status'), function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('status')
                        ->orWhereIn(DB::raw('LOWER(TRIM(status))'), ['approved', 'published', 'active']);
                });
            })
            ->when($enforceActiveOnly && Schema::hasColumn('reels', 'is_active'), function ($query) {
                $query->where(function ($q) {
                    $q->whereNull('is_active')
                        ->orWhereIn('is_active', [true, 1, '1']);
                });
            });

        if ($userId) {
            $reelQuery->withExists([
                'likes as is_liked_by_user' => fn ($query) => $query->where('user_id', $userId),
                'saves as is_saved_by_user' => fn ($query) => $query->where('user_id', $userId),
            ]);
        }

        $reel = $reelQuery->findOrFail($id);
        $reel->setAttribute('is_liked_by_user', $userId ? (bool) $reel->is_liked_by_user : false);
        $reel->setAttribute('is_saved_by_user', $userId ? (bool) ($reel->is_saved_by_user ?? false) : false);
        $isFollowing = $userId
            ? VendorFollow::where('user_id', $userId)
                ->where('vendor_id', $reel->vendor_id)
                ->exists()
            : false;
        $reel->setAttribute('is_following_vendor', $isFollowing);

        return response()->json($reel);
    }

    /**
     * Like/unlike a reel
     */
    public function like(Request $request, $id)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable'
            ], 403);
        }

        $user = $request->user('sanctum') ?? $request->user() ?? auth()->user();

        if (!$user) {
            return response()->json([
                'message' => 'Authentication required to like reels.',
            ], 401);
        }

        $reel = Reel::findOrFail($id);

        $liked = false;
        $likesCount = $reel->likes_count ?? 0;

        DB::transaction(function () use ($reel, $user, &$liked, &$likesCount) {
            $existing = ReelLike::where('reel_id', $reel->id)
                ->where('user_id', $user->id)
                ->first();

            if ($existing) {
                $existing->delete();
                $liked = false;
            } else {
                ReelLike::firstOrCreate([
                    'reel_id' => $reel->id,
                    'user_id' => $user->id,
                ]);
                $liked = true;
            }

            $likesCount = ReelLike::where('reel_id', $reel->id)->count();
            $reel->likes_count = $likesCount;
            $reel->save();
        });

        return response()->json([
            'success' => true,
            'is_liked' => $liked,
            'likes_count' => $likesCount,
        ]);
    }

    /**
     * Increment view count after user watches for 2 seconds
     */
    public function view(Request $request, $id)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable'
            ], 403);
        }

        $reel = Reel::findOrFail($id);
        
        // Increment the views_count
        $reel->increment('views_count');

        return response()->json([
            'success' => true,
            'views_count' => $reel->views_count
        ]);
    }

    /**
     * Check if reels feature is enabled
     */
    public function checkStatus()
    {
        $isActive = $this->isNightLifeActive();
        
        return response()->json([
            'enabled' => $isActive,
            'message' => $isActive 
                ? 'Reels feature is active' 
                : 'Reels feature is currently unavailable'
        ]);
    }

    /**
     * Get comments for a reel
     */
    public function comments($id)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable'
            ], 403);
        }

        $reel = Reel::findOrFail($id);
        
        $comments = $reel->comments()
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($comments);
    }

    /**
     * Post a comment on a reel
     */
    public function postComment(Request $request, $id)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable'
            ], 403);
        }

        $request->validate([
            'comment' => 'required|string|max:500',
            'guest_name' => 'nullable|string|max:100' // For guest users
        ]);

        $reel = Reel::findOrFail($id);
        
        // Get user ID if authenticated, otherwise null for guest
        $userId = auth()->check() ? auth()->id() : null;
        
        $comment = $reel->comments()->create([
            'user_id' => $userId,
            'comment' => $request->comment
        ]);

        // Increment comments count
        $reel->increment('comments_count');

        // Load user relationship if exists
        if ($userId) {
            $comment->load('user:id,name,email');
        } else {
            // For guest comments, create a dummy user object
            $comment->user = (object) [
                'id' => null,
                'name' => $request->guest_name ?: 'Guest',
                'email' => null
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $comment
        ]);
    }
}


