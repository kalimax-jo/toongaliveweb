<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display the specified product.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\Response
     */
    public function show($slug)
    {
        $product = Product::with(['category', 'vendor', 'images'])
            ->where('slug', $slug)
            ->where('status', 'active')
            ->firstOrFail();
            
        return view('products.show', compact('product'));
    }
}