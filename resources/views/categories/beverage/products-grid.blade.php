@foreach($products as $product)
@php
    $price = (int) ($product->price ?? $product->amount ?? 0);
    $hasDiscount = (int)$activeDiscount > 0;
    $discounted = $hasDiscount ? max(0, $price - ($price * $activeDiscount) / 100) : $price;
    $status = strtolower((string)($product->status ?? ''));
    $isOut = $status === 'out of stock' || $status === 'out' || $status === 'soldout' || (isset($product->stock_quantity) && (int)$product->stock_quantity === 0);
    $brand = $product->brand ?? $product->vendor_name ?? null;
    $resolveImage = function ($path) {
        if (!$path) return '';
        if (preg_match('/^https?:\/\//i', $path)) return $path;
        $normalized = ltrim($path, '/');
        if (\Illuminate\Support\Str::startsWith($normalized, 'public/')) {
            $normalized = \Illuminate\Support\Str::after($normalized, 'public/');
        }
        if (\Illuminate\Support\Str::startsWith($normalized, 'storage/')) {
            return '/' . $normalized;
        }
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($normalized)) {
            return \Illuminate\Support\Facades\Storage::url($normalized);
        }
        return '/' . $normalized;
    };
    $productImage = $resolveImage($product->featured_image ?? optional($product->images->first())->path ?? optional($product->images->first())->url ?? null);
@endphp
<div class="group">
    <article class="card-lux relative flex flex-col overflow-hidden rounded-2xl border shadow-sm hover:shadow-lg transition-all duration-300 cursor-pointer select-none outline-none focus-visible:ring-2 focus-visible:ring-offset-0 {{ $isOut ? 'opacity-60' : '' }}"
             onclick="openProductModal({
                 id: {{ $product->id }},
                 name: {{ json_encode($product->name) }},
                 brand: {{ json_encode($brand ?? '') }},
                 price: {{ $discounted }},
                 originalPrice: {{ $price }},
                 hasDiscount: {{ $hasDiscount ? 'true' : 'false' }},
                 discount: {{ $activeDiscount }},
                 image: {{ json_encode($productImage) }},
                 description: {{ json_encode($product->description ?? 'No description available.') }},
                 isOut: {{ $isOut ? 'true' : 'false' }},
                 milesReward: {{ $product->miles_reward ?? 0 }}
             })"
             style="
                background-color:#000000;
                border-color: rgba(240,183,57,0.18);
                box-shadow: 0 4px 32px -6px rgba(0,0,0,0.55), 0 0 0 1px rgba(240,183,57,0.05);
                backdrop-filter: blur(10px) saturate(140%);
                -webkit-backdrop-filter: blur(10px) saturate(140%);
             "
             aria-label="Product: {{ $product->name }}{{ $isOut ? ' (Out of Stock)' : '' }}">
        @if($hasDiscount)
            <div class="absolute top-2 right-2 z-10">
                <span class="inline-flex rounded-full px-2 py-0.5 text-[10px] font-medium" style="background:#f0b739; color:#0a0a0a; box-shadow: 0 2px 4px rgba(0,0,0,0.4)">-{{ $activeDiscount }}%</span>
            </div>
        @endif

        <div class="relative w-full h-36" style="background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 50%, #0a0a0a 100%);">
            <img src="{{ $productImage }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-contain object-center p-2 transition-transform duration-500 group-hover:scale-105"
                 onerror="this.src='data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22200%22 height=%22300%22><rect fill=%22%23000000%22 width=%22200%22 height=%22300%22/><text x=%2250%25%22 y=%2250%25%22 text-anchor=%22middle%22 fill=%22%239CA3AF%22 font-size=%2214%22>No Image</text></svg>'">
            @if($isOut)
                <div class="absolute inset-0 flex items-center justify-center bg-black/50 text-sm font-medium text-gray-200 backdrop-blur-sm">Out of Stock</div>
            @endif
            <div class="pointer-events-none absolute inset-0" style="background: linear-gradient(to top, rgba(0,0,0,0.4), rgba(0,0,0,0) 50%)"></div>
        </div>

        <div class="p-2 flex flex-col gap-2">
            <div class="flex items-center gap-2">
                <h3 class="truncate font-semibold text-[12px]" style="color:#f5f5f5" title="{{ $product->name }}">{{ $product->name }}</h3>
                @if($brand)
                    <span class="h-1 w-1 rounded-full" style="background-color: rgba(240,183,57,0.55)"></span>
                    <span class="truncate max-w-[70px] text-[11px]" style="color:#b5b5b5">{{ $brand }}</span>
                @endif
            </div>

            <div class="flex items-end gap-2">
                @if($hasDiscount)
                    <span class="line-through text-xs" style="color:#3d3d3d">Rwf {{ number_format($price,0) }}</span>
                @endif
                <span class="font-bold text-[13px]" style="color:#f0b739;">
                    Rwf {{ number_format($discounted, 0) }}
                </span>
            </div>

            @if(!empty($product->can_have_miles) && ($product->miles_reward ?? 0) > 0)
                <div class="text-[11px]" style="color:#b5b5b5">Est. Reward: {{ number_format($product->miles_reward) }} miles</div>
            @endif

            <div class="mt-1 flex gap-2">
                <form method="POST" action="{{ route('cart.add') }}" class="flex-1" onclick="event.stopPropagation();">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                    <input type="hidden" name="quantity" value="1" />
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md border font-medium px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-outline-primary"
                        @if($isOut) disabled @endif>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
                        Cart
                    </button>
                </form>
                <form method="POST" action="{{ route('cart.buy') }}" class="flex-1" onclick="event.stopPropagation();">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}" />
                    <input type="hidden" name="quantity" value="1" />
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-md font-semibold px-2 py-1 text-[11px] disabled:cursor-not-allowed disabled:opacity-40 btn-primary"
                        @if($isOut) disabled @endif>
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 6h15l-1.5 9H7.5L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                        Buy
                    </button>
                </form>
            </div>
        </div>
    </article>
</div>
@endforeach
