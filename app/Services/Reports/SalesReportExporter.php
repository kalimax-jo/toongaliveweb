<?php

namespace App\Services\Reports;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Models\Reel;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class SalesReportExporter
{
    /**
     * Reports that can currently be exported.
     */
    public const SUPPORTED_REPORTS = [
        'sales',
        'revenue',
        'payouts',
        'products',
        'customers',
        'orders',
        'inventory',
        'commissions',
        'reels',
    ];

    /**
     * Formats supported by this exporter.
     */
    public const SUPPORTED_FORMATS = ['csv', 'xls', 'pdf'];

    public function generate(string $report, string $format, array $filters, string $token): array
    {
        if (!in_array($report, self::SUPPORTED_REPORTS, true)) {
            throw new \InvalidArgumentException('Unsupported report type.');
        }

        if (!in_array($format, self::SUPPORTED_FORMATS, true)) {
            throw new \InvalidArgumentException('Unsupported export format.');
        }

        $rows = $this->resolveRows($report, $filters);
        $headers = $this->resolveHeaders($rows);
        $title = ucfirst($report) . ' report';
        $timestamp = now();
        $filename = sprintf('%s-%s.%s', $report, $token, $format);
        $relativePath = "exports/{$filename}";
        Storage::disk('local')->makeDirectory('exports');
        $absolutePath = Storage::disk('local')->path($relativePath);

        if ($format === 'csv') {
            $this->writeCsv($absolutePath, $headers, $rows);
            $mime = 'text/csv';
        } elseif ($format === 'xls') {
            $html = $this->renderTableView($title, $timestamp, $headers, $rows);
            file_put_contents($absolutePath, $html);
            $mime = 'application/vnd.ms-excel';
        } else { // pdf
            $html = $this->renderTableView($title, $timestamp, $headers, $rows);
            $this->writePdf($absolutePath, $html);
            $mime = 'application/pdf';
        }

        return [
            'path' => $relativePath,
            'filename' => $filename,
            'mime' => $mime,
        ];
    }

    protected function resolveRows(string $report, array $filters): array
    {
        return match ($report) {
            'sales' => $this->buildSalesRows($filters),
            'revenue' => $this->buildRevenueRows($filters),
            'payouts' => $this->buildPayoutRows($filters),
            'products' => $this->buildProductRows($filters),
            'customers' => $this->buildCustomerRows($filters),
            'orders' => $this->buildOrdersRows($filters),
            'inventory' => $this->buildInventoryRows($filters),
            'commissions' => $this->buildCommissionRows($filters),
            'reels' => $this->buildReelRows($filters),
            default => [],
        };
    }

    protected function buildSalesRows(array $filters): array
    {
        return Order::query()
            ->select('id', 'order_number', 'status', 'payment_status', 'total_amount', 'commission_amount', 'vendor_amount', 'created_at')
            ->orderByDesc('created_at')
            ->limit(1000)
            ->get()
            ->map(fn (Order $order) => [
                'order_number' => $order->order_number ?? $order->id,
                'status' => $order->status ?? 'unknown',
                'payment_status' => $order->payment_status ?? 'unknown',
                'total_amount' => (float) ($order->total_amount ?? 0),
                'commission_amount' => (float) ($order->commission_amount ?? 0),
                'vendor_amount' => (float) ($order->vendor_amount ?? 0),
                'created_at' => optional($order->created_at)->toDateTimeString(),
            ])
            ->toArray();
    }

    protected function buildRevenueRows(array $filters): array
    {
        $rangeStart = now()->subDays(30);
        $rows = Order::query()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'), DB::raw('SUM(commission_amount) as commission'))
            ->where('created_at', '>=', $rangeStart)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return $rows->map(fn ($row) => [
            'date' => $row->date,
            'gross_revenue' => (float) $row->total,
            'commission' => (float) $row->commission,
            'net_revenue' => (float) $row->total - (float) $row->commission,
        ])->toArray();
    }

    protected function buildPayoutRows(array $filters): array
    {
        return Payment::query()
            ->with('vendor:id,business_name')
            ->select('id', 'payment_type', 'payment_method', 'status', 'amount', 'currency', 'vendor_id', 'completed_at', 'reference_number')
            ->where('payment_type', 'vendor_share')
            ->orderByDesc('created_at')
            ->limit(1000)
            ->get()
            ->map(fn (Payment $payment) => [
                'reference' => $payment->reference_number,
                'vendor' => $payment->vendor?->business_name,
                'method' => $payment->payment_method,
                'status' => $payment->status,
                'amount' => (float) ($payment->amount ?? 0),
                'currency' => $payment->currency,
                'completed_at' => optional($payment->completed_at)->toDateTimeString(),
            ])
            ->toArray();
    }

