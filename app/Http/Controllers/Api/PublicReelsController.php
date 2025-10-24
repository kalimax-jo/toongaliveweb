<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use App\Models\Category;
use Illuminate\Http\Request;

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

        $reels = Reel::with(['product.currency', 'vendor'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($reels);
    }

    /**
     * Get a single reel
     */
    public function show($id)
    {
        // Check if Night Life category is active
        if (!$this->isNightLifeActive()) {
            return response()->json([
                'message' => 'Reels feature is currently unavailable'
            ], 403);
        }

        $reel = Reel::with(['product.currency', 'vendor'])
            ->where('status', 'approved')
            ->findOrFail($id);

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

        $reel = Reel::findOrFail($id);
        
        // TODO: Implement proper like system with user authentication
        // For now, just increment the counter
        $reel->increment('likes_count');

        return response()->json([
            'success' => true,
            'likes_count' => $reel->likes_count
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


