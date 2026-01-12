<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CategoryFeaturedProduct;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Support\ResolvesCategoryIcons;

class HomeController extends Controller
{
    use ResolvesCategoryIcons;

    /**
     * Aggregate the data required by the mobile home screen.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();

        $categories = Category::query()
            ->enabled()
            ->ordered()
            ->get(['id', 'name', 'slug', 'description', 'is_active', 'icon', 'icon_url', 'sort_order'])
            ->map(function (Category $category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'is_active' => (bool) $category->is_active,
                    'icon_url' => $this->resolveCategoryIconUrl($category->icon, $category->slug, true, $category->icon_url),
                    'sort_order' => $category->sort_order,
                ];
            })
            ->values();

        $limit = max(1, min(20, (int) $request->query('limit', 5)));
        $featured = CategoryFeaturedProduct::query()
            ->with(['product:id,name,short_description,price,featured_image,category_id,vendor_id', 'category:id,name'])
            ->where('is_active', true)
            ->orderBy('order_index')
            ->limit($limit)
            ->get()
            ->map(function (CategoryFeaturedProduct $item) {
                $product = $item->product;

                return [
                    'id' => $item->id,
                    'title' => $item->title ?? (optional($item->category)->name ?? optional($product)->name),
                    'subtitle' => $item->description ?? optional($product)->short_description,
                    'available_text' => $product && method_exists($product, 'isInStock')
                        ? ($product->isInStock() ? 'Available now' : 'Currently unavailable')
                        : null,
                    'miles_award' => $product ? (int) round($product->estimated_earned_miles ?? 0) : null,
                    'image_url' => $item->image_url ?: optional($product)->featured_image_url,
                    'category_id' => $item->category_id ?? optional($product)->category_id,
                    'vendor_id' => optional($product)->vendor_id,
                    'product_id' => optional($product)->id,
                    'cta' => $this->resolveCta($item),
                ];
            })
            ->values();

        return response()->json([
            'timestamp' => now()->toIso8601String(),
            'user' => [
                'id' => $user?->id,
                'name' => $user?->name,
                'greeting' => $this->greetingFor(),
            ],
            'search' => [
                'placeholder' => 'Search for beverages, nightlife...',
                'recent_terms' => [],
                'suggestions_url' => url('/api/store/search/suggestions'),
            ],
            'categories' => $categories,
            'featured' => $featured,
            'notifications' => [
                'unread_count' => Schema::hasTable('notifications') && method_exists($user, 'notifications')
                    ? $user->notifications()->whereNull('read_at')->count()
                    : 0,
            ],
        ]);
    }

    protected function greetingFor(): string
    {
        $hour = now()->hour;
        if ($hour < 12) {
            $timeGreeting = 'Good morning';
        } elseif ($hour < 18) {
            $timeGreeting = 'Good afternoon';
        } else {
            $timeGreeting = 'Good evening';
        }

        return $timeGreeting;
    }

    protected function resolveCta(CategoryFeaturedProduct $item): array
    {
        if ($item->category_id) {
            return [
                'text' => 'Explore',
                'target_type' => 'category',
                'target_id' => $item->category_id,
            ];
        }

        if ($item->product_id) {
            return [
                'text' => 'View',
                'target_type' => 'product',
                'target_id' => $item->product_id,
            ];
        }

        return [
            'text' => 'Open',
            'target_type' => 'external',
            'target_id' => $item->id,
        ];
    }
}
