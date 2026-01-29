<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ToongaStockItem;
use App\Models\ToongaStockMovement;
use App\Models\ToongaStockReport;
use App\Models\User;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class ToongaStockController extends Controller
{
    public function items(Request $request)
    {
        $search = trim((string) $request->get('search', ''));
        $category = trim((string) $request->get('category', ''));
        $stockFilter = trim((string) $request->get('stock', ''));
        $limit = min(300, max(20, (int) $request->get('limit', 100)));

        $query = ToongaStockItem::query()->orderBy('name');

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($category !== '' && $category !== 'all') {
            $query->where('category', $category);
        }

        if ($stockFilter === 'out') {
            $query->where('quantity', '<=', 0);
        } elseif ($stockFilter === 'low') {
            $query->whereBetween('quantity', [1, 5]);
        } elseif ($stockFilter === 'in') {
            $query->where('quantity', '>', 5);
        }

        $items = $query->limit($limit)->get();

        return response()->json([
            'items' => $items,
        ]);
    }

    public function storeItem(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'unit_price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
        ]);

        $item = ToongaStockItem::create($data);

        if ($data['quantity'] > 0) {
            $this->recordMovement($item, [
                'type' => 'in',
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
                'notes' => 'Initial stock',
            ], $request);
        }

        return response()->json([
            'message' => 'Stock item created.',
            'item' => $item->fresh(),
        ], 201);
    }

    public function updateItem(Request $request, ToongaStockItem $item)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['message' => 'Only admin can edit items.'], 403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'unit_price' => 'required|numeric|min:0',
        ]);

        $item->update($data);

        return response()->json([
            'message' => 'Stock item updated.',
            'item' => $item->fresh(),
        ]);
    }

    public function stockIn(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|integer|exists:toonga_stock_items,id',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'required|numeric|min:0',
            'recorded_at' => 'nullable|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $item = ToongaStockItem::findOrFail($data['item_id']);

        DB::transaction(function () use ($item, $data, $request) {
            $item->quantity += (int) $data['quantity'];
            $item->unit_price = $data['unit_price'];
            $item->save();

            $this->recordMovement($item, [
                'type' => 'in',
                'quantity' => $data['quantity'],
                'unit_price' => $data['unit_price'],
                'notes' => $data['notes'] ?? null,
                'recorded_at' => $data['recorded_at'] ?? null,
            ], $request);
        });

        return response()->json([
            'message' => 'Stock recorded.',
            'item' => $item->fresh(),
        ]);
    }

    public function stockOut(Request $request)
    {
        $data = $request->validate([
            'item_id' => 'required|integer|exists:toonga_stock_items,id',
            'quantity' => 'required|integer|min:1',
            'order_number' => 'required|string|max:120',
            'destination' => 'required|string|max:255',
            'recorded_at' => 'nullable|date',
            'notes' => 'nullable|string|max:255',
        ]);

        $item = ToongaStockItem::findOrFail($data['item_id']);

        if ($item->quantity < (int) $data['quantity']) {
            return response()->json(['message' => 'Not enough stock available.'], 422);
        }

        DB::transaction(function () use ($item, $data, $request) {
            $item->quantity -= (int) $data['quantity'];
            $item->save();

            $this->recordMovement($item, [
                'type' => 'out',
                'quantity' => $data['quantity'],
                'order_number' => $data['order_number'],
                'destination' => $data['destination'],
                'notes' => $data['notes'] ?? null,
                'recorded_at' => $data['recorded_at'] ?? null,
            ], $request);
        });

        return response()->json([
            'message' => 'Stock out recorded.',
            'item' => $item->fresh(),
        ]);
    }

    public function movements(Request $request)
    {
        $limit = min(200, max(20, (int) $request->get('limit', 100)));
        $type = trim((string) $request->get('type', ''));
        $itemId = (int) $request->get('item_id', 0);

        $query = ToongaStockMovement::query()
            ->with('item')
            ->orderByDesc('recorded_at')
            ->orderByDesc('created_at');

        if ($type !== '' && $type !== 'all') {
            $query->where('type', $type);
        }

        if ($itemId > 0) {
            $query->where('item_id', $itemId);
        }

        $movements = $query->limit($limit)->get();

        return response()->json([
            'movements' => $movements,
        ]);
    }

    public function updateMovement(Request $request, ToongaStockMovement $movement)
    {
        if (!$this->isAdmin($request)) {
            return response()->json(['message' => 'Only admin can edit movements.'], 403);
        }

        $data = $request->validate([
            'notes' => 'nullable|string|max:255',
            'destination' => 'nullable|string|max:255',
            'order_number' => 'nullable|string|max:120',
        ]);

        $movement->update($data);

        return response()->json([
            'message' => 'Movement updated.',
            'movement' => $movement->fresh('item'),
        ]);
    }

    public function reconciliation(Request $request)
    {
        return response()->json($this->buildReconciliationData($request));
    }

    public function exportReconciliation(Request $request)
    {
        $data = $this->buildReconciliationData($request);
        $title = 'Toonga stock reconciliation';
        $generatedAt = now();

        $html = View::make('exports.toonga-stock-reconciliation', [
            'title' => $title,
            'generatedAt' => $generatedAt,
            'range' => $data['range'],
            'summary' => $data['summary'],
            'rows' => $data['rows'],
        ])->render();

        Storage::disk('local')->makeDirectory('toonga-stock');
        $filename = sprintf('toonga-stock-reconciliation-%s.pdf', now()->format('Ymd_His'));
        $path = "toonga-stock/{$filename}";
        $this->writePdf($path, $html);

        $actor = $request->user();
        $report = ToongaStockReport::create([
            'generated_by' => $actor?->id,
            'generated_role' => $actor?->role,
            'start_date' => $data['range']['start'] ?? null,
            'end_date' => $data['range']['end'] ?? null,
            'period_label' => $this->resolvePeriodLabel($data['range']['start'] ?? null, $data['range']['end'] ?? null),
            'items_count' => (int) $data['summary']['items_count'],
            'total_in' => (int) $data['summary']['total_in'],
            'total_out' => (int) $data['summary']['total_out'],
            'total_remaining' => (int) $data['summary']['total_remaining'],
            'total_value_in' => (float) $data['summary']['total_value_in'],
            'total_value_out' => (float) $data['summary']['total_value_out'],
            'file_path' => $path,
        ]);

        return response()->json([
            'message' => 'Stock report generated.',
            'report' => [
                'id' => $report->id,
                'period_label' => $report->period_label,
                'start_date' => $report->start_date?->toDateString(),
                'end_date' => $report->end_date?->toDateString(),
                'items_count' => (int) $report->items_count,
                'total_in' => (int) $report->total_in,
                'total_out' => (int) $report->total_out,
                'total_remaining' => (int) $report->total_remaining,
                'total_value_in' => (float) $report->total_value_in,
                'total_value_out' => (float) $report->total_value_out,
                'created_at' => $report->created_at,
                'download_url' => $this->reportDownloadUrl($request, $report->id),
            ],
        ]);
    }

    public function reportsHistory(Request $request)
    {
        $limit = min(50, max(5, (int) $request->get('limit', 20)));

        $reports = ToongaStockReport::query()
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(function (ToongaStockReport $report) use ($request) {
                return [
                    'id' => $report->id,
                    'period_label' => $report->period_label,
                    'start_date' => $report->start_date?->toDateString(),
                    'end_date' => $report->end_date?->toDateString(),
                    'items_count' => (int) $report->items_count,
                    'total_in' => (int) $report->total_in,
                    'total_out' => (int) $report->total_out,
                    'total_remaining' => (int) $report->total_remaining,
                    'total_value_in' => (float) $report->total_value_in,
                    'total_value_out' => (float) $report->total_value_out,
                    'created_at' => $report->created_at,
                    'download_url' => $this->reportDownloadUrl($request, $report->id),
                ];
            });

        return response()->json([
            'reports' => $reports,
        ]);
    }

    public function downloadReport(ToongaStockReport $report, Request $request)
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

        $range = [
            'start' => null,
            'end' => null,
        ];

        $startDate = $start ? Carbon::parse($start)->startOfDay() : null;
        $endDate = $end ? Carbon::parse($end)->endOfDay() : null;

        if ($startDate) {
            $range['start'] = $startDate->toDateString();
        }
        if ($endDate) {
            $range['end'] = $endDate->toDateString();
        }

        $items = ToongaStockItem::query()->orderBy('name')->get();

        $rows = [];
        $totalIn = 0;
        $totalOut = 0;
        $totalRemaining = 0;
        $totalValueIn = 0.0;
        $totalValueOut = 0.0;

        foreach ($items as $item) {
            $inQuery = ToongaStockMovement::query()
                ->where('item_id', $item->id)
                ->where('type', 'in');
            $outQuery = ToongaStockMovement::query()
                ->where('item_id', $item->id)
                ->where('type', 'out');

            if ($startDate) {
                $inQuery->where('recorded_at', '>=', $startDate);
                $outQuery->where('recorded_at', '>=', $startDate);
            }
            if ($endDate) {
                $inQuery->where('recorded_at', '<=', $endDate);
                $outQuery->where('recorded_at', '<=', $endDate);
            }

            $inQty = (int) $inQuery->sum('quantity');
            $outQty = (int) $outQuery->sum('quantity');
            $inValue = (float) $inQuery->sum(DB::raw('quantity * COALESCE(unit_price, 0)'));
            $outValue = (float) $outQuery->sum(DB::raw('quantity * COALESCE(unit_price, 0)'));

            $rows[] = [
                'item' => $item->name,
                'category' => $item->category ?: '-',
                'unit_price' => (float) $item->unit_price,
                'in_qty' => $inQty,
                'out_qty' => $outQty,
                'remaining_qty' => (int) $item->quantity,
                'value_in' => $inValue,
                'value_out' => $outValue,
            ];

            $totalIn += $inQty;
            $totalOut += $outQty;
            $totalRemaining += (int) $item->quantity;
            $totalValueIn += $inValue;
            $totalValueOut += $outValue;
        }

        return [
            'range' => $range,
            'rows' => $rows,
            'summary' => [
                'items_count' => count($rows),
                'total_in' => $totalIn,
                'total_out' => $totalOut,
                'total_remaining' => $totalRemaining,
                'total_value_in' => $totalValueIn,
                'total_value_out' => $totalValueOut,
            ],
        ];
    }

    protected function recordMovement(ToongaStockItem $item, array $data, Request $request): void
    {
        $actor = $request->user();

        ToongaStockMovement::create([
            'item_id' => $item->id,
            'type' => $data['type'],
            'quantity' => (int) $data['quantity'],
            'unit_price' => $data['unit_price'] ?? null,
            'order_number' => $data['order_number'] ?? null,
            'destination' => $data['destination'] ?? null,
            'notes' => $data['notes'] ?? null,
            'recorded_at' => $data['recorded_at'] ? Carbon::parse($data['recorded_at']) : now(),
            'performed_by' => $actor?->id,
            'performed_role' => $actor?->role,
        ]);
    }

    protected function isAdmin(Request $request): bool
    {
        return ($request->user()?->role ?? '') === 'admin';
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
        return 'All time';
    }

    protected function reportDownloadUrl(Request $request, int $reportId): string
    {
        if ($request->is('api/sales/*')) {
            return url("/api/sales/toonga-stock/reports/{$reportId}/download");
        }
        return url("/api/admin/toonga-stock/reports/{$reportId}/download");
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

        Storage::disk('local')->put($path, $dompdf->output());
    }
}
