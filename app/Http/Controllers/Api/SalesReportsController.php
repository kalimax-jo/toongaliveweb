<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Services\Reports\SalesReportExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SalesReportsController extends Controller
{
    public function __construct(private SalesReportExporter $exporter)
    {
    }

    public function payments(Request $request)
    {
        $payouts = DB::table('payments')
            ->select('status', DB::raw('SUM(amount) as total'), DB::raw('COUNT(*) as count'))
            ->where('payment_type', 'vendor_share')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn ($row) => [strtolower((string) $row->status) => [
                'total' => (float) $row->total,
                'count' => (int) $row->count,
            ]]);

        $recent = DB::table('payments')
            ->leftJoin('vendors', 'vendors.id', '=', 'payments.vendor_id')
            ->select([
                'payments.reference_number',
                'payments.amount',
                'payments.currency',
                'payments.status',
                'payments.payment_method',
                'payments.completed_at',
                'vendors.business_name as vendor',
            ])
            ->where('payments.payment_type', 'vendor_share')
            ->orderByDesc('payments.created_at')
            ->limit(10)
            ->get();

        return response()->json([
            'filters' => [
                'date' => $request->query('date'),
                'vendor' => $request->query('vendor'),
                'status' => $request->query('status', 'all'),
            ],
            'payouts' => [
                'vendor_payouts' => $payouts,
                'flutterwave_split' => DB::table('payments')
                    ->leftJoin('vendors', 'vendors.id', '=', 'payments.vendor_id')
                    ->select([
                        'payments.reference_number',
                        'vendors.business_name as vendor',
                        'payments.amount',
                        'payments.currency',
                        'payments.status',
                        'payments.completed_at',
                    ])
                    ->where('payments.payment_method', 'like', '%flutterwave%')
                    ->orderByDesc('payments.created_at')
                    ->limit(10)
                    ->get(),
                'recent_payouts' => $recent,
            ],
            'reconciliation' => [
                'daily_settlement' => DB::table('payments')
                    ->selectRaw('DATE(completed_at) as date')
                    ->selectRaw('SUM(amount) as total')
                    ->whereNotNull('completed_at')
                    ->groupBy('date')
                    ->orderByDesc('date')
                    ->limit(14)
                    ->get(),
                'payment_vs_order' => DB::table('orders')
                    ->leftJoin('payments', function ($join) {
                        $join->on('payments.order_id', '=', 'orders.id')
                            ->where('payments.status', '=', Payment::STATUS_COMPLETED);
                    })
                    ->selectRaw('DATE(orders.created_at) as date')
                    ->selectRaw('SUM(orders.total_amount) as orders_total')
                    ->selectRaw('SUM(payments.amount) as payments_total')
                    ->groupBy('date')
                    ->orderByDesc('date')
                    ->limit(14)
                    ->get(),
                'disbursement_errors' => DB::table('payments')
                    ->select('reference_number', 'amount', 'currency', 'failure_reason', 'updated_at')
                    ->where('status', Payment::STATUS_FAILED)
                    ->orderByDesc('updated_at')
                    ->limit(10)
                    ->get(),
            ],
        ]);
    }

    public function commissions(Request $request)
    {
        $rangeMonths = (int) $request->query('months', 6);
        $start = now()->subMonths($rangeMonths);
        $trend = DB::table('orders')
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('SUM(commission_amount) as total'))
            ->where('created_at', '>=', $start)
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $perVendor = DB::table('orders')
            ->leftJoin('vendors', 'vendors.id', '=', 'orders.vendor_id')
            ->select('orders.vendor_id', 'vendors.business_name as vendor', DB::raw('SUM(orders.commission_amount) as commission_total'))
            ->groupBy('orders.vendor_id', 'vendors.business_name')
            ->orderByDesc('commission_total')
            ->limit(10)
            ->get();

        $perProduct = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->select([
                'order_items.product_id',
                DB::raw('COALESCE(products.name, order_items.product_name) as product'),
                DB::raw('SUM(order_items.quantity) as units'),
                DB::raw('SUM(order_items.total * (orders.commission_amount / NULLIF(orders.total_amount, 1))) as commission_total'),
            ])
            ->where('orders.created_at', '>=', $start)
            ->groupBy('order_items.product_id', 'products.name', 'order_items.product_name')
            ->orderByDesc('commission_total')
            ->limit(10)
            ->get();

        $perCategory = DB::table('orders')
            ->leftJoin('categories', 'categories.id', '=', 'orders.category_id')
            ->select([
                DB::raw("COALESCE(categories.name, 'Uncategorized') as category"),
                DB::raw('SUM(orders.commission_amount) as commission_total'),
            ])
            ->groupBy('category')
            ->orderByDesc('commission_total')
            ->limit(10)
            ->get();

        return response()->json([
            'range' => "{$rangeMonths}m",
            'summary' => [
                'total' => (float) DB::table('orders')->sum('commission_amount'),
                'pending' => (float) DB::table('orders')
                    ->whereNotIn('payment_status', ['paid', 'completed'])
                    ->sum('commission_amount'),
            ],
            'per_product' => $perProduct,
            'per_vendor' => $perVendor,
            'per_category' => $perCategory,
            'monthly_trend' => $trend,
        ]);
    }

    public function orders(Request $request)
    {
        $statusCounts = DB::table('orders')
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $avgDeliveryHours = DB::table('orders')
            ->whereNotNull('delivered_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, delivered_at)) as hours')
            ->value('hours');

        $delayedOrders = DB::table('orders')
            ->whereNotNull('delivered_at')
            ->whereRaw('TIMESTAMPDIFF(HOUR, created_at, delivered_at) > 72')
            ->count();

        $deliveryRatings = DB::table('orders')
            ->select('payment_method as courier', DB::raw('COUNT(*) as orders'))
            ->groupBy('payment_method')
            ->orderByDesc('orders')
            ->limit(5)
            ->get();

        return response()->json([
            'range' => $request->query('range', '30d'),
            'status_breakdown' => $statusCounts,
            'delivery' => [
                'average_time' => $avgDeliveryHours ? round($avgDeliveryHours / 24, 2) . ' days' : null,
                'delayed_orders' => $delayedOrders,
                'courier_performance' => $deliveryRatings,
                'delivery_ratings' => $deliveryRatings,
            ],
        ]);
    }

    public function inventory(Request $request)
    {
        $lowStock = DB::table('products')
            ->select('id', 'name', 'stock_quantity', 'updated_at')
            ->where('stock_quantity', '<=', 10)
            ->orderBy('stock_quantity')
            ->limit(50)
            ->get();

        $outOfStock = DB::table('products')
            ->select('id', 'name', 'stock_quantity', 'updated_at')
            ->where('stock_quantity', '=', 0)
            ->orderBy('updated_at', 'desc')
            ->limit(50)
            ->get();

        $fastMovers = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->leftJoin('products', 'products.id', '=', 'order_items.product_id')
            ->select([
                'order_items.product_id',
                DB::raw('COALESCE(products.name, order_items.product_name) as product'),
                DB::raw('SUM(order_items.quantity) as units'),
                DB::raw('SUM(order_items.total) as revenue'),
            ])
            ->where('orders.created_at', '>=', now()->subDays(30))
            ->groupBy('order_items.product_id', 'products.name', 'order_items.product_name')
            ->orderByDesc('units')
            ->limit(10)
            ->get();

        $slowMovers = DB::table('products')
            ->leftJoin('order_items', function ($join) {
                $join->on('order_items.product_id', '=', 'products.id')
                    ->where('order_items.created_at', '>=', now()->subDays(30));
            })
            ->select('products.id', 'products.name', 'products.stock_quantity', DB::raw('COALESCE(SUM(order_items.quantity),0) as units'))
            ->groupBy('products.id', 'products.name', 'products.stock_quantity')
            ->orderBy('units')
            ->limit(10)
            ->get();

        $inventoryValue = Product::query()
            ->selectRaw('SUM(COALESCE(stock_quantity, quantity, 0) * price) as total')
            ->value('total');

        $agingStock = Product::query()
            ->select('id', 'name', 'stock_quantity', 'updated_at')
            ->where('updated_at', '<', now()->subDays(90))
            ->orderBy('updated_at')
            ->limit(20)
            ->get();

        return response()->json([
            'low_stock' => $lowStock,
            'out_of_stock' => $outOfStock,
            'fast_movers' => $fastMovers,
            'slow_movers' => $slowMovers,
            'inventory_value' => (float) ($inventoryValue ?? 0),
            'aging_stock' => $agingStock,
        ]);
    }

    public function reels(Request $request)
    {
        $rangeDays = (int) $request->query('days', 30);
        $window = now()->subDays($rangeDays);

        $summary = DB::table('reels')
            ->selectRaw('COUNT(*) as total_reels')
            ->selectRaw('COALESCE(SUM(views_count),0) as total_views')
            ->selectRaw('COALESCE(SUM(likes_count),0) as total_likes')
            ->selectRaw('COALESCE(SUM(comments_count),0) as total_comments')
            ->selectRaw('COALESCE(SUM(saves_count),0) as total_saves')
            ->first();

        $recent = DB::table('reels')
            ->leftJoin('vendors', 'vendors.user_id', '=', 'reels.vendor_id')
            ->select('reels.id', 'reels.vendor_id', 'reels.title', 'reels.views_count', 'reels.likes_count', 'reels.comments_count', 'reels.saves_count', 'reels.created_at', 'vendors.business_name as vendor')
            ->orderByDesc('views_count')
            ->limit(5)
            ->get();

        $last30 = DB::table('reels')
            ->where('created_at', '>=', $window)
            ->count();

        return response()->json([
            'range' => $rangeDays,
            'summary' => [
                'total_reels' => (int) ($summary->total_reels ?? 0),
                'total_views' => (int) ($summary->total_views ?? 0),
                'total_likes' => (int) ($summary->total_likes ?? 0),
                'total_comments' => (int) ($summary->total_comments ?? 0),
                'total_saves' => (int) ($summary->total_saves ?? 0),
                'new_reels_window' => $last30,
            ],
            'top_reels' => $recent,
        ]);
    }

    public function export(Request $request)
    {
        $validated = $request->validate([
            'report' => ['required', 'string', Rule::in(SalesReportExporter::SUPPORTED_REPORTS)],
            'format' => ['required', 'string', Rule::in(SalesReportExporter::SUPPORTED_FORMATS)],
            'filters' => 'array',
        ]);

        $token = Str::uuid()->toString();
        $result = $this->exporter->generate(
            $validated['report'],
            $validated['format'],
            $validated['filters'] ?? [],
            $token
        );

        Cache::put(
            "sales_export:{$token}",
            [
                'path' => $result['path'],
                'filename' => $result['filename'],
                'mime' => $result['mime'],
                'format' => $validated['format'],
            ],
            now()->addMinutes(30)
        );

        return response()->json([
            'status' => 'ready',
            'message' => 'Export ready for download.',
            'format' => $validated['format'],
            'download_token' => $token,
            'download_url' => route('sales.exports.download', ['token' => $token, 'format' => $validated['format']]),
        ]);
    }
}