    protected function buildProductRows(array $filters): array
    {
        return Product::query()
            ->select('id', 'name', 'sku', 'price', 'stock_quantity', 'status', 'views_count', 'rating', 'vendor_id')
            ->orderByDesc('updated_at')
            ->limit(1000)
            ->get()
            ->map(fn (Product $product) => [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) ($product->price ?? 0),
                'stock_quantity' => $product->stock_quantity ?? $product->quantity ?? 0,
                'status' => $product->status ?? $product->product_status ?? 'pending',
                'views' => (int) ($product->views_count ?? 0),
                'rating' => (float) ($product->rating ?? 0),
                'vendor_id' => $product->vendor_id,
            ])
            ->toArray();
    }

    protected function buildCustomerRows(array $filters): array
    {
        return User::query()
            ->select('id', 'name', 'email', 'phone', 'created_at')
            ->orderByDesc('created_at')
            ->limit(1000)
            ->get()
            ->map(fn (User $user) => [
                'customer_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'created_at' => optional($user->created_at)->toDateTimeString(),
            ])
            ->toArray();
    }

    protected function buildOrdersRows(array $filters): array
    {
        return Order::query()
            ->select('order_number', 'status', 'payment_status', 'total_amount', 'commission_amount', 'vendor_amount', 'user_id', 'created_at')
            ->orderByDesc('created_at')
            ->limit(1000)
            ->get()
            ->map(fn (Order $order) => [
                'order_number' => $order->order_number ?? $order->id,
                'status' => $order->status ?? 'unknown',
                'payment_status' => $order->payment_status ?? 'unknown',
                'total_amount' => (float) ($order->total_amount ?? 0),
                'commission_amount' => (float) ($order->commission_amount ?? 0),
                'vendor_amount' => (float) ($order->vendor_amount ?? 0),
                'customer_id' => $order->user_id,
                'created_at' => optional($order->created_at)->toDateTimeString(),
            ])
            ->toArray();
    }

    protected function buildInventoryRows(array $filters): array
    {
        return Product::query()
            ->select('id', 'name', 'sku', 'stock_quantity', 'status', 'updated_at')
            ->orderBy('stock_quantity')
            ->limit(1000)
            ->get()
            ->map(fn (Product $product) => [
                'product_id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'stock_quantity' => $product->stock_quantity ?? $product->quantity ?? 0,
                'status' => $product->status ?? 'pending',
                'updated_at' => optional($product->updated_at)->toDateTimeString(),
            ])
            ->toArray();
    }

    protected function buildCommissionRows(array $filters): array
    {
        $rows = Order::query()
            ->select('vendor_id', DB::raw('SUM(commission_amount) as commission_total'), DB::raw('COUNT(*) as orders'))
            ->groupBy('vendor_id')
            ->orderByDesc('commission_total')
            ->limit(500)
            ->get();

        return $rows->map(function ($row) {
            return [
                'vendor_id' => $row->vendor_id,
                'orders' => (int) $row->orders,
                'commission_total' => (float) $row->commission_total,
            ];
        })->toArray();
    }

    protected function buildReelRows(array $filters): array
    {
        return Reel::query()
            ->leftJoin('vendors', 'vendors.user_id', '=', 'reels.vendor_id')
            ->select('reels.id', 'reels.vendor_id', 'reels.title', 'reels.views_count', 'reels.likes_count', 'reels.comments_count', 'reels.saves_count', 'reels.created_at', 'vendors.business_name as vendor')
            ->orderByDesc('views_count')
            ->limit(1000)
            ->get()
            ->map(fn ($reel) => [
                'reel_id' => $reel->id,
                'vendor_id' => $reel->vendor_id,
                'title' => $reel->title,
                'vendor' => $reel->vendor,
                'views' => (int) ($reel->views_count ?? 0),
                'likes' => (int) ($reel->likes_count ?? 0),
                'comments' => (int) ($reel->comments_count ?? 0),
                'saves' => (int) ($reel->saves_count ?? 0),
                'created_at' => optional($reel->created_at)->toDateTimeString(),
            ])
            ->toArray();
    }

    protected function resolveHeaders(array $rows): array
    {
        if (empty($rows)) {
            return ['message'];
        }

        $first = $rows[array_key_first($rows)];
        return array_keys($first);
    }

    protected function writeCsv(string $path, array $headers, array $rows): void
    {
        $handle = fopen($path, 'w');
        if (!$handle) {
            throw new \RuntimeException('Unable to open export file for writing.');
        }

        fputcsv($handle, $headers);
        if (empty($rows)) {
            fputcsv($handle, ['No data available']);
        } else {
            foreach ($rows as $row) {
                $ordered = [];
                foreach ($headers as $header) {
                    $ordered[] = $row[$header] ?? '';
                }
                fputcsv($handle, $ordered);
            }
        }

        fclose($handle);
    }

    protected function renderTableView(string $title, $generatedAt, array $headers, array $rows): string
    {
        return View::make('exports.report', [
            'title' => $title,
            'generatedAt' => $generatedAt,
            'headers' => $headers,
            'rows' => $rows,
            'logo' => $this->resolveLogoData(),
        ])->render();
    }

    protected function writePdf(string $path, string $html): void
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        file_put_contents($path, $dompdf->output());
    }

    protected function resolveLogoData(): ?string
    {
        if (!extension_loaded('gd')) {
            return null;
        }

        $candidates = [
            public_path('image/logo.png'),
            public_path('images/logo.png'),
            public_path('logo.png'),
        ];

        foreach ($candidates as $candidate) {
            if ($candidate && file_exists($candidate)) {
                $contents = file_get_contents($candidate);
                if ($contents !== false) {
                    $mime = mime_content_type($candidate) ?: 'image/png';
                    $base64 = base64_encode($contents);
                    return "data:{$mime};base64,{$base64}";
                }
            }
        }

        return null;
    }
}
