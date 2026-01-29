<?php

namespace App\Console\Commands;

use App\Models\DeliveryReconciliationReport;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class GenerateDeliveryReconciliationReports extends Command
{
    protected $signature = 'deliveries:reconciliation
        {--period= : weekly or monthly}
        {--start= : Start date (YYYY-MM-DD)}
        {--end= : End date (YYYY-MM-DD)}';

    protected $description = 'Generate delivery reconciliation PDF reports';

    public function handle(): int
    {
        [$startDate, $endDate, $label] = $this->resolveRange();

        $data = $this->buildReconciliationData($startDate, $endDate);
        $title = 'Delivery reconciliation report';
        $generatedAt = now();

        $html = View::make('exports.reconciliation', [
            'title' => $title,
            'generatedAt' => $generatedAt,
            'range' => [
                'start' => $startDate?->toDateString(),
                'end' => $endDate?->toDateString(),
            ],
            'summary' => $data['summary'],
            'drivers' => $data['drivers'],
            'deliveries' => $data['deliveries'],
            'headers' => $data['headers'],
            'rows' => $data['rows'],
        ])->render();

        Storage::disk('local')->makeDirectory('reconciliations');
        $filename = sprintf('delivery-reconciliation-%s.pdf', now()->format('Ymd_His'));
        $path = "reconciliations/{$filename}";
        $this->writePdf($path, $html);

        DeliveryReconciliationReport::create([
            'generated_by' => null,
            'generated_role' => 'system',
            'start_date' => $startDate?->toDateString(),
            'end_date' => $endDate?->toDateString(),
            'period_label' => $label,
            'deliveries_count' => (int) $data['summary']['deliveries'],
            'bonus_total' => (float) $data['summary']['bonus_total'],
            'pay_total' => (float) $data['summary']['pay_total'],
            'total_earned' => (float) $data['summary']['total_earned'],
            'file_path' => $path,
        ]);

        $this->info("Reconciliation report generated: {$path}");
        return Command::SUCCESS;
    }

    protected function resolveRange(): array
    {
        $start = $this->option('start');
        $end = $this->option('end');
        $period = $this->option('period');

        if ($start && $end) {
            $startDate = Carbon::parse($start)->startOfDay();
            $endDate = Carbon::parse($end)->endOfDay();
            return [$startDate, $endDate, "{$startDate->toDateString()} to {$endDate->toDateString()}"];
        }

        if ($period === 'weekly') {
            $startDate = now()->startOfWeek();
            $endDate = now()->endOfWeek();
            return [$startDate, $endDate, "Weekly {$startDate->toDateString()} to {$endDate->toDateString()}"];
        }

        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();
        return [$startDate, $endDate, "Monthly {$startDate->format('Y-m')}"];
    }

    protected function buildReconciliationData(?Carbon $startDate, ?Carbon $endDate): array
    {
        $query = Order::query()
            ->with(['driver:id,name,email,phone', 'vendor:id,business_name'])
            ->whereNotNull('delivery_confirmed_at')
            ->orderByDesc('delivery_confirmed_at');

        if ($startDate) {
            $query->where('delivery_confirmed_at', '>=', $startDate);
        }

        if ($endDate) {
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

        $summary = [
            'deliveries' => $deliveries->count(),
            'bonus_total' => (float) $deliveries->sum('delivery_bonus_final'),
            'pay_total' => (float) $deliveries->sum('delivery_pay_final'),
            'total_earned' => (float) ($deliveries->sum('delivery_bonus_final') + $deliveries->sum('delivery_pay_final')),
        ];

        $rows = $deliveries->isEmpty()
            ? [['message' => 'No deliveries found for this period.']]
            : $deliveries->map(function ($delivery) {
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

        $headers = empty($rows) ? ['message'] : array_keys($rows[0]);

        return [
            'deliveries' => $deliveries,
            'drivers' => $driverTotals,
            'summary' => $summary,
            'rows' => $rows,
            'headers' => $headers,
        ];
    }

    protected function writePdf(string $path, string $html): void
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        Storage::disk('local')->put($path, $dompdf->output());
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
