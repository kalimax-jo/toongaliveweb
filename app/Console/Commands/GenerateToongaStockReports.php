<?php

namespace App\Console\Commands;

use App\Models\ToongaStockItem;
use App\Models\ToongaStockMovement;
use App\Models\ToongaStockReport;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;

class GenerateToongaStockReports extends Command
{
    protected $signature = 'toonga-stock:reconciliation
        {--period= : weekly or monthly}
        {--start= : Start date (YYYY-MM-DD)}
        {--end= : End date (YYYY-MM-DD)}';

    protected $description = 'Generate Toonga stock reconciliation PDF reports';

    public function handle(): int
    {
        [$startDate, $endDate, $label] = $this->resolveRange();

        $data = $this->buildReconciliationData($startDate, $endDate);
        $title = 'Toonga stock reconciliation';
        $generatedAt = now();

        $html = View::make('exports.toonga-stock-reconciliation', [
            'title' => $title,
            'generatedAt' => $generatedAt,
            'range' => [
                'start' => $startDate?->toDateString(),
                'end' => $endDate?->toDateString(),
            ],
            'summary' => $data['summary'],
            'rows' => $data['rows'],
        ])->render();

        Storage::disk('local')->makeDirectory('toonga-stock');
        $filename = sprintf('toonga-stock-reconciliation-%s.pdf', now()->format('Ymd_His'));
        $path = "toonga-stock/{$filename}";
        $this->writePdf($path, $html);

        ToongaStockReport::create([
            'generated_by' => null,
            'generated_role' => 'system',
            'start_date' => $startDate?->toDateString(),
            'end_date' => $endDate?->toDateString(),
            'period_label' => $label,
            'items_count' => (int) $data['summary']['items_count'],
            'total_in' => (int) $data['summary']['total_in'],
            'total_out' => (int) $data['summary']['total_out'],
            'total_remaining' => (int) $data['summary']['total_remaining'],
            'total_value_in' => (float) $data['summary']['total_value_in'],
            'total_value_out' => (float) $data['summary']['total_value_out'],
            'file_path' => $path,
        ]);

        $this->info("Toonga stock reconciliation report generated: {$path}");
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
