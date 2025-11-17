<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SalesAnalyticsController extends Controller
{
    public function summary(Request $request)
    {
        $rangeKey = (string) $request->query('range', '30d');
        [$start, $end] = $this->resolveRange($rangeKey);

        $ordersQuery = Order::query()->whereBetween('created_at', [$start, $end]);
        $ordersCount = (clone $ordersQuery)->count();
        $totalSales = (float) (clone $ordersQuery)->sum('total_amount');
        $commissionTotal = (float) (clone $ordersQuery)->sum(DB::raw('COALESCE(commission_amount,0)'));
        $netRevenue = (float) (clone $ordersQuery)->sum(DB::raw('COALESCE(toonga_amount, commission_amount, 0)'));
        if ($netRevenue <= 0 && $commissionTotal > 0) {
            $netRevenue = $commissionTotal;
        }
        if ($netRevenue <= 0 && $totalSales > 0) {
            $netRevenue = $totalSales * 0.1; // fallback heuristic
        }

        $refundStatuses = ['refunded', 'returned'];
        $refundCount = (clone $ordersQuery)
            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), $this->normalizeStatuses($refundStatuses))
            ->count();

        $salesTrend = $this->dailySalesTrend($start, $end);
        $categoryBreakdown = $this->categoryBreakdown($start, $end, $totalSales);
        $paymentMethods = $this->paymentBreakdown($start, $end);
        $hourlyHeatmap = $this->hourlyHeatmap($start, $end);

        return response()->json([
            'range' => $rangeKey,
            'metrics' => [
                'total_sales' => round($totalSales, 2),
                'total_revenue' => round($totalSales, 2),
                'net_revenue' => round($netRevenue, 2),
                'average_order_value' => $ordersCount > 0 ? round($totalSales / $ordersCount, 2) : 0,
                'conversion_rate' => null, // requires visitor analytics
                'orders_count' => $ordersCount,
                'gmv' => round($totalSales, 2),
                'refund_rate' => $ordersCount > 0 ? round(($refundCount / $ordersCount) * 100, 2) : 0,
                'abandonment_rate' => null,
            ],
            'charts' => [
                'sales_trend' => $salesTrend,
                'revenue_by_category' => $categoryBreakdown,
                'payment_methods' => $paymentMethods,
                'hourly_heatmap' => $hourlyHeatmap,
            ],
        ]);
    }

    public function products(Request $request)
    {
        return response()->json([
            'filters' => [
                'category' => $request->query('category'),
                'range' => $request->query('range', '30d'),
            ],
            'kpis' => [
                'units_sold' => 0,
                'product_revenue' => 0,
                'product_views' => 0,
                'add_to_cart_rate' => 0,
                'conversion_rate' => 0,
                'refund_rate' => 0,
                'average_rating' => 0,
                'low_stock' => 0,
            ],
            'top_sellers' => [],
            'most_viewed' => [],
            'underperforming' => [],
            'high_refunds' => [],
        ]);
    }

    public function customers(Request $request)
    {
        return response()->json([
            'range' => $request->query('range', '90d'),
            'insights' => [
                'new_customers' => 0,
                'returning_customers' => 0,
                'customer_lifetime_value' => 0,
                'purchase_frequency' => 0,
                'retention_rate' => 0,
                'top_locations' => [],
                'demographics' => [
                    'age' => [],
                    'region' => [],
                    'device' => [],
                ],
            ],
            'segments' => [
                'high_spenders' => [],
                'inactive_buyers' => [],
                'cart_abandoners' => [],
                'frequent_returners' => [],
            ],
        ]);
    }

    public function traffic(Request $request)
    {
        return response()->json([
            'range' => $request->query('range', '30d'),
            'traffic' => [
                'visitors' => 0,
                'platform_split' => [],
                'channel_split' => [],
                'top_pages' => [],
            ],
            'campaigns' => [
                'promotion_performance' => [],
                'cost_per_click' => [],
                'campaign_revenue' => [],
                'banner_engagement' => [],
                'reel_engagement' => [],
            ],
        ]);
    }

    public function reviews(Request $request)
    {
        return response()->json([
            'range' => $request->query('range', '90d'),
            'totals' => [
                'reviews_count' => 0,
                'average_rating' => 0,
            ],
            'best_products' => [],
            'complaints' => [],
            'keywords' => [],
        ]);
    }

    protected function resolveRange(string $range): array
    {
        $now = Carbon::now();
        return match ($range) {
            '7d' => [$now->copy()->subDays(6)->startOfDay(), $now],
            '90d' => [$now->copy()->subDays(89)->startOfDay(), $now],
            'ytd' => [$now->copy()->startOfYear(), $now],
            default => [$now->copy()->subDays(29)->startOfDay(), $now],
        };
    }

    protected function normalizeStatuses(array $statuses): array
    {
        return array_map(fn ($status) => strtolower((string) $status), $statuses);
    }

    protected function dailySalesTrend(Carbon $start, Carbon $end): array
    {
        return Order::query()
            ->select([
                DB::raw("DATE(created_at) as date"),
                DB::raw('SUM(total_amount) as total'),
                DB::raw('COUNT(*) as orders'),
            ])
            ->whereBetween('created_at', [$start, $end])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get()
            ->map(fn ($row) => [
                'date' => $row->date,
                'total' => (float) $row->total,
                'orders' => (int) $row->orders,
            ])
            ->toArray();
    }

    protected function categoryBreakdown(Carbon $start, Carbon $end, float $totalSales): array
    {
        $rows = Order::query()
            ->leftJoin('categories', 'categories.id', '=', 'orders.category_id')
            ->select([
                DB::raw("COALESCE(categories.name, 'Uncategorized') as category"),
                DB::raw('COUNT(*) as orders'),
                DB::raw('SUM(orders.total_amount) as gmv'),
            ])
            ->whereBetween('orders.created_at', [$start, $end])
            ->groupBy('category')
            ->orderByDesc('gmv')
            ->limit(8)
            ->get();

        $denominator = $totalSales > 0 ? $totalSales : max($rows->sum('gmv'), 1);

        return $rows->map(function ($row) use ($denominator) {
            $share = $row->gmv > 0 ? round(($row->gmv / $denominator) * 100, 1) : 0;
            return [
                'category' => $row->category,
                'orders' => (int) $row->orders,
                'gmv' => (float) $row->gmv,
                'share' => $share,
            ];
        })->toArray();
    }

    protected function paymentBreakdown(Carbon $start, Carbon $end): array
    {
        $rows = Payment::query()
            ->select([
                DB::raw("COALESCE(payment_method, payment_type, 'other') as method"),
                DB::raw('SUM(amount) as total'),
            ])
            ->whereBetween('created_at', [$start, $end])
            ->whereIn(DB::raw('LOWER(COALESCE(status, ""))'), $this->normalizeStatuses(['completed']))
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $total = max($rows->sum('total'), 1);

        return $rows->map(function ($row) use ($total) {
            $amount = (float) $row->total;
            return [
                'method' => $row->method ?? 'other',
                'label' => $this->labelPaymentMethod($row->method),
                'amount' => $amount,
                'share' => round(($amount / $total) * 100, 1),
            ];
        })->toArray();
    }

    protected function hourlyHeatmap(Carbon $start, Carbon $end): array
    {
        return Order::query()
            ->select([
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as orders'),
            ])
            ->whereBetween('created_at', [$start, $end])
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy('hour')
            ->get()
            ->map(fn ($row) => [
                'hour' => (int) $row->hour,
                'orders' => (int) $row->orders,
            ])
            ->toArray();
    }

    protected function labelPaymentMethod(?string $method): string
    {
        $method = strtolower((string) $method);
        return match ($method) {
            'card', 'credit_card', 'debit_card' => 'Card',
            'mobile_money', 'momo' => 'Mobile Money',
            'flutterwave' => 'Flutterwave',
            'cash' => 'Cash',
            default => 'Other',
        };
    }
}
