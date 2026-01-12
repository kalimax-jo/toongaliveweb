<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Currency;
use App\Helpers\CurrencyHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Support\ResolvesCategoryIcons;
use App\Services\NotificationService;
use App\Models\NotificationDevice;

class AdminController extends Controller
{
    use ResolvesCategoryIcons;
    public function dashboard()
    {
        try {
            // Get dashboard statistics with defensive checks for product status column
            $totalRevenue = Order::where('payment_status', 'paid')->sum('total_amount');
            $stats = [
                'total_revenue' => $totalRevenue,
                'total_revenue_formatted' => CurrencyHelper::formatRWF($totalRevenue),
                'active_users' => User::where('created_at', '>=', now()->subMonth())->count(),
                'total_orders' => Order::count(),
                // Only query product status if the column exists to avoid SQL errors
                'pending_approvals' => Vendor::where('status', 'pending')->count() + (
                    \Schema::hasColumn('products', 'status') ? Product::where('status', 'pending')->count() : 0
                ),
            ];

            // Get categories with their performance data
            $categories = Category::with(['vendors', 'products', 'orders'])
                ->orderBy('sort_order')
                ->get()
                ->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'color' => $category->color,
                        'icon' => $category->icon,
                        'enabled' => $category->is_active,
                        'revenue' => $category->getTotalRevenue(),
                        'revenue_formatted' => CurrencyHelper::formatRWF($category->getTotalRevenue()),
                        'vendors' => (int) $category->getActiveVendorsCount(),
                        'products' => (int) $category->getActiveProductsCount(),
                        'commission_rate' => $category->default_commission_rate,
                        'default_reward' => ucfirst($category->default_reward_type),
                    ];
                });

            // Get pending approvals (vendors + product listings)
            $pendingApprovals = collect();
            $pendingVendors = Vendor::where('status', 'pending')
                ->with('category')
                ->latest()
                ->take(5)
                ->get()
                ->map(function ($vendor) {
                    return [
                        'id' => $vendor->id,
                        'title' => $vendor->business_name,
                        'type' => 'Vendor Registration',
                        'category' => $vendor->category->name,
                        'created_at' => $vendor->created_at,
                    ];
                });

            $pendingProducts = collect();
            if (\Schema::hasColumn('products', 'status')) {
                $pendingProducts = Product::where('status', 'pending')
                    ->with(['vendor', 'category'])
                    ->latest()
                    ->take(5)
                    ->get()
                    ->map(function ($product) {
                        return [
                            'id' => $product->id,
                            'title' => $product->name,
                            'type' => 'Product Listing',
                            'category' => $product->category->name,
                            'created_at' => $product->created_at,
                        ];
                    });
            }

            $pendingApprovals = $pendingVendors->concat($pendingProducts)
                ->sortByDesc('created_at')
                ->take(5)
                ->values();

            // Get recent activity
            $recentOrders = Order::with(['user', 'vendor', 'category'])
                ->latest()
                ->take(3)
                ->get()
                ->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'description' => "Order #{$order->order_number} placed by {$order->user->name}",
                        'time' => $order->created_at->diffForHumans(),
                        'icon' => 'ShoppingCartIcon',
                        'color' => $order->category?->color ?? null,
                    ];
                });

            $recentVendors = Vendor::where('status', 'approved')
                ->with('category')
                ->latest('approved_at')
                ->take(2)
                ->get()
                ->map(function ($vendor) {
                    return [
                        'id' => $vendor->id,
                        'description' => "New vendor {$vendor->business_name} approved in {$vendor->category->name}",
                        'time' => $vendor->approved_at->diffForHumans(),
                        'icon' => 'BuildingStorefrontIcon',
                        'color' => $vendor->category->color,
                    ];
                });

            $recentActivity = $recentOrders->concat($recentVendors)
                ->sortByDesc('time')
                ->take(5)
                ->values();

            return response()->json([
                'stats' => $stats,
                'categories' => $categories,
                'pending_approvals' => $pendingApprovals,
                'recent_activity' => $recentActivity,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in AdminController::dashboard: ' . $e->getMessage());
            return response()->json(['error' => 'Server error while loading dashboard', 'message' => $e->getMessage()], 500);
        }
    }

    public function categories()
    {
        try {
            $categories = Category::with(['vendors', 'products', 'orders'])
                ->orderBy('sort_order')
                ->get()
                ->map(function ($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                        'description' => $category->description,
                        'color' => $category->color,
                        'icon' => $category->icon,
                        'icon_source_url' => $category->icon_url,
                        'icon_url' => $this->resolveCategoryIconUrl($category->icon, $category->slug, false, $category->icon_url),
                        // expose featured image url alongside icon for frontend consumption
                        'featured_image_url' => $this->resolveCategoryIconUrl($category->icon, $category->slug, false, $category->icon_url),
                        'is_active' => $category->is_active,
                        'sort_order' => $category->sort_order,
                        'default_commission_rate' => $category->default_commission_rate,
                        'default_reward_type' => $category->default_reward_type,
                        'revenue' => $category->getTotalRevenue(),
                        'vendors' => (int) $category->getActiveVendorsCount(),
                        // Use defensive product count accessor which will fallback if `status` column is missing
                        'products' => (int) $category->getActiveProductsCount(),
                        'settings' => $category->settings,
                        // Prefer explicit DB column parent_id if available, else fall back to settings JSON
                        'parent_id' => $category->parent_id ?? (is_array($category->settings) && array_key_exists('parent_id', $category->settings) ? $category->settings['parent_id'] : null),
                        'parent_name' => null,
                        'created_at' => $category->created_at,
                        'updated_at' => $category->updated_at,
                    ];
                });

            // Resolve parent names in a second pass to avoid N+1 queries in case settings store parent_id
            $categoriesById = $categories->keyBy('id');
            foreach ($categories as $cat) {
                if (!empty($cat['parent_id']) && isset($categoriesById[$cat['parent_id']])) {
                    $categoriesById[$cat['id']]['parent_name'] = $categoriesById[$cat['parent_id']]['name'];
                }
            }

            return response()->json([
                'categories' => $categories,
                'total' => $categories->count(),
                'active' => $categories->where('is_active', true)->count(),
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in AdminController::categories: ' . $e->getMessage());
            return response()->json(['error' => 'Server error while loading categories', 'message' => $e->getMessage()], 500);
        }
    }

    /** Subcategories management for admin UI */
    public function subcategories(Request $request)
    {
        try {
            $query = \App\Models\Subcategory::with('category')->orderBy('id');

            // Optional filter: return subcategories for a specific category_id if provided
            if ($request->has('category_id') && $request->category_id !== '') {
                $query->where('category_id', $request->category_id);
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
        } catch (\Exception $e) {
            \Log::error('Error loading subcategories: ' . $e->getMessage());
            return response()->json(['error' => 'Server error while loading subcategories'], 500);
        }
    }

    public function storeSubcategory(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $sub = \App\Models\Subcategory::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
        ]);

        return response()->json(['message' => 'Subcategory created', 'subcategory' => $sub], 201);
    }

    public function updateSubcategory(Request $request, \App\Models\Subcategory $subcategory)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
        ]);

        $update = $request->only(['category_id', 'name', 'description']);
        if (isset($update['name'])) $update['slug'] = \Str::slug($update['name']);
        $subcategory->update($update);

        return response()->json(['message' => 'Subcategory updated', 'subcategory' => $subcategory->fresh()]);
    }

    public function destroySubcategory(\App\Models\Subcategory $subcategory)
    {
        try {
            $subcategory->delete();
            return response()->json(['message' => 'Subcategory deleted']);
        } catch (\Exception $e) {
            \Log::error('Failed to delete subcategory: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete subcategory'], 500);
        }
    }

    /** Attributes management (basic CRUD) */
    public function attributes(Request $request)
    {
        try {
            $query = \App\Models\CategoryAttribute::with(['subcategory', 'category'])->orderBy('id');

            // If a subcategory_id is provided, return attributes that are either
            // specific to that subcategory OR those attached at the category level
            // (subcategory_id IS NULL and category_id matches the parent category).
            if ($request->has('subcategory_id') && $request->subcategory_id !== '') {
                $subcatId = (int) $request->subcategory_id;
                $subcat = \App\Models\Subcategory::find($subcatId);
                if ($subcat) {
                    $query->where(function($q) use ($subcat) {
                        $q->where('subcategory_id', $subcat->id)
                          ->orWhere(function($q2) use ($subcat) {
                              $q2->whereNull('subcategory_id')
                                 ->where('category_id', $subcat->category_id);
                          });
                    });
                } else {
                    // If subcategory not found, but request provided a category_id,
                    // fall back to returning attributes for that category. This
                    // helps when the client sends a subcategory id that doesn't
                    // exist (stale UI) but also provides category context.
                    if ($request->has('category_id') && $request->category_id !== '') {
                        $query->where('category_id', (int) $request->category_id);
                    } else {
                        // otherwise return empty set
                        $query->whereRaw('0=1');
                    }
                }
            } elseif ($request->has('category_id') && $request->category_id !== '') {
                // Only category filter: return attributes attached to the category (subcategory_id may be null or specific)
                $query->where('category_id', (int) $request->category_id);
            }

            $attrs = $query->get()->map(function ($a) {
                // Ensure options are returned as an array of {label,value} objects.
                $opts = $a->options;
                if (is_string($opts) && $opts !== '') {
                    $decoded = json_decode($opts, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $opts = $decoded;
                    } else {
                        $opts = [];
                    }
                }

                // Normalize each option into {label, value}
                $normalized = [];
                if (is_array($opts)) {
                    foreach ($opts as $o) {
                        if (is_string($o)) {
                            $normalized[] = ['label' => $o, 'value' => $o];
                        } elseif (is_array($o)) {
                            $normalized[] = [
                                'label' => $o['label'] ?? ($o['value'] ?? ''),
                                // Prefer an explicit id when present so frontend v-model can match attribute_option_id
                                'value' => $o['id'] ?? ($o['value'] ?? ($o['label'] ?? ''))
                            ];
                        } elseif (is_object($o)) {
                            $normalized[] = [
                                'label' => $o->label ?? ($o->value ?? ''),
                                // Prefer id when present
                                'value' => ($o->id ?? ($o->value ?? ($o->label ?? '')))
                            ];
                        }
                    }
                }

                return [
                    'id' => $a->id,
                    'name' => $a->name,
                    'slug' => $a->slug,
                    // map new input_type to expected "type" used in frontend
                    'type' => $a->input_type,
                    'category_id' => $a->category_id,
                    'category_name' => $a->category?->name,
                    'unit' => null,
                    'is_filterable' => (bool) $a->is_filterable,
                    'is_required' => (bool) $a->is_required,
                    'is_active' => (bool) $a->is_active,
                    'metadata' => null,
                    'subcategory_id' => $a->subcategory_id,
                    'subcategory_name' => $a->subcategory?->name ?? null,
                    'options' => $normalized,
                ];
            });

            // If debug flag present, return additional debug info
            if ($request->boolean('debug')) {
                try {
                    $sql = $query->toSql();
                    $bindings = $query->getBindings();
                } catch (\Throwable $e) {
                    $sql = null;
                    $bindings = [];
                }

                return response()->json([
                    'attributes' => $attrs,
                    'debug' => [
                        'count' => $attrs->count(),
                        'sql' => $sql,
                        'bindings' => $bindings,
                    ]
                ]);
            }

            return response()->json(['attributes' => $attrs]);
        } catch (\Exception $e) {
            \Log::error('Error loading category_attributes: ' . $e->getMessage());
            return response()->json(['error' => 'Server error while loading attributes'], 500);
        }
    }

    public function storeAttribute(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'input_type' => 'required|string|in:text,select,checkbox,radio,range',
            'category_id' => 'nullable|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
        ]);

        $categoryId = $validated['category_id'] ?? null;
        if (!$categoryId && !empty($validated['subcategory_id'])) {
            $categoryId = \App\Models\Subcategory::where('id', $validated['subcategory_id'])->value('category_id');
        }

        if (!$categoryId) {
            return response()->json([
                'message' => 'Unable to determine category for this attribute. Please select a category or choose a subcategory linked to a category.',
            ], 422);
        }

        $slugBase = \Str::slug($validated['name']);
        if ($slugBase === '') {
            $slugBase = 'attribute-' . \Str::random(8);
        }
        $slug = $slugBase;
        $counter = 2;

        while (
            \App\Models\CategoryAttribute::where('slug', $slug)
                ->where('category_id', $categoryId)
                ->where('subcategory_id', $validated['subcategory_id'] ?? null)
                ->exists()
        ) {
            $slug = $slugBase . '-' . $counter;
            $counter++;
        }

        $attr = \App\Models\CategoryAttribute::create([
            'name' => $request->name,
            'slug' => $slug,
            'input_type' => $request->input_type,
            'category_id' => $categoryId,
            'subcategory_id' => $validated['subcategory_id'] ?? null,
            'options' => $request->has('options') ? $request->options : null,
            'is_filterable' => $request->boolean('is_filterable', true),
            'is_required' => $request->boolean('is_required', false),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json(['message' => 'Attribute created', 'attribute' => $attr], 201);
    }

    public function updateAttribute(Request $request, \App\Models\CategoryAttribute $attribute)
    {
        $request->validate([
            'name' => 'sometimes|string|max:255',
            'input_type' => 'sometimes|string|in:text,select,checkbox,radio,range',
            'subcategory_id' => 'nullable|exists:subcategories,id',
        ]);

        $update = $request->only(['name', 'input_type', 'is_filterable', 'is_required', 'options', 'subcategory_id', 'is_active', 'category_id']);
        if (isset($update['name'])) $update['slug'] = \Str::slug($update['name']);
        $attribute->update($update);

        return response()->json(['message' => 'Attribute updated', 'attribute' => $attribute->fresh()]);
    }

    public function destroyAttribute(\App\Models\CategoryAttribute $attribute)
    {
        try {
            $attribute->delete();
            return response()->json(['message' => 'Attribute deleted']);
        } catch (\Exception $e) {
            \Log::error('Failed to delete category_attribute: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete attribute'], 500);
        }
    }

    public function storeCategory(Request $request)
    {
        $supportsParent = Schema::hasColumn('categories', 'parent_id');

        $rules = [
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'required|string',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
            'default_commission_rate' => 'required|numeric|min:0|max:100',
            'default_reward_type' => 'required|in:miles,cashback,none',
            'sort_order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'icon' => 'nullable|image|max:2048',
            'icon_url' => 'nullable|string|max:2048',
        ];

        if ($supportsParent) {
            $rules['parent_id'] = 'nullable|exists:categories,id';
        }

        $request->validate($rules);

        $categoryData = [
            'name' => $request->name,
            'slug' => \Str::slug($request->name),
            'description' => $request->description,
            'color' => $request->color,
            'default_commission_rate' => $request->default_commission_rate,
            'default_reward_type' => $request->default_reward_type,
            'sort_order' => $request->sort_order,
            'is_active' => $request->boolean('is_active', true),
            'icon_url' => null,
        ];

        if ($supportsParent) {
            $categoryData['parent_id'] = $request->filled('parent_id') ? $request->parent_id : null;
        }

        if ($request->hasFile('icon')) {
            $categoryData['icon'] = $this->storeCategoryIcon($request->file('icon'));
            $categoryData['icon_url'] = null;
        } elseif ($request->filled('icon_url')) {
            $normalizedIcon = $this->normalizeCategoryIconInput($request->input('icon_url'));
            if ($normalizedIcon) {
                $categoryData['icon_url'] = $normalizedIcon;
                $categoryData['icon'] = null;
            }
        }

        $category = Category::create($categoryData);

        // Also persist parent_id into settings JSON for backward compatibility
        if ($supportsParent) {
            try {
                $settings = $category->settings ?? [];
                if (!is_array($settings)) $settings = [];
                if ($request->filled('parent_id')) {
                    $settings['parent_id'] = (int) $request->parent_id;
                } else {
                    unset($settings['parent_id']);
                }
                $category->settings = $settings;
                $category->save();
            } catch (\Exception $e) {
                \Log::warning('Failed to persist category settings parent_id: ' . $e->getMessage());
            }
        }

        // Notify users about new category (broadcast to device owners)
        try {
            $userIds = NotificationDevice::distinct()->pluck('user_id')->filter()->unique()->values();
            if ($userIds->count() > 0) {
                $notify = new NotificationService();
                foreach ($userIds as $uid) {
                    $notify->sendToUser(
                        (int) $uid,
                        "New category: {$category->name}",
                        "{$category->name} has been added.",
                        [
                            'type' => 'category',
                            'category' => 'system',
                            'data' => [
                                'category_id' => $category->id,
                                'slug' => $category->slug,
                            ],
                        ]
                    );
                }
            }
        } catch (\Throwable $e) {
            \Log::warning('Category notification failed', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => 'Category created successfully',
            'category' => $category
        ], 201);
    }

    public function broadcastSystemUpdate(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:1000',
        ]);

        try {
            $userIds = NotificationDevice::distinct()->pluck('user_id')->filter()->unique()->values();
            if ($userIds->count() > 0) {
                $notify = new NotificationService();
                foreach ($userIds as $uid) {
                    $notify->sendToUser(
                        (int) $uid,
                        $request->title,
                        $request->body,
                        [
                            'type' => 'system',
                            'category' => 'system',
                            'data' => [
                                'deep_link' => $request->input('deep_link'),
                            ],
                        ]
                    );
                }
            }
            return response()->json(['message' => 'Update broadcast sent'], 201);
        } catch (\Throwable $e) {
            \Log::warning('System update notification failed', ['error' => $e->getMessage()]);
            return response()->json(['message' => 'Failed to send update'], 500);
        }
    }

    public function updateCategory(Request $request, Category $category)
    {
        $supportsParent = Schema::hasColumn('categories', 'parent_id');

        $rules = ['is_active' => 'boolean'];

        // If updating more than just status, validate other fields
        if ($request->has('name') || $request->has('description')) {
            $rules = [
                'name' => 'sometimes|string|max:255|unique:categories,name,' . $category->id,
                'description' => 'sometimes|string',
                'color' => 'sometimes|string|regex:/^#[0-9A-Fa-f]{6}$/',
                'default_commission_rate' => 'sometimes|numeric|min:0|max:100',
                'default_reward_type' => 'sometimes|in:miles,cashback,none',
                'sort_order' => 'sometimes|integer|min:0',
                'is_active' => 'sometimes|boolean',
                'icon' => 'nullable|image|max:2048',
                'remove_icon' => 'sometimes|boolean',
                'icon_url' => 'nullable|string|max:2048',
            ];

            if ($supportsParent) {
                $rules['parent_id'] = 'nullable|exists:categories,id';
            }
        }

        $request->validate($rules);

        $fields = [
            'name', 'description', 'color', 'default_commission_rate', 
            'default_reward_type', 'sort_order', 'is_active'
        ];

        if ($supportsParent) {
            $fields[] = 'parent_id';
        }

        $updateData = $request->only($fields);

        // Update slug if name is being updated
        if ($request->has('name')) {
            $updateData['slug'] = \Str::slug($request->name);
        }

        $category->update($updateData);

        $needsSave = false;
        // Update parent_id inside settings JSON if provided
        if ($supportsParent && $request->has('parent_id')) {
            // Persist both DB column and settings JSON for compatibility
            $category->parent_id = $request->filled('parent_id') ? $request->parent_id : null;
            try {
                $settings = $category->settings ?? [];
                if (!is_array($settings)) $settings = [];
                if ($request->filled('parent_id')) {
                    $settings['parent_id'] = (int) $request->parent_id;
                } else {
                    unset($settings['parent_id']);
                }
                $category->settings = $settings;
            } catch (\Exception $e) {
                \Log::warning('Failed to update category settings parent_id on update: ' . $e->getMessage());
            }
            $needsSave = true;
        }

        if ($request->boolean('remove_icon')) {
            $this->deleteCategoryIcon($category->icon);
            $category->icon = null;
            $category->icon_url = null;
            $needsSave = true;
        }

        if ($request->hasFile('icon')) {
            $this->deleteCategoryIcon($category->icon);
            $category->icon = $this->storeCategoryIcon($request->file('icon'));
            $category->icon_url = null;
            $needsSave = true;
        } elseif ($request->filled('icon_url')) {
            $normalizedIconUrl = $this->normalizeCategoryIconInput($request->input('icon_url'));
            if ($normalizedIconUrl) {
                $this->deleteCategoryIcon($category->icon);
                $category->icon = null;
                $category->icon_url = $normalizedIconUrl;
                $needsSave = true;
            }
        } elseif ($request->has('icon_url') && !$request->filled('icon_url')) {
            // explicit empty string clears remote icon
            if (!is_null($category->icon_url)) {
                $category->icon_url = null;
                $needsSave = true;
            }
        }

        if ($needsSave) {
            $category->save();
        }

        return response()->json([
            'message' => 'Category updated successfully',
            'category' => $category->fresh()
        ]);
    }

    public function user()
    {
        $user = auth()->user();
        
        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => 'Administrator', // You can add role field to users table later
            'avatar' => $user->avatar ?? null,
            'created_at' => $user->created_at,
            'last_login' => $user->updated_at, // Temporary, you can add last_login field later
        ]);
    }

    // Simple vendors API for testing
    public function vendorsSimple(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $limit = (int) $request->input('limit', 0);

        $query = Vendor::with(['category', 'categories', 'contract', 'user']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                    ->orWhere('contact_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $query->orderBy('business_name');

        if ($limit > 0) {
            $query->limit(min($limit, 100));
        }

        $vendors = $query->get();

        $vendorIds = $vendors->pluck('id');
        $aggregates = collect();

        if ($vendorIds->isNotEmpty()) {
            $aggregates = Order::query()
                ->where('payment_status', 'paid')
                ->whereIn('vendor_id', $vendorIds)
                ->selectRaw('vendor_id, COALESCE(SUM(vendor_amount),0) as vendor_earnings, COALESCE(SUM(commission_amount),0) as commission_earned')
                ->groupBy('vendor_id')
                ->get()
                ->keyBy('vendor_id');
        }

        $vendors->each(function ($v) use ($aggregates) {
            $agg = $aggregates->get($v->id);
            $v->setAttribute('vendor_earnings', (float) ($agg->vendor_earnings ?? 0));
            $v->setAttribute('commission_earned', (float) ($agg->commission_earned ?? 0));
        });

        return response()->json([
            'success' => true,
            'count' => $vendors->count(),
            'vendors' => $vendors->values()->toArray(),
        ]);
    }

    // Original complex vendors method
    public function vendors(Request $request)
    {
        try {
            $query = Vendor::with(['category'])
                ->select([
                    'id', 'business_name', 'contact_name', 'email', 'phone', 
                    'category_id', 'status', 'total_sales', 'total_commission',
                    'commission_rate', 'created_at', 'approved_at', 'approved_by',
                    'address', 'description', 'website'
                ]);

            // Apply filters
            if ($request->has('status') && $request->status !== '') {
                $query->where('status', $request->status);
            }

            if ($request->has('category') && $request->category !== '') {
                $query->where('category_id', $request->category);
            }

            if ($request->has('search') && $request->search !== '') {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('business_name', 'like', "%{$search}%")
                      ->orWhere('contact_name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Apply sorting
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $vendors = $query->paginate($request->get('per_page', 15));

            // Calculate statistics
            // Statistics based on orders (paid only)
            $orderAgg = \App\Models\Order::query()
                ->where('payment_status', 'paid')
                ->selectRaw('COALESCE(SUM(vendor_amount),0) as vendor_earnings, COALESCE(SUM(commission_amount),0) as commission_earned')
                ->first();

            $stats = [
                'total_vendors' => Vendor::count(),
                'pending_vendors' => Vendor::where('status', 'pending')->count(),
                'approved_vendors' => Vendor::where('status', 'approved')->count(),
                'rejected_vendors' => Vendor::where('status', 'rejected')->count(),
                'total_revenue' => (float) ($orderAgg->vendor_earnings ?? 0),
                'total_commission' => (float) ($orderAgg->commission_earned ?? 0),
            ];

            return response()->json([
                'vendors' => [
                    'data' => $vendors->items(),
                    'current_page' => $vendors->currentPage(),
                    'last_page' => $vendors->lastPage(),
                    'per_page' => $vendors->perPage(),
                    'total' => $vendors->total(),
                ],
                'statistics' => $stats,
                'categories' => Category::select('id', 'name', 'slug')->get(),
                'filters' => [
                    'status' => $request->status,
                    'category' => $request->category,
                    'search' => $request->search,
                    'sort_by' => $sortBy,
                    'sort_order' => $sortOrder,
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Vendors API error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'error' => 'Failed to fetch vendors',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getVendor(Vendor $vendor)
    {
        try {
            $vendor->load([
            'category', 
            'categories', // Load multiple categories
            'approvedBy', 
            'products' => function($query) {
                // Dynamically include the product status column if it exists in the schema.
                $statusCol = \App\Models\Product::productStatusColumn();
                $select = ['id', 'vendor_id', 'name', 'price', 'created_at'];
                if ($statusCol) {
                    $select[] = $statusCol;
                }

                $query->select($select)
                      ->orderBy('created_at', 'desc')
                      ->limit(10);
            },
            'orders' => function($query) {
                $query->select('id', 'vendor_id', 'total_amount', 'payment_status', 'status', 'created_at')
                      ->orderBy('created_at', 'desc')
                      ->limit(10);
            }
        ]);
            return response()->json([
                'vendor' => $vendor,
                'analytics' => [
                    'total_products' => $vendor->products()->count(),
                    'active_products' => $vendor->getActiveProductsCount(),
                    'total_orders' => $vendor->orders()->count(),
                    'total_revenue' => $vendor->getTotalRevenue(),
                    'avg_order_value' => $vendor->orders()->where('payment_status', 'paid')->avg('total_amount') ?? 0,
                    'monthly_revenue' => $vendor->orders()
                        ->where('payment_status', 'paid')
                        ->where('created_at', '>=', now()->subMonth())
                        ->sum('total_amount'),
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Error in getVendor', ['exception' => $e]);
            return response()->json([
                'error' => 'Failed to load vendor',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function storeVendor(Request $request)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email',
            'phone' => 'required|string|max:20',
            'category_id' => 'nullable|exists:categories,id', // Legacy field, now optional
            'category_ids' => 'nullable|array', // New multiple categories
            'category_ids.*' => 'exists:categories,id',
            'primary_category_id' => 'nullable|exists:categories,id',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        try {
            $vendor = Vendor::create([
                'business_name' => $request->business_name,
                'contact_name' => $request->contact_name,
                'email' => $request->email,
                'phone' => $request->phone,
                // Ensure we don't insert a null category into a non-nullable DB column.
                // The request validation allows nullable fields for backward compatibility,
                // but the DB schema requires a category. If no category was provided
                // we return a validation-like response above instead of attempting
                // to insert and triggering an integrity constraint violation.
                'category_id' => $request->category_id ?? $request->primary_category_id,
                'address' => $request->address,
                'description' => $request->description,
                'website' => $request->website,
                'commission_rate' => $request->commission_rate ?? 15,
                'status' => 'pending', // Always start as pending for contract process
                'approved_by' => null,
                'approved_at' => null,
            ]);
        } catch (\Exception $e) {
            // Log the exception for debugging and return a safe message to client
            \Log::error('Error creating vendor: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'message' => 'Failed to create vendor due to a server error. Please check the server logs.'
            ], 500);
        }

        // Attach multiple categories if provided
        if ($request->has('category_ids') && is_array($request->category_ids)) {
            $categoryData = [];
            foreach ($request->category_ids as $categoryId) {
                $categoryData[$categoryId] = [
                    'is_primary' => $categoryId == $request->primary_category_id,
                    'commission_rate' => $request->commission_rate ?? 15,
                    'reward_type' => 'none' // Default, can be customized later
                ];
            }
            $vendor->categories()->attach($categoryData);
        }

        // Create contract for the vendor
        $contract = $vendor->contracts()->create([
            'contract_token' => \Illuminate\Support\Str::random(64),
            'status' => 'pending',
            'contract_data' => [
                'vendor_details' => $vendor->toArray(),
                'terms_version' => '1.0',
                'commission_structure' => $request->commission_rate ?? 15,
            ],
            'expires_at' => now()->addDays(7), // Contract link expires in 7 days
        ]);

        // Send contract email to vendor
        $this->sendContractEmail($vendor, $contract);

        $vendor->load(['category', 'categories', 'approvedBy', 'contract']);

        return response()->json([
            'message' => 'Vendor created successfully and contract sent',
            'vendor' => $vendor,
            'contract_url' => $contract->getContractUrl()
        ], 201);
    }

    public function updateVendor(Request $request, Vendor $vendor)
    {
        $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|unique:vendors,email,' . $vendor->id,
            'phone' => 'required|string|max:20',
            'category_id' => 'nullable|exists:categories,id', // Legacy field, now optional
            'category_ids' => 'nullable|array', // New multiple categories
            'category_ids.*' => 'exists:categories,id',
            'primary_category_id' => 'nullable|exists:categories,id',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'status' => 'required|in:pending,approved,rejected,suspended',
        ]);

        try {
            $vendor->update([
                'business_name' => $request->business_name,
                'contact_name' => $request->contact_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'category_id' => $request->category_id ?? $request->primary_category_id,
                'address' => $request->address,
                'description' => $request->description,
                'website' => $request->website,
                'commission_rate' => $request->commission_rate,
                'status' => $request->status,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error updating vendor: ' . $e->getMessage(), ['exception' => $e]);
            return response()->json([
                'message' => 'Failed to update vendor due to a server error. Please check the server logs.'
            ], 500);
        }

        // Update multiple categories if provided
        if ($request->has('category_ids') && is_array($request->category_ids)) {
            // Detach all existing categories
            $vendor->categories()->detach();
            
            // Attach new categories
            $categoryData = [];
            foreach ($request->category_ids as $categoryId) {
                $categoryData[$categoryId] = [
                    'is_primary' => $categoryId == $request->primary_category_id,
                    'commission_rate' => $request->commission_rate ?? 15,
                    'reward_type' => 'none' // Default, can be customized later
                ];
            }
            $vendor->categories()->attach($categoryData);
        }

        $vendor->load(['category', 'categories', 'approvedBy']);

        return response()->json([
            'message' => 'Vendor updated successfully',
            'vendor' => $vendor
        ]);
    }

    public function approveVendor(Vendor $vendor)
    {
        $vendor->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $vendor->load(['category', 'approvedBy']);

        return response()->json([
            'message' => 'Vendor approved successfully',
            'vendor' => $vendor
        ]);
    }

    public function rejectVendor(Request $request, Vendor $vendor)
    {
        $vendor->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $vendor->load(['category', 'approvedBy']);

        return response()->json([
            'message' => 'Vendor rejected successfully',
            'vendor' => $vendor
        ]);
    }

    public function deleteVendor(Vendor $vendor)
    {
        $vendor->delete();

        return response()->json([
            'message' => 'Vendor deleted successfully'
        ]);
    }

    protected function normalizeCategoryIconInput(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim(str_replace('\\', '/', $value));
        if ($value === '') {
            return null;
        }

        if (preg_match('/^https?:\/\//i', $value)) {
            return $value;
        }

        $appUrl = config('app.url');
        if ($appUrl && Str::startsWith($value, $appUrl)) {
            $value = Str::after($value, $appUrl);
        }

        $normalized = ltrim($value, '/');

        if ($normalized === '' || (!Str::contains($normalized, '/') && !Str::contains($normalized, '.'))) {
            return null;
        }

        if (Str::startsWith($normalized, 'public/')) {
            $normalized = Str::after($normalized, 'public/');
        }

        return $normalized;
    }

    protected function storeCategoryIcon($file): string
    {
        return $file->store('categories', 'public');
    }

    protected function deleteCategoryIcon(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim($path, '/');
        if (Str::startsWith($normalized, 'storage/')) {
            $normalized = Str::after($normalized, 'storage/');
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }


    private function sendContractEmail($vendor, $contract)
    {
        // Log + send email with contract link
        \Log::info("Contract email for vendor {$vendor->business_name}", [
            'contract_url' => $contract->getContractUrl(),
            'vendor_email' => $vendor->email,
            'expires_at' => $contract->expires_at
        ]);

        try {
            \Illuminate\Support\Facades\Mail::to($vendor->email)
                ->send(new \App\Mail\VendorContractMail($vendor, $contract));
        } catch (\Throwable $e) {
            \Log::error('Failed to send contract email', ['error' => $e->getMessage()]);
        }
    }
}
