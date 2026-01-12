<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryFeaturedProduct;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Support\ResolvesCategoryIcons;

class PublicCategoryController extends Controller
{
    use ResolvesCategoryIcons;
    /**
     * Return featured products for a public category landing by slug.
     */
    public function featured(Request $request, string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $items = CategoryFeaturedProduct::with(['product.vendor','product.images','product.category'])
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->orderBy('order_index')
            ->get();

        $data = $items->map(fn ($item) => $this->transformLandingItem($item, $category))->values();

        return response()->json(['items' => $data]);
    }

    /**
     * Return featured products grouped by category for mobile/home consumption.
     */
    public function landing(Request $request)
    {
        $categories = Category::query()
            ->enabled()
            ->ordered()
            ->with(['featuredLandingProducts' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('order_index')
                    ->with(['product.vendor','product.images','product.category']);
            }])
            ->whereHas('featuredLandingProducts', function ($query) {
                $query->where('is_active', true);
            })
            ->get();

        $payload = $categories->map(function (Category $category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'slug' => $category->slug,
                'description' => $category->description,
                'icon_url' => $this->resolveCategoryIconUrl($category->icon, $category->slug, true, $category->icon_url),
                'items' => $category->featuredLandingProducts
                    ->map(fn ($item) => $this->transformLandingItem($item, $category))
                    ->values(),
            ];
        })->values();

        return response()->json([
            'categories' => $payload,
        ]);
    }

    protected function transformLandingItem(CategoryFeaturedProduct $item, Category $category): array
    {
        $product = $item->product;

        $image = $item->image_url ?: $this->resolveProductImage($product);

        $details = $item->description
            ?? ($product->description ?? null)
            ?? ($product->short_description ?? null);
        if (is_string($details)) {
            $details = trim(Str::limit(strip_tags($details), 300));
        }

        return [
            'id' => $item->id,
            'product_id' => $item->product_id,
            'name' => $product->name ?? null,
            'description' => $details,
            'image_url' => $image,
            'vendor_name' => $product?->vendor?->business_name,
            'vendor_logo_url' => $product?->vendor?->logo_url ?? $product?->vendor?->logo,
            'category_name' => $product?->category?->name ?? $category->name,
            'price' => $product ? (float) ($product->price ?? 0) : null,
            'price_text' => $product->formatted_price ?? null,
            'order_index' => (int) ($item->order_index ?? 0),
        ];
    }

    protected function resolveProductImage($product): ?string
    {
        if (!$product) {
            return null;
        }

        $image = $product->featured_image_url
            ?? data_get($product, 'images.0.path')
            ?? $product->featured_image;

        if (!$image) {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $image)) {
            return $image;
        }

        $path = ltrim($image, '/');
        if (Str::startsWith($path, 'public/')) {
            $path = Str::after($path, 'public/');
        }

        if (Str::startsWith($path, 'storage/')) {
            return '/' . ltrim($path, '/');
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::url($path);
        }

        return '/' . $path;
    }

}
