<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InvoiceService
{
    public function ensureGeneratedForOrderId(int $orderId): ?string
    {
        $order = Order::with(['user', 'vendor', 'orderItems.product', 'currency'])->find($orderId);
        if (!$order) {
            return null;
        }

        return $this->ensureGenerated($order);
    }

    public function ensureGenerated(Order $order): ?string
    {
        $path = $order->invoice_path;
        if ($path && Storage::disk('local')->exists($path)) {
            return $path;
        }

        if ($path) {
            $order->forceFill([
                'invoice_path' => null,
                'invoice_generated_at' => null,
            ])->save();
        }

        return $this->generate($order);
    }

    public function generate(Order $order): ?string
    {
        try {
            $order->loadMissing(['user', 'vendor', 'orderItems.product', 'currency']);

            $orderNumber = $order->order_number ?: (string) $order->id;
            $safeNumber = Str::slug($orderNumber, '_');
            $filename = 'invoice_' . $safeNumber . '_' . now()->format('Ymd_His') . '.pdf';
            $path = 'invoices/' . $filename;

            $logoData = $this->resolveLogoData();

            $pdf = Pdf::loadView('exports.invoice', [
                'order' => $order,
                'logoData' => $logoData,
                'currencyCode' => $order->currency?->code ?? config('services.momo.currency', 'RWF'),
            ]);
            $pdf->setPaper('A4');

            Storage::disk('local')->makeDirectory('invoices');
            $written = Storage::disk('local')->put($path, $pdf->output());
            if (!$written || !Storage::disk('local')->exists($path)) {
                throw new \RuntimeException('Invoice write failed.');
            }

            $order->forceFill([
                'invoice_path' => $path,
                'invoice_generated_at' => now(),
            ])->save();

            return $path;
        } catch (\Throwable $e) {
            Log::error('invoice.generate_failed', [
                'order_id' => $order->id ?? null,
                'message' => $e->getMessage(),
            ]);
        }

        return null;
    }

    private function resolveLogoData(): ?string
    {
        $paths = [];
        try {
            $logoSetting = Setting::get('site_logo');
            if (!empty($logoSetting) && !str_starts_with($logoSetting, 'http')) {
                $paths[] = Storage::disk('public')->path(ltrim($logoSetting, '/'));
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $paths[] = public_path('image/logo.png');
        $paths[] = public_path('images/logo.png');
        $paths[] = public_path('logo.png');

        foreach ($paths as $path) {
            if ($path && is_file($path)) {
                $content = @file_get_contents($path);
                if ($content === false) {
                    continue;
                }
                $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                $mime = match ($extension) {
                    'svg' => 'image/svg+xml',
                    'jpg', 'jpeg' => 'image/jpeg',
                    'png' => 'image/png',
                    default => null,
                };
                if (!$mime) {
                    continue;
                }

                return 'data:' . $mime . ';base64,' . base64_encode($content);
            }
        }

        return null;
    }
}
