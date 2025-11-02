<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\CategoryFeaturedProduct;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class PublicCategoryController extends Controller
{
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

        $data = $items->map(function ($item) use ($category) {
            $product = $item->product;
            $image = null;
            if ($product) {
                // Prefer accessor if available, then first image, then featured_image raw
                $image = $product->featured_image_url
                    ?? data_get($product, 'images.0.path')
                    ?? $product->featured_image;
                if ($image && !preg_match('/^https?:\/\//i', $image)) {
                    // Normalize common DB variants -> public URL
                    $path = ltrim($image, '/');
                    if (Str::startsWith($path, 'public/')) {
                        $path = Str::after($path, 'public/');
                    }
                    if (Str::startsWith($path, 'storage/')) {
                        $image = '/' . $path; // already in /storage/... form
                    } elseif (Storage::disk('public')->exists($path)) {
                        $image = Storage::url($path); // /storage/... URL
                    } else {
                        $image = '/' . $path; // fall back to root-relative
                    }
                }
            }

            // Determine display description: featured item description > product description > short_description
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
                'image_url' => $item->image_url ?: $image,
                'vendor_name' => $product?->vendor?->business_name,
                'vendor_logo_url' => $product?->vendor?->logo_url ?? $product?->vendor?->logo,
                'category_name' => $product?->category?->name ?? $category->name,
                'price' => $product ? (float) ($product->price ?? 0) : null,
                'price_text' => $product->formatted_price ?? null,
                'order_index' => (int) ($item->order_index ?? 0),
            ];
        })->values();

        return response()->json(['items' => $data]);
    }
}
