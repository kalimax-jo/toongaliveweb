<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Ticket;
use App\Models\TicketSeat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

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

        $product = $this->findPurchasableProduct((int) $validated['product_id']);
        if (!$product) {
            return back()->with('error', 'This product is not available for purchase.');
        }

        $qty = (int) ($validated['quantity'] ?? 1);
        $cart = $this->getCart($request);
        $existing = $cart['items'][$product->id] ?? null;
        $newQty = ($existing['quantity'] ?? 0) + $qty;

        $cart['items'][$product->id] = [
            'product_id' => $product->id,
            'type' => 'product',
            'vendor_id' => $product->vendor_id,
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

        $product = $this->findPurchasableProduct((int) $validated['product_id']);
        if (!$product) {
            return back()->with('error', 'This product is not available for purchase.');
        }

        $qty = (int) ($validated['quantity'] ?? 1);
        $cart = [
            'items' => [
                $product->id => [
                    'product_id' => $product->id,
                    'type' => 'product',
                    'vendor_id' => $product->vendor_id,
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

        return redirect()->route('checkout.index');
    }

    public function addTicket(Request $request)
    {
        $validated = $request->validate([
            'ticket_id' => 'required|exists:tickets,id',
            'seat_id' => 'required|exists:ticket_seats,id',
        ]);

        $ticket = Ticket::with(['reel.vendor', 'reel.vendorProfile'])->findOrFail($validated['ticket_id']);
        $seat = TicketSeat::where('ticket_id', $ticket->id)->findOrFail($validated['seat_id']);

        if ($seat->is_sold) {
            return $this->errorResponse($request, 'This seat has already been sold.');
        }

        if ($seat->is_reserved && $seat->reserved_until && $seat->reserved_until->isFuture()) {
            return $this->errorResponse($request, 'This seat is currently reserved by another order.');
        }

        $vendor = $ticket->reel->vendor ?? $ticket->reel->vendorProfile ?? null;
        $vendorId = $vendor?->id;
        if (!$vendorId) {
            return $this->errorResponse($request, 'Unable to determine vendor for this ticket.');
        }

        $price = (float) ($seat->seat_price ?? $ticket->price ?? 0);
        $cart = $this->getCart($request);
        $key = "ticket-{$seat->id}";

        $cart['items'][$key] = [
            'type' => 'ticket',
            'ticket_id' => $ticket->id,
            'seat_id' => $seat->id,
            'vendor_id' => $vendorId,
            'name' => "{$ticket->ticket_name} · Seat {$seat->seat_label}",
            'image' => $ticket->event_banner ? asset($ticket->event_banner) : ($ticket->ticket_image ? asset($ticket->ticket_image) : null),
            'price' => $price,
            'quantity' => 1,
            'subtotal' => $price,
            'metadata' => [
                'seat_label' => $seat->seat_label,
                'seat_class' => $seat->seat_class,
                'zone' => $seat->zone,
                'row' => $seat->row,
                'ticket_name' => $ticket->ticket_name,
                'venue' => $ticket->venue_name,
            ],
        ];

        $cart['total'] = $this->calculateTotal($cart);
        $request->session()->put('cart', $cart);

        $cartCount = $this->cartItemCount($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Ticket added to cart.',
                'cart_count' => $cartCount,
                'cart_total' => $cart['total'],
            ]);
        }

        return redirect()->route('checkout.index')->with('success', 'Ticket added to cart.');
    }

    public function remove(Request $request, $id)
    {
        $cart = $this->getCart($request);
        
        // Check if item exists in cart
        if (!isset($cart['items'][$id])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Item not found in cart.'], 404);
            }
            return back()->with('error', 'Item not found in cart.');
        }

        // Remove the item
        unset($cart['items'][$id]);
        
        // Recalculate total
        $cart['total'] = $this->calculateTotal($cart);
        
        // Update session
        $request->session()->put('cart', $cart);

        $cartCount = $this->cartItemCount($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Item removed from cart.',
                'cart_count' => $cartCount,
                'cart_total' => $cart['total'],
            ]);
        }

        return back()->with('success', 'Item removed from cart.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = $this->getCart($request);
        
        // Check if item exists in cart
        if (!isset($cart['items'][$id])) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Item not found in cart.'], 404);
            }
            return back()->with('error', 'Item not found in cart.');
        }

        $qty = (int) $validated['quantity'];
        $cart['items'][$id]['quantity'] = $qty;
        $cart['items'][$id]['subtotal'] = (float) $cart['items'][$id]['price'] * $qty;
        
        // Recalculate total
        $cart['total'] = $this->calculateTotal($cart);
        
        // Update session
        $request->session()->put('cart', $cart);

        $cartCount = $this->cartItemCount($cart);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Cart updated.',
                'cart_count' => $cartCount,
                'cart_total' => $cart['total'],
            ]);
        }

        return back()->with('success', 'Cart updated.');
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back()->with('success', 'Cart cleared.');
    }

    private function errorResponse(Request $request, string $message)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 422);
        }

        return back()->with('error', $message);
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
        if (!isset($cart['items']) || !is_array($cart['items'])) {
            $cart['items'] = [];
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
