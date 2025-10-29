<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of the authenticated user's orders.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        // Fetch user's orders, most recent first, with simple pagination
        $orders = Order::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->withCount('orderItems')
            ->paginate(15);

        return view('user.orders.index', compact('orders'));
    }
}
