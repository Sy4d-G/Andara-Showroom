<?php

namespace App\Services;

use App\Models\SalesTransaction;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TransactionQueryService
{
    /**
     * Extract and validate shared transaction list/report filter parameters.
     *
     * @return array<string, mixed>
     */
    public function validateFilters(Request $request): array
    {
        return $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'tahun' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'metode_pembayaran' => ['nullable', 'string', 'in:Cash,Transfer Bank,Kredit'],
            'search' => ['nullable', 'string', 'max:100'],
            'per_page' => ['nullable', 'integer', 'in:5,10,25'],
        ]);
    }

    /**
     * Resolve safe pagination page size (defaults to 10 items per page).
     *
     * @param  array<string, mixed>  $filters
     */
    public function resolvePerPage(array $filters): int
    {
        $requested = (int) ($filters['per_page'] ?? 10);

        return in_array($requested, [5, 10, 25], true) ? $requested : 10;
    }

    /**
     * Build a filtered sales transaction query ordered newest first.
     *
     * @param  array<string, mixed>  $filters
     */
    public function filteredQuery(array $filters): Builder
    {
        return SalesTransaction::query()
            ->with(['motor', 'recorder'])
            ->filter($filters)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id');
    }

    /**
     * Compute aggregate financial metrics and monthly profit breakdown for Owner views.
     *
     * @param  array<string, mixed>  $filters
     * @return array{
     *     total_unit: int,
     *     total_omset: int,
     *     total_modal: int,
     *     total_keuntungan: int,
     *     rata_rata_keuntungan: int,
     *     monthly_breakdown: Collection<int, array<string, int|string>>
     * }
     */
    public function computeFinancialRecap(array $filters): array
    {
        $baseQuery = SalesTransaction::query()->filter($filters);

        $totalUnit = (int) (clone $baseQuery)->count();
        $totalOmset = (int) (clone $baseQuery)->sum('harga_jual');
        $totalModal = (int) (clone $baseQuery)->sum('harga_beli');
        $totalKeuntungan = (int) (clone $baseQuery)->sum('keuntungan');
        $rataRataKeuntungan = $totalUnit > 0 ? (int) round($totalKeuntungan / $totalUnit) : 0;

        $monthlyQuery = SalesTransaction::query()->filter($filters);
        if (empty($filters['tahun']) && empty($filters['tanggal_mulai']) && empty($filters['tanggal_selesai'])) {
            $monthlyQuery->whereYear('tanggal_transaksi', (int) date('Y'));
        }

        $driver = DB::connection()->getDriverName();
        $monthExpression = $driver === 'sqlite'
            ? "CAST(strftime('%m', tanggal_transaksi) AS INTEGER)"
            : 'MONTH(tanggal_transaksi)';

        $monthlyBreakdown = $monthlyQuery
            ->select([
                DB::raw("{$monthExpression} as bulan"),
                DB::raw('COUNT(*) as total_unit'),
                DB::raw('SUM(harga_jual) as total_omset'),
                DB::raw('SUM(harga_beli) as total_modal'),
                DB::raw('SUM(keuntungan) as total_keuntungan'),
            ])
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get()
            ->map(static function (object $item): array {
                $monthNumber = (int) $item->bulan;

                return [
                    'bulan' => $monthNumber,
                    'nama_bulan' => Carbon::createFromDate(null, $monthNumber, 1)->translatedFormat('F'),
                    'total_unit' => (int) $item->total_unit,
                    'total_omset' => (int) $item->total_omset,
                    'total_modal' => (int) $item->total_modal,
                    'total_keuntungan' => (int) $item->total_keuntungan,
                ];
            });

        return [
            'total_unit' => $totalUnit,
            'total_omset' => $totalOmset,
            'total_modal' => $totalModal,
            'total_keuntungan' => $totalKeuntungan,
            'rata_rata_keuntungan' => $rataRataKeuntungan,
            'monthly_breakdown' => $monthlyBreakdown,
        ];
    }
}
