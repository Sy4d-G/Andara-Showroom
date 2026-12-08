<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\SalesTransaction;
use App\Services\ExcelExportService;
use App\Services\TransactionQueryService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OwnerReportController extends Controller
{
    public function __construct(private readonly TransactionQueryService $queryService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewReport', SalesTransaction::class);

        $filters = $this->queryService->validateFilters($request);
        $recap = $this->queryService->computeFinancialRecap($filters);

        $transactions = $this->queryService->filteredQuery($filters)->get();
        $maxMonthlyProfit = max(
            1,
            (int) $recap['monthly_breakdown']->max(fn (array $row): int => abs((int) $row['total_keuntungan']))
        );

        return view('owner.reports.index', [
            'filters' => $filters,
            'recap' => $recap,
            'transactions' => $transactions,
            'maxMonthlyProfit' => $maxMonthlyProfit,
            'periodLabel' => $this->describePeriod($filters),
        ]);
    }

    public function exportExcel(Request $request, ExcelExportService $exportService): StreamedResponse
    {
        Gate::authorize('exportReport', SalesTransaction::class);

        $filters = $this->queryService->validateFilters($request);
        $query = SalesTransaction::query()->filter($filters);

        return $exportService->exportExcel($query);
    }

    /**
     * Format active filter criteria into a human-readable period description.
     *
     * @param  array<string, mixed>  $filters
     */
    private function describePeriod(array $filters): string
    {
        $parts = [];
        $start = $filters['tanggal_mulai'] ?? null;
        $end = $filters['tanggal_selesai'] ?? null;
        $year = $filters['tahun'] ?? null;
        $method = $filters['metode_pembayaran'] ?? null;

        if ($start && $end) {
            $parts[] = Carbon::parse((string) $start)->translatedFormat('d M Y').' s.d. '.Carbon::parse((string) $end)->translatedFormat('d M Y');
        } elseif ($start) {
            $parts[] = 'Mulai '.Carbon::parse((string) $start)->translatedFormat('d M Y');
        } elseif ($end) {
            $parts[] = 'Sampai '.Carbon::parse((string) $end)->translatedFormat('d M Y');
        } elseif ($year) {
            $parts[] = 'Tahun '.$year;
        } else {
            $parts[] = 'Semua Periode';
        }

        if ($method) {
            $parts[] = 'Metode: '.$method;
        }

        return implode(' • ', $parts);
    }
}
