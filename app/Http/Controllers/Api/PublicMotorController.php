<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicMotorDetailResource;
use App\Http\Resources\PublicMotorResource;
use App\Models\Motor;
use App\Models\ShowroomSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicMotorController extends Controller
{
    /**
     * Get list of motors for public catalog.
     */
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:tersedia,booking,terjual,all'],
            'search' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
            'tipe_motor' => ['nullable', 'string', 'max:100'],
            'tahun_min' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'tahun_max' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0'],
            'sort_by' => ['nullable', 'string', 'max:50'],
            'sort_order' => ['nullable', 'string', 'max:10'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:50'],
        ]);

        $query = Motor::query();

        // Default to 'tersedia' unless explicit filter is provided
        if (! empty($validated['status'])) {
            if ($validated['status'] !== 'all') {
                $query->where('status', $validated['status']);
            }
        } else {
            $query->where('status', 'tersedia');
        }

        // Search keyword (exclude 'kondisi' so marketing words like "sporty" do not pollute category searches)
        if (! empty($validated['search'])) {
            $search = $validated['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_motor', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('tipe_motor', 'like', "%{$search}%");
            });
        }

        // Filter by Merk
        if (! empty($validated['merk'])) {
            $query->where('merk', $validated['merk']);
        }

        // Filter by Tipe Motor (merge Bebek Sport into Sport)
        if (! empty($validated['tipe_motor'])) {
            if (strcasecmp($validated['tipe_motor'], 'Sport') === 0) {
                $query->whereIn('tipe_motor', ['Sport', 'Bebek Sport']);
            } else {
                $query->where('tipe_motor', $validated['tipe_motor']);
            }
        }

        // Filter by Year range
        if (isset($validated['tahun_min'])) {
            $query->where('tahun', '>=', (int) $validated['tahun_min']);
        }
        if (isset($validated['tahun_max'])) {
            $query->where('tahun', '<=', (int) $validated['tahun_max']);
        }

        // Filter by Price range
        if (isset($validated['harga_min'])) {
            $query->where('harga_jual', '>=', (int) $validated['harga_min']);
        }
        if (isset($validated['harga_max'])) {
            $query->where('harga_jual', '<=', (int) $validated['harga_max']);
        }

        // Sorting
        $sortBy = $validated['sort_by'] ?? 'created_at';
        $allowedSorts = ['harga_jual', 'tahun', 'jarak_tempuh', 'created_at', 'nama_motor'];
        if (! in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }
        $sortOrder = strtolower($validated['sort_order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $query->orderBy($sortBy, $sortOrder);

        $perPage = max(1, min((int) ($validated['per_page'] ?? 12), 50));
        $motors = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => PublicMotorResource::collection($motors->items()),
            'meta' => [
                'current_page' => $motors->currentPage(),
                'last_page' => $motors->lastPage(),
                'per_page' => $motors->perPage(),
                'total' => $motors->total(),
            ],
        ]);
    }

    /**
     * Get detail of a specific motor.
     */
    public function show(int $id): JsonResponse
    {
        $motor = Motor::with('photos')->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => new PublicMotorDetailResource($motor),
        ]);
    }

    /**
     * Get metadata for catalog filter controls.
     */
    public function filterMeta(): JsonResponse
    {
        $merks = Motor::query()->distinct()->pluck('merk')->sort()->values();
        $tipeMotors = Motor::query()->distinct()->pluck('tipe_motor')
            ->map(fn ($t) => strcasecmp((string) $t, 'Bebek Sport') === 0 ? 'Sport' : $t)
            ->unique()
            ->sort()
            ->values();

        $tahunMin = (int) (Motor::query()->min('tahun') ?? 2015);
        $tahunMax = (int) (Motor::query()->max('tahun') ?? date('Y'));
        $hargaMin = (int) (Motor::query()->min('harga_jual') ?? 0);
        $hargaMax = (int) (Motor::query()->max('harga_jual') ?? 0);

        return response()->json([
            'success' => true,
            'data' => [
                'merks' => $merks,
                'tipe_motors' => $tipeMotors,
                'tahun_min' => $tahunMin,
                'tahun_max' => $tahunMax,
                'harga_min' => $hargaMin,
                'harga_max' => $hargaMax,
            ],
        ]);
    }

    /**
     * Get showroom contact and profile information.
     */
    public function kontak(): JsonResponse
    {
        $setting = ShowroomSetting::first();

        return response()->json([
            'success' => true,
            'data' => [
                'nama_showroom' => $setting?->nama_showroom ?? 'Andara Motor',
                'tagline' => $setting?->tagline ?? 'Showroom Motor Bekas Berkualitas & Transparan',
                'no_whatsapp' => $setting?->no_whatsapp ?? '6282298213826',
                'alamat' => $setting?->alamat ?? 'Andara Motor, RT 01/RW 04, Desa Pancawati, Kecamatan Klari, Kabupaten Karawang, Jawa Barat 41371 (seberang pintu masuk Puri Kosambi)',
                'jam_operasional' => $setting?->jam_operasional ?? 'Buka Setiap Hari: 08:00-18:00 WIB, Kecuali Hari Libur Nasional',
                'maps_embed_url' => $setting?->maps_embed_url,
                'instagram_url' => $setting?->instagram_url,
                'facebook_url' => $setting?->facebook_url,
                'tiktok_url' => $setting?->tiktok_url,
                'template_pesan_wa' => $setting?->template_pesan_wa,
            ],
        ]);
    }
}
