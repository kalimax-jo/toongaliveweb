<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $this->getCart($request);
        return view('cart.index', ['cart' => $cart]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = $this->findPurchasableProduct((int)$validated['product_id']);
        if (!$product) {
            return back()->with('error', 'This product is not available for purchase.');
        }

        $qty = (int)($validated['quantity'] ?? 1);
        $cart = $this->getCart($request);
        $existing = $cart['items'][$product->id] ?? null;
        $newQty = ($existing['quantity'] ?? 0) + $qty;

        $cart['items'][$product->id] = [
            'product_id' => $product->id,
            'name' => $product->name,
            'price' => (float) $product->price,
            'image' => $product->featured_image_url,
            'quantity' => $newQty,
            'subtotal' => (float) $product->price * $newQty,
        ];
        $cart['total'] = $this->calculateTotal($cart);

        $request->session()->put('cart', $cart);

        $cartCount = $this->cartItemCount($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Added to cart.',
                'cart_count' => $cartCount,
                'cart_total' => $cart['total'],
            ]);
        }

        return back()->with('success', 'Added to cart.');
    }

    public function buyNow(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $product = $this->findPurchasableProduct((int)$validated['product_id']);
        if (!$product) {
            return back()->with('error', 'This product is not available for purchase.');
        }

        $qty = (int)($validated['quantity'] ?? 1);
        $cart = [
            'items' => [
                $product->id => [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => (float) $product->price,
                    'image' => $product->featured_image_url,
                    'quantity' => $qty,
                    'subtotal' => (float) $product->price * $qty,
                ]
            ],
        ];
        $cart['total'] = $this->calculateTotal($cart);
        $request->session()->put('cart', $cart);

        return redirect()->route('cart.index');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }

    private function findPurchasableProduct(int $id): ?Product
    {
        $q = Product::query();

        // Require approval status approved when present
        if (Schema::hasColumn('products', 'status')) {
            $q->where('status', 'approved');
        } elseif (Schema::hasColumn('products', 'approval_status')) {
            $q->where('approval_status', 'approved');
        }
        // Require storefront activation when present
        if (Schema::hasColumn('products', 'product_status')) {
            $q->where('product_status', 'active');
        }

        return $q->find($id);
    }

    private function getCart(Request $request): array
    {
        $cart = $request->session()->get('cart');
        if (!is_array($cart)) {
            $cart = ['items' => [], 'total' => 0.0];
        }
        // Recompute totals on read
        $cart['total'] = $this->calculateTotal($cart);
        return $cart;
    }

    private function calculateTotal(array $cart): float
    {
        $sum = 0.0;
        foreach ($cart['items'] as $it) {
            $sum += (float) ($it['price'] ?? 0) * (int) ($it['quantity'] ?? 0);
        }
        return round($sum, 2);
    }

    private function cartItemCount(array $cart): int
    {
        $count = 0;
        foreach ($cart['items'] as $item) {
            $count += (int) ($item['quantity'] ?? 0);
        }
        return $count;
    }
}
