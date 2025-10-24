<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class PublicController extends Controller
{
    public function welcome()
    {
        // Get active categories
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('welcome-new', compact('categories'));
    }

    // API endpoint for top level categories (used by SPA clients)
    public function topCategoriesApi()
    {
    $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        return response()->json($categories->map(function($c) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'description' => $c->description,
                'product_count' => method_exists($c, 'getActiveProductsCount') ? $c->getActiveProductsCount() : null,
            ];
        }));
    }
    
    public function reels()
    {
        // Check if Night Life category is active
        $category = \App\Models\Category::where('slug', 'nightlife')
            ->orWhere('name', 'Night Life')
            ->first();
        
        if (!$category || !$category->is_active) {
            abort(403, 'Reels feature is currently unavailable. The Night Life category is not active.');
        }

        return view('reels');
    }
}
