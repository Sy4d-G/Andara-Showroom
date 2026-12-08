<?php

namespace App\Models;

use App\Support\SqlLike;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Motor extends Model
{
    use HasFactory;

    private const MATIC_STANDIN_PHOTOS = [
        '/images/motorcycles/photo-f44715247-960.jpg',
        '/images/motorcycles/photo-f105187321-960.jpg',
        '/images/motorcycles/photo-f130098625-500.jpg',
        '/images/motorcycles/photo-f13967336-960.jpg',
    ];

    private const SPORT_STANDIN_PHOTOS = [
        '/images/motorcycles/photo-f152528080-960.jpg',
    ];

    private const MANUAL_STANDIN_PHOTOS = [
        '/images/motorcycles/photo-f193629767-960.jpg',
    ];

    protected $fillable = [
        'nama_motor',
        'merk',
        'tipe_motor',
        'tahun',
        'harga_beli',
        'harga_jual',
        'kondisi',
        'jarak_tempuh',
        'surat_surat',
        'pajak',
        'garansi',
        'status',
        'foto_utama',
        'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'harga_beli' => 'integer',
            'harga_jual' => 'integer',
            'jarak_tempuh' => 'integer',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(MotorPhoto::class);
    }

    public function salesTransaction(): HasOne
    {
        return $this->hasOne(SalesTransaction::class);
    }

    /**
     * Get the fallback stand-in motorcycle photo path matching the unit type.
     */
    public function standinPhotoUrl(): string
    {
        $rawTipe = strtolower((string) $this->tipe_motor);

        $pool = self::MATIC_STANDIN_PHOTOS;
        if (str_contains($rawTipe, 'sport')) {
            $pool = self::SPORT_STANDIN_PHOTOS;
        } elseif (str_contains($rawTipe, 'trail') || str_contains($rawTipe, 'bebek')) {
            $pool = self::MANUAL_STANDIN_PHOTOS;
        }

        $index = abs((int) ($this->id ?? 0)) % count($pool);

        return asset(ltrim($pool[$index], '/'));
    }

    /**
     * Get the primary photo URL or fallback stand-in photo URL.
     */
    public function photoUrl(): string
    {
        if ($this->foto_utama) {
            return asset('storage/'.ltrim((string) $this->foto_utama, '/'));
        }

        return $this->standinPhotoUrl();
    }

    /**
     * Calculate potential profit margin for internal admin/owner views.
     */
    public function potensiKeuntungan(): int
    {
        return (int) $this->harga_jual - (int) $this->harga_beli;
    }

    /**
     * Build a pre-filled WhatsApp inquiry link for this motor.
     */
    public function whatsappUrl(?ShowroomSetting $setting = null): string
    {
        $resolvedSetting = $setting ?? ShowroomSetting::current();
        $cleanWa = $resolvedSetting->formattedWhatsapp();

        $template = $resolvedSetting->template_pesan_wa
            ?: 'Halo Andara Motor, saya tertarik dengan motor :nama (:tahun) seharga :harga. Apakah unit masih tersedia?';

        $hargaFormatted = 'Rp '.number_format((int) $this->harga_jual, 0, ',', '.');
        $message = str_replace(
            [':nama', ':tahun', ':harga', ':id'],
            [(string) $this->nama_motor, (string) $this->tahun, $hargaFormatted, (string) $this->id],
            $template
        );

        return 'https://wa.me/'.$cleanWa.'?text='.urlencode($message);
    }

    /**
     * Apply catalog/inventory filters and safe sorting to a Motor query.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters, ?string $defaultStatus = null): Builder
    {
        $status = trim((string) ($filters['status'] ?? ''));
        if ($status !== '') {
            if ($status !== 'all' && in_array($status, ['tersedia', 'booking', 'terjual'], true)) {
                $query->where('status', $status);
            }
        } elseif ($defaultStatus !== null) {
            $query->where('status', $defaultStatus);
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $sub) use ($search): void {
                SqlLike::applyContains($sub, 'nama_motor', $search);
                SqlLike::applyContains($sub, 'merk', $search, 'or');
                SqlLike::applyContains($sub, 'tipe_motor', $search, 'or');
            });
        }

        $merk = trim((string) ($filters['merk'] ?? ''));
        if ($merk !== '') {
            $query->where('merk', $merk);
        }

        $tipe = trim((string) ($filters['tipe_motor'] ?? ''));
        if ($tipe !== '') {
            if (strcasecmp($tipe, 'Sport') === 0) {
                $query->whereIn('tipe_motor', ['Sport', 'Bebek Sport']);
            } else {
                $query->where('tipe_motor', $tipe);
            }
        }

        if (isset($filters['tahun_min']) && $filters['tahun_min'] !== '' && $filters['tahun_min'] !== null) {
            $query->where('tahun', '>=', (int) $filters['tahun_min']);
        }
        if (isset($filters['tahun_max']) && $filters['tahun_max'] !== '' && $filters['tahun_max'] !== null) {
            $query->where('tahun', '<=', (int) $filters['tahun_max']);
        }
        if (isset($filters['harga_min']) && $filters['harga_min'] !== '' && $filters['harga_min'] !== null) {
            $query->where('harga_jual', '>=', (int) $filters['harga_min']);
        }
        if (isset($filters['harga_max']) && $filters['harga_max'] !== '' && $filters['harga_max'] !== null) {
            $query->where('harga_jual', '<=', (int) $filters['harga_max']);
        }

        $sortBy = (string) ($filters['sort_by'] ?? 'created_at');
        $sortOrder = strtolower((string) ($filters['sort_order'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        if (! empty($filters['sort']) && str_contains((string) $filters['sort'], ':')) {
            [$parsedBy, $parsedOrder] = explode(':', (string) $filters['sort'], 2);
            $sortBy = $parsedBy;
            $sortOrder = strtolower($parsedOrder) === 'asc' ? 'asc' : 'desc';
        }

        $allowedSorts = ['harga_beli', 'harga_jual', 'tahun', 'jarak_tempuh', 'created_at', 'status', 'nama_motor'];
        if (! in_array($sortBy, $allowedSorts, true)) {
            $sortBy = 'created_at';
        }

        return $query->orderBy($sortBy, $sortOrder)->orderByDesc('id');
    }
}
