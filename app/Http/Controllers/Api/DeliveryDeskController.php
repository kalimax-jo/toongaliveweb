<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeliveryReconciliationReport;
use App\Models\Order;
use App\Models\User;
use App\Services\DeliveryAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;

class DeliveryDeskController extends Controller
{
    public function index(Request $request)
    {
        $base = Order::query()
            ->where(function ($q) {
                $q->whereNotNull('delivery_requested_at')
                    ->orWhereNotNull('driver_id')
                    ->orWhereNotNull('pickup_status');
            });

        $summary = [
            'pending' => (clone $base)->where('delivery_request_status', 'pending')->count(),
            'approved' => (clone $base)->where('delivery_request_status', 'approved')->count(),
            'rejected' => (clone $base)->where('delivery_request_status', 'rejected')->count(),
            'assigned' => (clone $base)->whereNotNull('driver_id')->count(),
            'unassigned' => (clone $base)->where('delivery_request_status', 'approved')->whereNull('driver_id')->count(),
        ];

        $query = (clone $base)->with([
            'user:id,name,email,phone',
            'driver:id,name,email,phone,is_active,last_login_at',
            'vendor:id,business_name',
        ])->withCount('orderItems');

        $search = trim((string) $request->get('search', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($sub) use ($search) {
                        $sub->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        $status = strtolower((string) $request->get('request_status', ''));
        if ($status !== '' && $status !== 'all') {
            $query->where('delivery_request_status', $status);
        }

        $pickupStatus = strtolower((string) $request->get('pickup_status', ''));
        if ($pickupStatus !== '' && $pickupStatus !== 'all') {
            $query->where('pickup_status', $pickupStatus);
        }

        if ($request->filled('driver_id')) {
            $query->where('driver_id', (int) $request->get('driver_id'));
        }

        $limit = min(200, max(10, (int) $request->get('limit', 100)));
        $orders = $query
            ->orderByDesc('delivery_requested_at')
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();

        return response()->json([
            'summary' => $summary,
            'orders' => $orders->map(fn (Order $order) => $this->transformOrder($order)),
        ]);
    }

    public function reconciliation(Request $request)
    {
        return response()->json($this->buildReconciliationData($request));
    }

    public function reconciliationHistory(Request $request)
    {
        $limit = min(50, max(5, (int) $request->get('limit', 20)));
        $downloadBase = $this->reconciliationDownloadBase($request);

        $reports = DeliveryReconciliationReport::query()
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function (DeliveryReconciliationReport $report) {
                return [
                    'id' => $report->id,
                    'period_label' => $report->period_label,
                    'start_date' => $report->start_date?->toDateString(),
                    'end_date' => $report->end_date?->toDateString(),
                    'deliveries_count' => (int) $report->deliveries_count,
                    'bonus_total' => (float) $report->bonus_total,
                    'pay_total' => (float) $report->pay_total,
                    'total_earned' => (float) $report->total_earned,
                    'generated_role' => $report->generated_role,
                    'generated_by' => $report->generated_by,
                    'created_at' => $report->created_at,
                    'download_url' => url("{$downloadBase}/deliveries/reconciliation/{$report->id}/download"),
                ];
            });

        return response()->json([
            'reports' => $reports,
        ]);
    }

    public function exportReconciliation(Request $request)
    {
        $data = $this->buildReconciliationData($request);
        $title = 'Delivery reconciliation report';
        $generatedAt = now();

        $rows = $this->buildReconciliationRows($data);
        $headers = empty($rows) ? ['message'] : array_keys($rows[0]);

        $html = View::make('exports.reconciliation', [
            'title' => $title,
            'generatedAt' => $generatedAt,
            'range' => [
                'start' => $data['range']['start'] ?? null,
                'end' => $data['range']['end'] ?? null,
            ],
            'summary' => $data['summary'],
            'drivers' => $data['drivers'],
            'deliveries' => $data['deliveries'],
            'headers' => $headers,
            'rows' => $rows,
        ])->render();

        Storage::disk('local')->makeDirectory('reconciliations');
        $filename = sprintf('delivery-reconciliation-%s.pdf', now()->format('Ymd_His'));
        $path = "reconciliations/{$filename}";

        $this->writePdf($path, $html);

        $actor = $request->user();
        $periodLabel = $this->resolvePeriodLabel($data['range']['start'] ?? null, $data['range']['end'] ?? null);
        $report = DeliveryReconciliationReport::create([
            'generated_by' => $actor?->id,
            'generated_role' => $actor?->role,
            'start_date' => $data['range']['start'] ?? null,
            'end_date' => $data['range']['end'] ?? null,
            'period_label' => $periodLabel,
            'deliveries_count' => (int) ($data['summary']['deliveries'] ?? 0),
            'bonus_total' => (float) ($data['summary']['bonus_total'] ?? 0),
            'pay_total' => (float) ($data['summary']['pay_total'] ?? 0),
            'total_earned' => (float) ($data['summary']['total_earned'] ?? 0),
            'file_path' => $path,
        ]);

        $downloadBase = $this->reconciliationDownloadBase($request);

        return response()->json([
            'message' => 'Reconciliation report generated.',
            'report' => [
                'id' => $report->id,
                'period_label' => $report->period_label,
                'start_date' => $report->start_date?->toDateString(),
                'end_date' => $report->end_date?->toDateString(),
                'deliveries_count' => (int) $report->deliveries_count,
                'bonus_total' => (float) $report->bonus_total,
                'pay_total' => (float) $report->pay_total,
                'total_earned' => (float) $report->total_earned,
                'created_at' => $report->created_at,
                'download_url' => url("{$downloadBase}/deliveries/reconciliation/{$report->id}/download"),
            ],
        ]);
    }

    public function downloadReconciliation(DeliveryReconciliationReport $report)
    {
        $path = Storage::disk('local')->path($report->file_path);
        if (!file_exists($path)) {
            abort(404, 'Report not found.');
        }

        return response()->download($path, basename($path), [
            'Content-Type' => 'application/pdf',
        ]);
    }

    protected function buildReconciliationData(Request $request): array
    {
        $start = $request->get('start_date');
        $end = $request->get('end_date');

        $query = Order::query()
            ->with(['driver:id,name,email,phone', 'vendor:id,business_name'])
            ->whereNotNull('delivery_confirmed_at')
            ->orderByDesc('delivery_confirmed_at');

        $range = [
            'start' => null,
            'end' => null,
        ];

        if ($start) {
            $startDate = Carbon::parse($start)->startOfDay();
            $range['start'] = $startDate->toDateString();
            $query->where('delivery_confirmed_at', '>=', $startDate);
        }

        if ($end) {
            $endDate = Carbon::parse($end)->endOfDay();
            $range['end'] = $endDate->toDateString();
            $query->where('delivery_confirmed_at', '<=', $endDate);
        }

        $orders = $query->get();

        $deliveries = $orders->map(function (Order $order) {
            $confirmedById = (int) ($order->delivery_confirmed_by ?? $order->driver_id ?? 0);
            $driver = $order->driver;

            if ($confirmedById > 0 && (!$driver || (int) $driver->id !== $confirmedById)) {
                $driver = User::select('id', 'name', 'email', 'phone')->find($confirmedById);
            }

            $bonus = $order->delivery_bonus_final !== null ? (float) $order->delivery_bonus_final : 0.0;
            $pay = $order->delivery_pay_final !== null ? (float) $order->delivery_pay_final : 0.0;

            return [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'delivered_at' => $order->delivery_confirmed_at,
                'destination' => $this->formatAddress($order->shipping_address),
                'total_amount' => (float) ($order->total_amount ?? 0),
                'delivery_bonus_final' => $bonus,
                'delivery_pay_final' => $pay,
                'driver' => $driver ? [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'email' => $driver->email,
                    'phone' => $driver->phone,
                ] : null,
                'vendor' => $order->vendor ? [
                    'id' => $order->vendor->id,
                    'name' => $order->vendor->business_name,
                ] : null,
            ];
        });

        $driverTotals = $deliveries
            ->filter(fn ($delivery) => !empty($delivery['driver']))
            ->groupBy(fn ($delivery) => $delivery['driver']['id'])
            ->map(function ($items) {
                $first = $items->first();
                $bonusTotal = $items->sum('delivery_bonus_final');
                $payTotal = $items->sum('delivery_pay_final');
                return [
                    'driver' => $first['driver'],
                    'deliveries' => $items->count(),
                    'bonus_total' => (float) $bonusTotal,
                    'pay_total' => (float) $payTotal,
                    'total_earned' => (float) ($bonusTotal + $payTotal),
                ];
            })
            ->values();

        return [
            'range' => $range,
            'deliveries' => $deliveries,
            'drivers' => $driverTotals,
            'summary' => [
                'deliveries' => $deliveries->count(),
                'bonus_total' => (float) $deliveries->sum('delivery_bonus_final'),
                'pay_total' => (float) $deliveries->sum('delivery_pay_final'),
                'total_earned' => (float) ($deliveries->sum('delivery_bonus_final') + $deliveries->sum('delivery_pay_final')),
            ],
        ];
    }

    protected function buildReconciliationRows(array $data): array
    {
        if (empty($data['deliveries'])) {
            return [['message' => 'No deliveries found for this period.']];
        }

        return collect($data['deliveries'])->map(function ($delivery) {
            $driverName = $delivery['driver']['name'] ?? 'Unknown';
            return [
                'order_number' => $delivery['order_number'] ?: $delivery['id'],
                'delivered_at' => $delivery['delivered_at'] ? Carbon::parse($delivery['delivered_at'])->toDateTimeString() : '',
                'destination' => $delivery['destination'] ?? '',
                'driver' => $driverName,
                'delivery_pay' => (float) ($delivery['delivery_pay_final'] ?? 0),
                'delivery_bonus' => (float) ($delivery['delivery_bonus_final'] ?? 0),
                'total_earned' => (float) (($delivery['delivery_pay_final'] ?? 0) + ($delivery['delivery_bonus_final'] ?? 0)),
            ];
        })->toArray();
    }

    protected function writePdf(string $path, string $html): void
    {
        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        Storage::disk('local')->put($path, $dompdf->output());
    }

    protected function resolvePeriodLabel(?string $start, ?string $end): string
    {
        if ($start && $end) {
            return "{$start} to {$end}";
        }
        if ($start) {
            return "From {$start}";
        }
        if ($end) {
            return "Up to {$end}";
        }
        return 'All deliveries';
    }

    protected function reconciliationDownloadBase(Request $request): string
    {
        if ($request->is('api/sales/*')) {
            return '/api/sales';
        }
        return '/api/admin';
    }

    public function drivers(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $limit = min(200, max(10, (int) $request->get('limit', 80)));

        $query = User::query()
            ->where('role', 'driver')
            ->select('users.*')
            ->selectSub(
                Order::query()
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('driver_id', 'users.id')
                    ->where(function ($q) {
                        $q->whereNull('pickup_status')
                            ->orWhere('pickup_status', '!=', 'delivered');
                    })
                    ->whereNotIn('status', ['cancelled']),
                'active_deliveries_count'
            )
            ->orderBy('name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $drivers = $query->limit($limit)->get();

        return response()->json([
            'drivers' => $drivers->map(fn (User $driver) => [
                'id' => $driver->id,
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
                'is_active' => (bool) $driver->is_active,
                'last_login_at' => $driver->last_login_at,
                'active_deliveries_count' => (int) ($driver->active_deliveries_count ?? 0),
            ]),
        ]);
    }

    public function update(Request $request, Order $order, DeliveryAssignmentService $assigner)
    {
        return response()->json([
            'message' => 'Delivery updates are managed by drivers only.',
        ], 403);

        $data = $request->validate([
            'delivery_request_status' => 'nullable|string|in:pending,approved,rejected',
            'delivery_request_note' => 'nullable|string|max:1000',
            'driver_id' => 'nullable|integer',
            'auto_assign' => 'nullable|boolean',
            'pickup_status' => 'nullable|string|in:awaiting_pickup,picked_up,delivered',
        ]);

        $actorId = (int) ($request->user()?->id ?? 0);
        $previousDriverId = (int) ($order->driver_id ?? 0);
        $assignedDriver = null;

        if (array_key_exists('delivery_request_note', $data) && Schema::hasColumn('orders', 'delivery_request_note')) {
            $order->delivery_request_note = $data['delivery_request_note'];
        }

        if (!empty($data['pickup_status'])) {
            $order->pickup_status = $data['pickup_status'];
            if ($data['pickup_status'] === 'picked_up' && !$order->picked_up_at) {
                $order->picked_up_at = now();
            }
        }

        if (array_key_exists('delivery_request_status', $data)) {
            $status = $data['delivery_request_status'];
            $order->delivery_request_status = $status;

            if ($status === 'approved') {
                $order->delivery_approved_at = now();
                $order->delivery_approved_by = $actorId ?: null;
                $order->delivery_rejected_at = null;
                $order->delivery_rejected_by = null;
                if (!$order->delivery_requested_at) {
                    $order->delivery_requested_at = now();
                }
            } elseif ($status === 'rejected') {
                $order->delivery_rejected_at = now();
                $order->delivery_rejected_by = $actorId ?: null;
                $order->delivery_approved_at = null;
                $order->delivery_approved_by = null;
                $assigner->clearDriverAssignment($order);
            } else {
                $order->delivery_approved_at = null;
                $order->delivery_approved_by = null;
                $order->delivery_rejected_at = null;
                $order->delivery_rejected_by = null;
            }
        }

        if (array_key_exists('driver_id', $data)) {
            if ($data['driver_id']) {
                $driver = User::where('role', 'driver')->find($data['driver_id']);
                if (!$driver) {
                    return response()->json(['message' => 'Driver not found.'], 422);
                }
                $assigner->applyDriverAssignment($order, $driver);
                $assignedDriver = $driver;
            } else {
                $assigner->clearDriverAssignment($order);
            }
        }

        if (!empty($data['auto_assign']) && !$assignedDriver) {
            $autoDriver = $assigner->pickAutoDriver();
            if ($autoDriver) {
                $assigner->applyDriverAssignment($order, $autoDriver);
                $assignedDriver = $autoDriver;
            }
        }

        $order->save();

        $currentDriverId = (int) ($order->driver_id ?? 0);
        if ($assignedDriver && $currentDriverId !== $previousDriverId) {
            $assigner->notifyDriverAssignment($order, $assignedDriver);
        }

        return response()->json([
            'message' => 'Delivery updated.',
            'order' => $this->transformOrder($order->fresh(['user', 'driver', 'vendor'])),
        ]);
    }

    protected function transformOrder(Order $order): array
    {
        $confirmedDriver = null;
        $confirmedById = (int) ($order->delivery_confirmed_by ?? 0);
        if ($confirmedById > 0) {
            $confirmedDriver = $order->driver && (int) $order->driver->id === $confirmedById
                ? $order->driver
                : User::select('id', 'name', 'email', 'phone')->find($confirmedById);
        }

        return [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'total_amount' => (float) ($order->total_amount ?? 0),
            'status' => $order->status,
            'payment_status' => $order->payment_status,
            'delivery_request_status' => $order->delivery_request_status,
            'delivery_requested_at' => $order->delivery_requested_at,
            'delivery_request_note' => $order->delivery_request_note,
            'delivery_approved_at' => $order->delivery_approved_at,
            'delivery_rejected_at' => $order->delivery_rejected_at,
            'delivery_assigned_at' => $order->delivery_assigned_at,
            'pickup_status' => $order->pickup_status,
            'pickup_status_label' => $this->pickupStatusLabel($order->pickup_status),
            'delivery_confirmed_at' => $order->delivery_confirmed_at,
            'delivery_confirmed_by' => $order->delivery_confirmed_by,
            'delivery_bonus_final' => $order->delivery_bonus_final !== null ? (float) $order->delivery_bonus_final : null,
            'delivery_pay_final' => $order->delivery_pay_final !== null ? (float) $order->delivery_pay_final : null,
            'created_at' => $order->created_at,
            'items_count' => $order->order_items_count ?? null,
            'customer' => [
                'name' => $order->user?->name,
                'email' => $order->user?->email,
                'phone' => $order->user?->phone,
            ],
            'driver' => $order->driver ? [
                'id' => $order->driver->id,
                'name' => $order->driver->name,
                'email' => $order->driver->email,
                'phone' => $order->driver->phone,
                'is_active' => (bool) $order->driver->is_active,
                'last_login_at' => $order->driver->last_login_at,
            ] : null,
            'confirmed_driver' => $confirmedDriver ? [
                'id' => $confirmedDriver->id,
                'name' => $confirmedDriver->name,
                'email' => $confirmedDriver->email,
                'phone' => $confirmedDriver->phone,
            ] : null,
            'vendor' => $order->vendor ? [
                'id' => $order->vendor->id,
                'name' => $order->vendor->business_name,
            ] : null,
            'shipping_address' => $this->formatAddress($order->shipping_address),
        ];
    }

    protected function pickupStatusLabel(?string $status): string
    {
        $map = [
            'awaiting_pickup' => 'Pending',
            'picked_up' => 'Picked up',
            'delivered' => 'Delivered',
        ];

        $key = strtolower((string) $status);
        return $map[$key] ?? ucfirst($key ?: 'awaiting pickup');
    }

    protected function formatAddress($address): ?string
    {
        if (!$address) {
            return null;
        }

        if (is_array($address)) {
            return implode(', ', array_filter([
                $address['line1'] ?? $address['address'] ?? null,
                $address['line2'] ?? null,
                $address['city'] ?? null,
                $address['state'] ?? null,
                $address['country'] ?? null,
            ]));
        }

        return (string) $address;
    }
}
