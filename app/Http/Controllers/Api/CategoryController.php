<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Get all categories.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return Category::orderBy('name')->get();
    }
}