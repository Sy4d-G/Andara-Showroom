<?php

namespace App\Models;

use App\Support\SqlLike;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'motor_id',
        'recorded_by',
        'nama_pembeli',
        'no_telepon_pembeli',
        'alamat_pembeli',
        'tanggal_transaksi',
        'harga_beli',
        'harga_jual',
        'keuntungan',
        'metode_pembayaran',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_transaksi' => 'date:Y-m-d',
            'harga_beli' => 'integer',
            'harga_jual' => 'integer',
            'keuntungan' => 'integer',
        ];
    }

    public function motor(): BelongsTo
    {
        return $this->belongsTo(Motor::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Apply search, date range, year, and payment method filters safely.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (! empty($filters['tanggal_mulai'])) {
            $query->whereDate('tanggal_transaksi', '>=', (string) $filters['tanggal_mulai']);
        }
        if (! empty($filters['tanggal_selesai'])) {
            $query->whereDate('tanggal_transaksi', '<=', (string) $filters['tanggal_selesai']);
        }
        if (! empty($filters['tahun'])) {
            $query->whereYear('tanggal_transaksi', (int) $filters['tahun']);
        }
        if (! empty($filters['metode_pembayaran'])) {
            $query->where('metode_pembayaran', (string) $filters['metode_pembayaran']);
        }

        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $sub) use ($search): void {
                SqlLike::applyContains($sub, 'kode_transaksi', $search);
                SqlLike::applyContains($sub, 'nama_pembeli', $search, 'or');
                SqlLike::applyContains($sub, 'no_telepon_pembeli', $search, 'or');
                $sub->orWhereHas('motor', function (Builder $mq) use ($search): void {
                    SqlLike::applyContains($mq, 'nama_motor', $search);
                    SqlLike::applyContains($mq, 'merk', $search, 'or');
                });
            });
        }

        return $query;
    }
}
