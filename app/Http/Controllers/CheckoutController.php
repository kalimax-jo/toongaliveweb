<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    // Entry point triggered from cart page. Redirects based on auth state.
    public function start(Request $request)
    {
        if (auth()->check()) {
            return redirect()->route('checkout.index');
        }

        // Remember intended URL so Laravel sends the user back here after login
        $request->session()->put('url.intended', route('checkout.index'));
        return redirect()->route('login');
    }

    // Protected checkout page
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', ['items' => [], 'total' => 0]);
        $user = $request->user();

        return view('checkout.index', [
            'cart' => $cart,
            'user' => $user,
        ]);
    }
}

