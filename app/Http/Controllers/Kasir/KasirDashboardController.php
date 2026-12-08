<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\SalesTransaction;
use Illuminate\View\View;

class KasirDashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $todayTransactionsCount = SalesTransaction::query()
            ->whereDate('tanggal_transaksi', $today)
            ->count();

        $todaySalesTotal = (int) SalesTransaction::query()
            ->whereDate('tanggal_transaksi', $today)
            ->sum('harga_jual');

        $monthTransactionsCount = SalesTransaction::query()
            ->whereYear('tanggal_transaksi', (int) now()->format('Y'))
            ->whereMonth('tanggal_transaksi', (int) now()->format('m'))
            ->count();

        $readyUnitsCount = Motor::query()->where('status', 'tersedia')->count();
        $bookingUnitsCount = Motor::query()->where('status', 'booking')->count();

        $sellableMotors = Motor::query()
            ->select(['id', 'nama_motor', 'merk', 'tipe_motor', 'tahun', 'harga_jual', 'jarak_tempuh', 'status'])
            ->whereIn('status', ['tersedia', 'booking'])
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();

        $recentTransactions = SalesTransaction::query()
            ->with(['motor:id,nama_motor,merk,tahun', 'recorder:id,name'])
            ->select(['id', 'kode_transaksi', 'motor_id', 'recorded_by', 'nama_pembeli', 'tanggal_transaksi', 'harga_jual', 'metode_pembayaran'])
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return view('kasir.dashboard', [
            'todayTransactionsCount' => $todayTransactionsCount,
            'todaySalesTotal' => $todaySalesTotal,
            'monthTransactionsCount' => $monthTransactionsCount,
            'readyUnitsCount' => $readyUnitsCount,
            'bookingUnitsCount' => $bookingUnitsCount,
            'sellableMotors' => $sellableMotors,
            'recentTransactions' => $recentTransactions,
        ]);
    }
}
