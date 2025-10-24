<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductCategoriesController extends Controller
{
    /**
     * Get all categories for product management.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        \Log::info('ProductCategoriesController: Loading categories');
        $categories = Category::orderBy('name')->get();
        \Log::info('ProductCategoriesController: Found ' . $categories->count() . ' categories');
        return response()->json($categories);
    }
}