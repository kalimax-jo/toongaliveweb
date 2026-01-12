<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\InvoiceService;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function __construct(private readonly InvoiceService $invoiceService)
    {
    }

    public function downloadForUser(Order $order)
    {
        $user = auth()->user();
        abort_unless($user && $order->user_id === $user->id, 403);

        return $this->downloadInvoice($order);
    }

    public function downloadForAdmin(Order $order)
    {
        return $this->downloadInvoice($order);
    }

    public function downloadForSales(Order $order)
    {
        return $this->downloadInvoice($order);
    }

    private function downloadInvoice(Order $order)
    {
        $path = $this->invoiceService->ensureGenerated($order);
        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(500, 'Invoice unavailable.');
        }

        $orderNumber = $order->order_number ?: (string) $order->id;
        $filename = 'invoice_' . $orderNumber . '.pdf';

        return Storage::disk('local')->download($path, $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }
}
