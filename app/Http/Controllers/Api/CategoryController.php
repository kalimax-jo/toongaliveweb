<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Support\ResolvesCategoryIcons;

class CategoryController extends Controller
{
    use ResolvesCategoryIcons;

    /**
     * Get all categories.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Category::query()
            ->enabled()
            ->ordered()
            ->get(['id', 'name', 'slug', 'description', 'is_active', 'icon', 'icon_url', 'sort_order'])
            ->map(function (Category $category) {
                $iconUrl = $this->resolveCategoryIconUrl($category->icon, $category->slug, true, $category->icon_url);

                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                    'description' => $category->description,
                    'is_active' => (bool) $category->is_active,
                    'icon_url' => $iconUrl,
                    'featured_image_url' => $iconUrl,
                    'sort_order' => $category->sort_order,
                ];
            })
            ->values();
    }
}
