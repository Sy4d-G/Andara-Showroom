<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMotorRequest;
use App\Http\Requests\UpdateMotorRequest;
use App\Models\Motor;
use App\Models\MotorPhoto;
use App\Services\MotorImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminMotorController extends Controller
{
    public function __construct(private readonly MotorImageService $imageService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Motor::class);

        $filters = $request->validate([
            'status' => ['nullable', 'string', 'in:tersedia,booking,terjual,all'],
            'search' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
        ]);

        $motors = Motor::query()
            ->with('photos')
            ->filter($filters)
            ->paginate(10)
            ->withQueryString();

        $merks = Motor::query()->distinct()->pluck('merk')->filter()->sort()->values();

        return view('admin.motors.index', [
            'motors' => $motors,
            'merks' => $merks,
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Motor::class);

        return view('admin.motors.form', [
            'motor' => new Motor(['tahun' => (int) date('Y'), 'jarak_tempuh' => 0, 'status' => 'tersedia']),
            'isEdit' => false,
        ]);
    }

    public function store(StoreMotorRequest $request): RedirectResponse
    {
        Gate::authorize('create', Motor::class);

        $data = $request->validated();

        DB::transaction(function () use ($request, $data): void {
            if ($request->hasFile('foto_utama')) {
                $data['foto_utama'] = $this->imageService->storeAsWebp($request->file('foto_utama'), 'motors');
            }

            $motor = Motor::create($data);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photoFile) {
                    $photoPath = $this->imageService->storeAsWebp($photoFile, 'motors/photos');
                    MotorPhoto::create([
                        'motor_id' => $motor->id,
                        'foto_path' => $photoPath,
                        'caption' => 'Foto '.($index + 1),
                    ]);
                }
            }
        });

        return redirect()
            ->route('admin.motors.index')
            ->with('status', 'Unit motor baru berhasil ditambahkan ke inventori.');
    }

    public function edit(Motor $motor): View
    {
        Gate::authorize('update', $motor);
        $motor->load('photos');

        return view('admin.motors.form', [
            'motor' => $motor,
            'isEdit' => true,
        ]);
    }

    public function update(UpdateMotorRequest $request, Motor $motor): RedirectResponse
    {
        Gate::authorize('update', $motor);
        $data = $request->validated();

        if ($motor->salesTransaction()->exists() && isset($data['status']) && $data['status'] !== 'terjual') {
            return back()
                ->withInput()
                ->with('error', 'Status unit yang sudah tercatat terjual tidak dapat diubah kembali.');
        }

        $oldFotoUtama = null;

        DB::transaction(function () use ($request, $motor, $data, &$oldFotoUtama): void {
            if ($request->hasFile('foto_utama')) {
                $oldFotoUtama = $motor->foto_utama;
                $data['foto_utama'] = $this->imageService->storeAsWebp($request->file('foto_utama'), 'motors');
            }

            $motor->update($data);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photoFile) {
                    $photoPath = $this->imageService->storeAsWebp($photoFile, 'motors/photos');
                    MotorPhoto::create([
                        'motor_id' => $motor->id,
                        'foto_path' => $photoPath,
                        'caption' => 'Foto '.($index + 1),
                    ]);
                }
            }
        });

        if ($oldFotoUtama && Storage::disk('public')->exists($oldFotoUtama)) {
            Storage::disk('public')->delete($oldFotoUtama);
        }

        return redirect()
            ->route('admin.motors.index')
            ->with('status', "Data unit {$motor->nama_motor} berhasil diperbarui.");
    }

    public function toggleStatus(Motor $motor): RedirectResponse
    {
        Gate::authorize('updateBookingStatus', $motor);

        $nextStatus = $motor->status === 'tersedia' ? 'booking' : 'tersedia';
        $motor->update(['status' => $nextStatus]);

        return back()->with('status', "Status {$motor->nama_motor} diperbarui menjadi {$nextStatus}.");
    }

    public function destroy(Motor $motor): RedirectResponse
    {
        Gate::authorize('delete', $motor);

        if ($motor->salesTransaction()->exists()) {
            return back()->with('error', 'Unit motor yang sudah memiliki transaksi penjualan tidak dapat dihapus.');
        }

        $motor->load('photos');
        $pathsToDelete = array_filter([
            $motor->foto_utama,
            ...$motor->photos->pluck('foto_path')->all(),
        ]);

        DB::transaction(function () use ($motor): void {
            $motor->photos()->delete();
            $motor->delete();
        });

        foreach ($pathsToDelete as $path) {
            if (Storage::disk('public')->exists($path)) {
                Storage::disk('public')->delete($path);
            }
        }

        return redirect()
            ->route('admin.motors.index')
            ->with('status', 'Unit motor berhasil dihapus dari inventori.');
    }
}
