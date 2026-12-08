<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Services\TransactionQueryService;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    public function __construct(private readonly TransactionQueryService $queryService) {}

    public function index(): View
    {
        $recap = $this->queryService->computeFinancialRecap([]);

        $monthProfit = (int) SalesTransaction::query()
            ->whereYear('tanggal_transaksi', (int) now()->format('Y'))
            ->whereMonth('tanggal_transaksi', (int) now()->format('m'))
            ->sum('keuntungan');

        $activeStockQuery = Motor::query()->whereIn('status', ['tersedia', 'booking']);
        $activeStockCount = (int) (clone $activeStockQuery)->count();
        $activeCapitalValue = (int) (clone $activeStockQuery)->sum('harga_beli');
        $activeSellingValue = (int) (clone $activeStockQuery)->sum('harga_jual');

        $recentTransactions = SalesTransaction::query()
            ->with(['motor:id,nama_motor,merk,tahun', 'recorder:id,name'])
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $maxMonthlyProfit = max(
            1,
            (int) $recap['monthly_breakdown']->max(fn (array $row): int => abs((int) $row['total_keuntungan']))
        );

        return view('owner.dashboard', [
            'recap' => $recap,
            'monthProfit' => $monthProfit,
            'activeStockCount' => $activeStockCount,
            'activeCapitalValue' => $activeCapitalValue,
            'activeSellingValue' => $activeSellingValue,
            'recentTransactions' => $recentTransactions,
            'maxMonthlyProfit' => $maxMonthlyProfit,
        ]);
    }
}
