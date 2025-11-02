<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\CategoryFeaturedProduct;

class CategoryLandingController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.categories.landing-manage', compact('categories'));
    }

    public function showCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $featured = CategoryFeaturedProduct::with('product')
            ->where('category_id', $category->id)
            ->orderBy('order_index')
            ->get();
        return view('admin.categories.landing-manage', compact('category', 'featured'));
    }

    public function store(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'order_index' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['category_id'] = $category->id;
        $data['is_active'] = $request->boolean('is_active', true);
        CategoryFeaturedProduct::create($data);
        return back()->with('status', 'Featured product added');
    }

    public function update(Request $request, $slug, CategoryFeaturedProduct $item)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        abort_unless($item->category_id === $category->id, 404);
        $data = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'image_url' => 'nullable|url',
            'order_index' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        $item->update($data);
        return back()->with('status', 'Featured item updated');
    }

    public function destroy($slug, CategoryFeaturedProduct $item)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        abort_unless($item->category_id === $category->id, 404);
        $item->delete();
        return back()->with('status', 'Featured item removed');
    }
}

