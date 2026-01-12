<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reel;
use App\Models\ReelProduct;
use Illuminate\Http\Request;

class ReelProductController extends Controller
{
    public function index(Request $request)
    {
        $query = ReelProduct::with(['reel', 'reel.vendorProfile', 'vendor', 'product', 'ticket'])->orderByDesc('created_at');

        if ($request->filled('reel_id')) {
            $query->where('reel_id', $request->input('reel_id'));
        }

        if ($request->boolean('paginated', true)) {
            $perPage = (int) $request->input('per_page', 15);
            return response()->json($query->paginate($perPage));
        }

        return response()->json(['data' => $query->get()]);
    }

    public function show(ReelProduct $reelProduct)
    {
        $reelProduct->load(['reel', 'reel.vendorProfile', 'vendor', 'product', 'ticket']);
        return response()->json(['data' => $reelProduct]);
    }

    public function byReel($reelId)
    {
        $reel = Reel::findOrFail($reelId);
        $product = $reel->offer()->with(['reel', 'reel.vendorProfile', 'vendor', 'product', 'ticket'])->first();

        return response()->json(['data' => $product]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $product = ReelProduct::create($data);
        $product->load(['reel', 'reel.vendorProfile', 'vendor', 'product']);

        return response()->json(['data' => $product], 201);
    }

    public function update(Request $request, ReelProduct $reelProduct)
    {
        $data = $this->validateData($request, $reelProduct->id);
        $reelProduct->fill($data);
        $reelProduct->save();
        $reelProduct->load(['reel', 'reel.vendorProfile', 'vendor', 'product']);

        return response()->json(['data' => $reelProduct]);
    }

    public function destroy(ReelProduct $reelProduct)
    {
        $reelProduct->delete();
        return response()->json(['deleted' => true]);
    }

    protected function validateData(Request $request, ?int $currentId = null): array
    {
        $payload = $request->validate([
            'reel_id' => 'required|exists:reels,id',
            'vendor_id' => 'nullable|exists:users,id',
            'product_id' => 'nullable|exists:products,id',
            'ticket_id' => 'nullable|exists:tickets,id',
            'product_type' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cta_label' => 'nullable|string|max:40',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'inventory' => 'nullable|integer|min:0',
            'max_per_user' => 'nullable|integer|min:1',
            'sale_starts_at' => 'nullable|date',
            'sale_ends_at' => 'nullable|date|after_or_equal:sale_starts_at',
            'status' => 'nullable|string|in:draft,published,archived',
            'is_active' => 'nullable|boolean',
            'metadata' => 'nullable|array',
        ]);

        $payload['cta_label'] = $payload['cta_label'] ?? 'Buy Now';
        $payload['status'] = $payload['status'] ?? 'draft';
        $payload['is_active'] = $payload['is_active'] ?? true;

        // Enforce linkage depending on type
        $type = $payload['product_type'] ?? 'product';
        if ($type === 'product') {
            $payload['ticket_id'] = null;
        } elseif ($type === 'ticket') {
            $payload['product_id'] = null;
        }

        if ($type === 'ticket' && empty($payload['ticket_id'])) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'ticket_id' => ['Ticket is required for ticket-type offers.'],
            ]);
        }

        if (isset($payload['metadata']) && is_array($payload['metadata'])) {
            $payload['metadata'] = array_filter($payload['metadata'], fn ($value) => $value !== null && $value !== '');
        }

        return $payload;
    }
}
