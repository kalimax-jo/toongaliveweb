<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Subcategory;
use App\Models\CategoryAttribute;

class VendorPortalController extends Controller
{
    protected function currentVendor(): Vendor
    {
        $vendorId = request()->attributes->get('vendor_id');
        return Vendor::findOrFail($vendorId);
    }

    public function me()
    {
        $vendor = $this->currentVendor()->load(['category','categories','contract']);
        return response()->json(['vendor' => $vendor]);
    }

    public function profile()
    {
        $vendor = $this->currentVendor();
        return response()->json([
            'vendor' => $vendor->only([
                'id','business_name','contact_name','email','phone','address','description','website','logo',
                'commission_rate','reward_type','bank_details'
            ])
        ]);
    }

    public function updateProfile(Request $request)
    {
        $vendor = $this->currentVendor();

        $validated = $request->validate([
            'business_name' => 'sometimes|required|string|max:255',
            'contact_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:1000',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'reward_type' => 'nullable|in:miles,cashback,none',
            'bank_details' => 'nullable', // JSON or array
            'logo' => 'nullable|image|max:4096',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('vendors/logos', 'public');
            $validated['logo'] = $path;
        }

        // Normalize bank_details
        if ($request->has('bank_details')) {
            $val = $request->input('bank_details');
            if (is_string($val)) {
                $decoded = json_decode($val, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $validated['bank_details'] = $decoded;
                }
            }
        }

        $vendor->fill($validated);
        $vendor->save();

        return response()->json(['message' => 'Profile updated', 'vendor' => $vendor->fresh()]);
    }

    public function overview()
    {
        $vendor = $this->currentVendor();
        $totalProducts = Product::where('vendor_id', $vendor->id)->count();
        $totalOrders = Order::where('vendor_id', $vendor->id)->count();
        $totalRevenue = Order::where('vendor_id', $vendor->id)->where('payment_status', 'paid')->sum('total_amount');
        // Commission could be derived from vendor.commission_rate * revenue/100
        $commissionRate = (float) ($vendor->commission_rate ?? 0);
        $totalCommission = round(($commissionRate / 100.0) * (float)$totalRevenue, 2);
        return [
            'total_products' => $totalProducts,
            'total_orders' => $totalOrders,
            'total_revenue' => (float)$totalRevenue,
            'total_commission' => $totalCommission,
        ];
    }

    public function products(Request $request)
    {
        $vendor = $this->currentVendor();
        // Build a safe select list based on available columns
        $select = ['id', 'name'];
        try {
            if (\Schema::hasColumn('products', 'price')) $select[] = 'price';
            if (\Schema::hasColumn('products', 'status')) $select[] = 'status';
            if (\Schema::hasColumn('products', 'product_status')) $select[] = 'product_status';
            if (\Schema::hasColumn('products', 'approval_status')) $select[] = 'approval_status';
            if (\Schema::hasColumn('products', 'featured_image')) $select[] = 'featured_image';
            if (\Schema::hasColumn('products', 'sku')) $select[] = 'sku';
            if (\Schema::hasColumn('products', 'quantity')) $select[] = 'quantity';
            if (\Schema::hasColumn('products', 'stock_quantity')) $select[] = 'stock_quantity';
            if (\Schema::hasColumn('products', 'created_at')) $select[] = 'created_at';
            if (\Schema::hasColumn('products', 'updated_at')) $select[] = 'updated_at';
        } catch (\Throwable $e) {
            // Fallback minimal selection if schema check fails in some environments
            $select = ['id','name','created_at'];
        }

        $query = Product::with(['images'])->where('vendor_id', $vendor->id);
        $query->orderByDesc('created_at');
        $products = $query->limit(50)->get($select);

        // Compute a reliable featured_image and normalize quantity
        $products->transform(function($p){
            if (empty($p->featured_image)) {
                $firstPath = data_get($p, 'images.0.path');
                if (!empty($firstPath)) { $p->featured_image = ltrim($firstPath, '/'); }
            }
            // Normalize quantity accessor if stock_quantity is present
            if (!isset($p->quantity) && isset($p->stock_quantity)) {
                $p->quantity = $p->stock_quantity;
            }
            // Do not include images array in response to keep payload small
            unset($p->images);
            return $p;
        });

        return ['products' => $products];
    }

    /**
     * Recent payments to this vendor (completed only)
     */
    public function payments()
    {
        $vendor = $this->currentVendor();
        $payments = Payment::where('vendor_id', $vendor->id)
            ->completed()
            ->orderByDesc('completed_at')
            ->limit(10)
            ->get(['id','payment_type','reference_number','amount','currency','status','payment_method','completed_at']);

        return response()->json([
            'payments' => $payments->map(function($p){
                return [
                    'id' => $p->id,
                    'type' => $p->payment_type,
                    'reference' => $p->reference_number,
                    'amount' => (float)$p->amount,
                    'currency' => $p->currency,
                    'status' => $p->status,
                    'method' => $p->payment_method,
                    'completed_at' => $p->completed_at,
                ];
            })
        ]);
    }

    /**
     * Top selling products for this vendor by total quantity and revenue
     */
    public function topProducts()
    {
        $vendor = $this->currentVendor();

        // Aggregate order items for paid orders belonging to this vendor
        $items = OrderItem::query()
            ->selectRaw('order_items.product_id, COALESCE(MAX(order_items.product_name), MAX(products.name)) as name, SUM(order_items.quantity) as qty_sold, SUM(order_items.total) as revenue')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.vendor_id', $vendor->id)
            ->where('orders.payment_status', 'paid')
            ->groupBy('order_items.product_id')
            ->orderByDesc('qty_sold')
            ->limit(5)
            ->get();

        return response()->json([
            'top_products' => $items->map(function($r){
                return [
                    'product_id' => (int) $r->product_id,
                    'name' => (string) $r->name,
                    'qty_sold' => (int) $r->qty_sold,
                    'revenue' => (float) $r->revenue,
                ];
            })
        ]);
    }

    /**
     * Recent orders for this vendor
     */
    public function recentOrders()
    {
        $vendor = $this->currentVendor();
        $limit = request()->get('limit', 10);
        
        $orders = Order::where('vendor_id', $vendor->id)
            ->with(['user'])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get(['id','order_number','total_amount','status','payment_status','created_at','user_id']);

        return response()->json([
            'orders' => $orders->map(function($o){
                return [
                    'id' => $o->id,
                    'order_number' => $o->order_number,
                    'total_amount' => (float)$o->total_amount,
                    'status' => $o->status,
                    'payment_status' => $o->payment_status,
                    'created_at' => $o->created_at,
                    'customer' => $o->user ? $o->user->name : null,
                ];
            })
        ]);
    }

    /**
     * All orders for this vendor (for Orders & Sales page)
     */
    public function allOrders()
    {
        $vendor = $this->currentVendor();
        
        $orders = Order::where('vendor_id', $vendor->id)
            ->with(['user'])
            ->orderByDesc('created_at')
            ->get(['id','order_number','total_amount','status','payment_status','created_at','user_id']);

        return response()->json([
            'orders' => $orders->map(function($o){
                return [
                    'id' => $o->id,
                    'order_number' => $o->order_number,
                    'total_amount' => (float)$o->total_amount,
                    'status' => $o->status,
                    'payment_status' => $o->payment_status,
                    'created_at' => $o->created_at,
                    'customer' => $o->user ? $o->user->name : null,
                ];
            })
        ]);
    }

    /**
     * Return subcategories limited to categories assigned to the current vendor.
     */
    public function subcategories(Request $request)
    {
        $vendor = $this->currentVendor()->load(['categories']);
        $allowedCategoryIds = collect($vendor->categories)->pluck('id')->all();
        if ($vendor->category_id) {
            $allowedCategoryIds[] = (int) $vendor->category_id;
        }
        $allowedCategoryIds = array_values(array_unique(array_map('intval', $allowedCategoryIds)));

        $query = Subcategory::with('category')->orderBy('id');

        if ($request->has('category_id') && $request->category_id !== '') {
            $catId = (int) $request->category_id;
            if (!in_array($catId, $allowedCategoryIds, true)) {
                return response()->json(['subcategories' => []]);
            }
            $query->where('category_id', $catId);
        } else {
            if (count($allowedCategoryIds)) {
                $query->whereIn('category_id', $allowedCategoryIds);
            } else {
                // No allowed categories
                return response()->json(['subcategories' => []]);
            }
        }

        $subcats = $query->get()->map(function ($s) {
            return [
                'id' => $s->id,
                'category_id' => $s->category_id,
                'category_name' => $s->category?->name ?? null,
                'name' => $s->name,
                'slug' => $s->slug,
                'description' => $s->description,
                'created_at' => $s->created_at,
                'updated_at' => $s->updated_at,
            ];
        });

        return response()->json(['subcategories' => $subcats]);
    }

    /**
     * Return attributes for a given subcategory or category, limited to vendor's allowed categories.
     */
    public function attributes(Request $request)
    {
        $vendor = $this->currentVendor()->load(['categories']);
        $allowedCategoryIds = collect($vendor->categories)->pluck('id')->all();
        if ($vendor->category_id) { $allowedCategoryIds[] = (int) $vendor->category_id; }
        $allowedCategoryIds = array_values(array_unique(array_map('intval', $allowedCategoryIds)));

        $query = CategoryAttribute::with(['subcategory', 'category'])->orderBy('id');

        if ($request->has('subcategory_id') && $request->subcategory_id !== '') {
            $subcatId = (int) $request->subcategory_id;
            $subcat = Subcategory::find($subcatId);
            if (!$subcat || !in_array((int)$subcat->category_id, $allowedCategoryIds, true)) {
                return response()->json(['attributes' => []]);
            }
            $query->where(function($q) use ($subcat) {
                $q->where('subcategory_id', $subcat->id)
                  ->orWhere(function($q2) use ($subcat) {
                      $q2->whereNull('subcategory_id')
                         ->where('category_id', $subcat->category_id);
                  });
            });
        } elseif ($request->has('category_id') && $request->category_id !== '') {
            $catId = (int) $request->category_id;
            if (!in_array($catId, $allowedCategoryIds, true)) {
                return response()->json(['attributes' => []]);
            }
            $query->where('category_id', $catId);
        } else {
            // No context; restrict to allowed categories overall
            if (count($allowedCategoryIds)) {
                $query->whereIn('category_id', $allowedCategoryIds);
            } else {
                return response()->json(['attributes' => []]);
            }
        }

        $attrs = $query->get()->map(function ($a) {
            $opts = $a->options;
            if (is_string($opts) && $opts !== '') {
                $decoded = json_decode($opts, true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $opts = $decoded;
                } else {
                    $opts = [];
                }
            }
            $normalized = [];
            if (is_array($opts)) {
                foreach ($opts as $o) {
                    if (is_string($o)) {
                        $normalized[] = ['label' => $o, 'value' => $o];
                    } elseif (is_array($o)) {
                        $normalized[] = [
                            'label' => $o['label'] ?? ($o['value'] ?? ''),
                            'value' => $o['id'] ?? ($o['value'] ?? ($o['label'] ?? ''))
                        ];
                    } elseif (is_object($o)) {
                        $normalized[] = [
                            'label' => $o->label ?? ($o->value ?? ''),
                            'value' => ($o->id ?? ($o->value ?? ($o->label ?? '')))
                        ];
                    }
                }
            }

            return [
                'id' => $a->id,
                'name' => $a->name,
                'slug' => $a->slug,
                'type' => $a->input_type,
                'unit' => null,
                'is_filterable' => (bool) $a->is_filterable,
                'is_required' => (bool) $a->is_required,
                'metadata' => null,
                'subcategory_id' => $a->subcategory_id,
                'category_id' => $a->category_id,
                'options' => $normalized,
                'created_at' => $a->created_at,
                'updated_at' => $a->updated_at,
            ];
        });

        return response()->json(['attributes' => $attrs]);
    }
}
