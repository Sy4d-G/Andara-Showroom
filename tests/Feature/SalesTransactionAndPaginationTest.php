<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SalesTransactionAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    private function makeMotor(int $index, array $overrides = []): Motor
    {
        return Motor::create(array_merge([
            'nama_motor' => 'Motor Sample '.$index,
            'merk' => 'Honda',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 14000000,
            'harga_jual' => 17500000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 9000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
        ], $overrides));
    }

    public function test_kasir_records_sale_without_seeing_or_submitting_harga_beli_and_prevents_double_sale(): void
    {
        $kasir = User::factory()->kasir()->create();
        $owner = User::factory()->owner()->create();
        $motor = $this->makeMotor(1, ['harga_beli' => 14321000, 'harga_jual' => 18000000]);

        $this->actingAs($kasir)
            ->get('/kasir/transaksi/create')
            ->assertOk()
            ->assertSee('Motor Sample 1')
            ->assertDontSee('14321000')
            ->assertDontSee('14.321.000');

        // Even if harga_beli is injected in payload, server ignores it and uses motor's harga_beli
        $this->actingAs($kasir)
            ->post('/kasir/transaksi', [
                'motor_id' => $motor->id,
                'nama_pembeli' => 'Rizky Pratama',
                'no_telepon_pembeli' => '081234567890',
                'tanggal_transaksi' => now()->toDateString(),
                'harga_beli' => 1000000,
                'harga_jual' => 17821000,
                'metode_pembayaran' => 'Transfer Bank',
            ])
            ->assertRedirect();

        $tx = SalesTransaction::query()->firstOrFail();
        $this->assertSame(14321000, $tx->harga_beli);
        $this->assertSame(17821000, $tx->harga_jual);
        $this->assertSame(3500000, $tx->keuntungan);
        $this->assertSame($kasir->id, $tx->recorded_by);
        $this->assertSame('terjual', $motor->fresh()->status);

        // Kasir invoice never renders capital or net profit
        $this->actingAs($kasir)
            ->get('/kasir/transaksi/'.$tx->id)
            ->assertOk()
            ->assertSee('Rizky Pratama')
            ->assertSee('17.821.000')
            ->assertDontSee('14.321.000')
            ->assertDontSee('3.500.000');

        // Owner detail displays internal margin block
        $this->actingAs($owner)
            ->get('/owner/transaksi/'.$tx->id)
            ->assertOk()
            ->assertSee('14.321.000')
            ->assertSee('3.500.000');

        // Double sale must be rejected
        $this->actingAs($kasir)
            ->post('/kasir/transaksi', [
                'motor_id' => $motor->id,
                'nama_pembeli' => 'Pembeli Kedua',
                'no_telepon_pembeli' => '089999',
                'tanggal_transaksi' => now()->toDateString(),
                'harga_jual' => 18000000,
                'metode_pembayaran' => 'Cash',
            ])
            ->assertSessionHasErrors('motor_id');
    }

    public function test_transaction_list_supports_search_filters_safe_like_wildcards_and_pagination(): void
    {
        $kasir = User::factory()->kasir()->create();
        $owner = User::factory()->owner()->create();

        for ($i = 1; $i <= 12; $i++) {
            $motor = $this->makeMotor($i, ['status' => 'terjual']);
            SalesTransaction::create([
                'kode_transaksi' => sprintf('TRX-20261201-%03d', $i),
                'motor_id' => $motor->id,
                'recorded_by' => $kasir->id,
                'nama_pembeli' => $i === 1 ? 'Pembeli 100%_Promo' : 'Pembeli Ke '.$i,
                'no_telepon_pembeli' => '08120000'.$i,
                'tanggal_transaksi' => sprintf('2026-12-%02d', $i),
                'harga_beli' => 12000000,
                'harga_jual' => 15000000,
                'keuntungan' => 3000000,
                'metode_pembayaran' => $i % 2 === 0 ? 'Cash' : 'Kredit',
            ]);
        }

        // Page 1 (10 rows default) and Page 2 (remaining 2 rows) for Kasir
        $this->actingAs($kasir)
            ->get('/kasir/transaksi')
            ->assertOk()
            ->assertSee('TRX-20261201-012')
            ->assertDontSee('TRX-20261201-001')
            ->assertSee('Halaman 1 dari 2');

        $this->actingAs($kasir)
            ->get('/kasir/transaksi?page=2')
            ->assertOk()
            ->assertSee('TRX-20261201-002')
            ->assertSee('Halaman 2 dari 2');

        // Wildcard '%' in search must NOT match unrelated buyers
        $this->actingAs($kasir)
            ->get('/kasir/transaksi?search='.urlencode('100%_Promo'))
            ->assertOk()
            ->assertSee('TRX-20261201-001')
            ->assertDontSee('TRX-20261201-002');

        // Owner pagination retains query string filters across pages
        $this->actingAs($owner)
            ->get('/owner/transaksi?metode_pembayaran=Cash&per_page=5&page=2')
            ->assertOk()
            ->assertSee('Halaman 2 dari 2')
            ->assertSee('metode_pembayaran=Cash');
    }
}
