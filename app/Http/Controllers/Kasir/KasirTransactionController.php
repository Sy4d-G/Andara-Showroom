<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalesTransactionRequest;
use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Services\TransactionQueryService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class KasirTransactionController extends Controller
{
    public function __construct(private readonly TransactionQueryService $queryService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', SalesTransaction::class);

        $filters = $this->queryService->validateFilters($request);
        $perPage = $this->queryService->resolvePerPage($filters);

        $transactions = $this->queryService->filteredQuery($filters)
            ->select([
                'id',
                'kode_transaksi',
                'motor_id',
                'recorded_by',
                'nama_pembeli',
                'no_telepon_pembeli',
                'tanggal_transaksi',
                'harga_jual',
                'metode_pembayaran',
            ])
            ->paginate($perPage)
            ->withQueryString();

        return view('kasir.transactions.index', [
            'transactions' => $transactions,
            'filters' => $filters,
            'perPage' => $perPage,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', SalesTransaction::class);

        $sellableMotors = Motor::query()
            ->select(['id', 'nama_motor', 'merk', 'tipe_motor', 'tahun', 'harga_jual', 'status'])
            ->where('status', '!=', 'terjual')
            ->orderBy('nama_motor')
            ->get();

        $selectedMotorId = $request->integer('motor_id') ?: null;

        return view('kasir.transactions.create', [
            'sellableMotors' => $sellableMotors,
            'selectedMotorId' => $selectedMotorId,
        ]);
    }

    public function store(StoreSalesTransactionRequest $request): RedirectResponse
    {
        Gate::authorize('create', SalesTransaction::class);

        $transaction = DB::transaction(function () use ($request): SalesTransaction {
            $motor = Motor::query()->lockForUpdate()->findOrFail($request->validated('motor_id'));

            if ($motor->status === 'terjual' || $motor->salesTransaction()->exists()) {
                throw ValidationException::withMessages([
                    'motor_id' => ['Motor yang dipilih tidak ditemukan atau sudah berstatus terjual.'],
                ]);
            }

            $hargaBeli = (int) $motor->harga_beli;
            $hargaJual = (int) $request->validated('harga_jual');
            $keuntungan = $hargaJual - $hargaBeli;

            $datePrefix = Carbon::parse((string) $request->validated('tanggal_transaksi'))->format('Ymd');
            $randomSuffix = strtoupper(bin2hex(random_bytes(3)));
            $kodeTransaksi = 'TRX-'.$datePrefix.'-'.$randomSuffix;

            $created = SalesTransaction::create([
                'kode_transaksi' => $kodeTransaksi,
                'motor_id' => $motor->id,
                'recorded_by' => $request->user()->id,
                'nama_pembeli' => $request->validated('nama_pembeli'),
                'no_telepon_pembeli' => $request->validated('no_telepon_pembeli'),
                'alamat_pembeli' => $request->validated('alamat_pembeli'),
                'tanggal_transaksi' => $request->validated('tanggal_transaksi'),
                'harga_beli' => $hargaBeli,
                'harga_jual' => $hargaJual,
                'keuntungan' => $keuntungan,
                'metode_pembayaran' => $request->validated('metode_pembayaran'),
                'catatan' => $request->validated('catatan'),
            ]);

            $motor->status = 'terjual';
            $motor->save();

            return $created;
        });

        return redirect()
            ->route('kasir.transactions.show', $transaction)
            ->with('status', 'Transaksi penjualan berhasil dicatat. Status unit otomatis diperbarui menjadi Terjual.');
    }

    public function show(SalesTransaction $transaction): View
    {
        Gate::authorize('view', $transaction);

        $transaction->load(['motor:id,nama_motor,merk,tipe_motor,tahun', 'recorder:id,name']);

        return view('kasir.transactions.show', [
            'transaction' => $transaction,
        ]);
    }
}
