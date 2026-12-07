<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMotorRequest;
use App\Http\Requests\UpdateMotorRequest;
use App\Http\Resources\AdminMotorResource;
use App\Models\Motor;
use App\Models\MotorPhoto;
use App\Services\MotorImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminMotorController extends Controller
{
    public function __construct(private readonly MotorImageService $imageService) {}

    /**
     * List all motors for admin management.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:tersedia,booking,terjual'],
            'search' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
            'sort_by' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'string', 'max:10'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Motor::with('photos');

        // Status filter
        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        // Search keyword
        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_motor', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('tipe_motor', 'like', "%{$search}%");
            });
        }

        // Merk filter
        if (! empty($validated['merk'])) {
            $query->where('merk', $validated['merk']);
        }

        // Sorting
        $sortBy = $validated['sort_by'] ?? 'created_at';
        $allowedSorts = ['harga_beli', 'harga_jual', 'tahun', 'created_at', 'status', 'nama_motor'];
        if (! in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }
        $sortOrder = strtolower($validated['sort_order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = max(1, min((int) ($validated['per_page'] ?? 15), 100));
        $motors = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => AdminMotorResource::collection($motors->items()),
            'meta' => [
                'current_page' => $motors->currentPage(),
                'last_page' => $motors->lastPage(),
                'per_page' => $motors->perPage(),
                'total' => $motors->total(),
            ],
        ]);
    }

    /**
     * Store a newly created motor in storage.
     */
    public function store(StoreMotorRequest $request): JsonResponse
    {
        $data = $request->validated();

        $motor = DB::transaction(function () use ($request, $data) {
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

            return $motor->load('photos');
        });

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil ditambahkan.',
            'data' => new AdminMotorResource($motor),
        ], 201);
    }

    /**
     * Display the specified motor.
     */
    public function show(int $id): JsonResponse
    {
        $motor = Motor::with(['photos', 'salesTransaction'])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new AdminMotorResource($motor),
        ]);
    }

    /**
     * Update the specified motor in storage.
     */
    public function update(UpdateMotorRequest $request, int $id): JsonResponse
    {
        $motor = Motor::with('photos')->findOrFail($id);
        $data = $request->validated();

        if ($motor->salesTransaction()->exists() && $request->filled('status') && $request->input('status') !== 'terjual') {
            return response()->json([
                'success' => false,
                'message' => 'Status unit yang sudah tercatat terjual tidak dapat diubah kembali.',
            ], 422);
        }

        $oldFotoUtama = null;

        $updatedMotor = DB::transaction(function () use ($request, $motor, $data, &$oldFotoUtama) {
            if ($request->hasFile('foto_utama')) {
                $oldFotoUtama = $motor->foto_utama;
                $data['foto_utama'] = $this->imageService->storeAsWebp($request->file('foto_utama'), 'motors');
            }

            $motor->update($data);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $photoFile) {
                    $photoPath = $this->imageService->storeAsWebp($photoFile, 'motors/photos');
                    MotorPhoto::create([
                        'motor_id' => $motor->id,
                        'foto_path' => $photoPath,
                        'caption' => null,
                    ]);
                }
            }

            return $motor->fresh(['photos', 'salesTransaction']);
        });

        if ($oldFotoUtama && Storage::disk('public')->exists($oldFotoUtama)) {
            Storage::disk('public')->delete($oldFotoUtama);
        }

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil diperbarui.',
            'data' => new AdminMotorResource($updatedMotor),
        ]);
    }

    /**
     * Remove the specified motor from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $motor = Motor::with('photos')->findOrFail($id);

        if ($motor->salesTransaction()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Unit motor tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi penjualan.',
            ], 409);
        }

        $filesToDelete = array_values(array_filter([
            $motor->foto_utama,
            ...$motor->photos->pluck('foto_path')->all(),
        ]));

        DB::transaction(function () use ($motor) {
            $motor->photos()->delete();
            $motor->delete();
        });

        foreach ($filesToDelete as $filePath) {
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Data motor berhasil dihapus.',
        ]);
    }
}
