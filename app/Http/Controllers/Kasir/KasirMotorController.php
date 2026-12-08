<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class KasirMotorController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Motor::class);

        $filters = $request->validate([
            'status' => ['nullable', 'string', 'in:tersedia,booking,terjual,all'],
            'search' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
        ]);

        $motors = Motor::query()
            ->select(['id', 'nama_motor', 'merk', 'tipe_motor', 'tahun', 'harga_jual', 'jarak_tempuh', 'status', 'foto_utama', 'created_at'])
            ->filter($filters)
            ->paginate(10)
            ->withQueryString();

        $merks = Motor::query()->distinct()->pluck('merk')->filter()->sort()->values();

        return view('kasir.motors.index', [
            'motors' => $motors,
            'merks' => $merks,
            'filters' => $filters,
        ]);
    }

    public function toggleStatus(Motor $motor): RedirectResponse
    {
        Gate::authorize('updateBookingStatus', $motor);

        $nextStatus = $motor->status === 'tersedia' ? 'booking' : 'tersedia';
        $motor->update(['status' => $nextStatus]);

        return back()->with('status', "Status unit {$motor->nama_motor} diperbarui menjadi {$nextStatus}.");
    }
}
