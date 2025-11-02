<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryFeaturedProduct;

class CategoryLandingApiController extends Controller
{
    public function categories()
    {
        $cats = Category::orderBy('name')->get(['id','name','slug']);
        $counts = CategoryFeaturedProduct::selectRaw('category_id, COUNT(*) as cnt')
            ->groupBy('category_id')->get()->keyBy('category_id');

        $list = $cats->map(function ($c) use ($counts) {
            return [
                'id' => $c->id,
                'name' => $c->name,
                'slug' => $c->slug,
                'featured_count' => (int) ($counts->get($c->id)->cnt ?? 0),
            ];
        });

        return response()->json(['categories' => $list]);
    }

    public function show($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail(['id','name','slug']);
        $featured = CategoryFeaturedProduct::with(['product:id,name'])
            ->where('category_id', $category->id)
            ->orderBy('order_index')->get([ 'id','category_id','product_id','title','description','image_url','order_index','is_active' ]);

        return response()->json([
            'category' => $category,
            'featured' => $featured,
        ]);
    }

    public function store(Request $request, $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail(['id']);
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
        $item = CategoryFeaturedProduct::create($data);
        return response()->json(['item' => $item], 201);
    }

    public function update(Request $request, $slug, $id)
    {
        $category = Category::where('slug', $slug)->firstOrFail(['id']);
        $item = CategoryFeaturedProduct::where('category_id', $category->id)->findOrFail($id);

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
        return response()->json(['item' => $item]);
    }

    public function destroy($slug, $id)
    {
        $category = Category::where('slug', $slug)->firstOrFail(['id']);
        $item = CategoryFeaturedProduct::where('category_id', $category->id)->findOrFail($id);
        $item->delete();
        return response()->json(['success' => true]);
    }
}

