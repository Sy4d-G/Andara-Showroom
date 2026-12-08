<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_each_role_sees_its_dedicated_dashboard_content(): void
    {
        $admin = User::factory()->admin()->create();
        $kasir = User::factory()->kasir()->create();
        $owner = User::factory()->owner()->create();

        $motor = Motor::create([
            'nama_motor' => 'Honda PCX 160 ABS',
            'merk' => 'Honda',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 27000000,
            'harga_jual' => 32000000,
            'kondisi' => 'Istimewa',
            'jarak_tempuh' => 6000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'terjual',
        ]);

        SalesTransaction::create([
            'kode_transaksi' => 'TRX-20261208-OWN1',
            'motor_id' => $motor->id,
            'recorded_by' => $kasir->id,
            'nama_pembeli' => 'Hendra',
            'no_telepon_pembeli' => '0812999888',
            'tanggal_transaksi' => now()->toDateString(),
            'harga_beli' => 27000000,
            'harga_jual' => 32000000,
            'keuntungan' => 5000000,
            'metode_pembayaran' => 'Cash',
        ]);

        // Admin dashboard highlights user management & master inventory
        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Administrator')
            ->assertSee('Total Pengguna Sistem')
            ->assertSee('Sebaran Peran');

        // Kasir dashboard highlights operational daily sales WITHOUT capital or net profit
        $this->actingAs($kasir)
            ->get('/kasir/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Kasir Penjualan')
            ->assertSee('Transaksi Hari Ini')
            ->assertSee('32.000.000')
            ->assertDontSee('27.000.000')
            ->assertDontSee('5.000.000');

        // Owner dashboard highlights executive net profit & capital
        $this->actingAs($owner)
            ->get('/owner/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Finansial Owner')
            ->assertSee('Total Keuntungan Bersih')
            ->assertSee('5.000.000')
            ->assertSee('27.000.000');
    }

    public function test_owner_can_view_financial_report_and_export_excel(): void
    {
        $owner = User::factory()->owner()->create();
        $kasir = User::factory()->kasir()->create();

        $motor = Motor::create([
            'nama_motor' => 'Kawasaki Ninja 250',
            'merk' => 'Kawasaki',
            'tipe_motor' => 'Sport',
            'tahun' => 2022,
            'harga_beli' => 42000000,
            'harga_jual' => 48000000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 7000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'terjual',
        ]);

        SalesTransaction::create([
            'kode_transaksi' => 'TRX-20261208-RPT1',
            'motor_id' => $motor->id,
            'recorded_by' => $kasir->id,
            'nama_pembeli' => 'Bambang',
            'no_telepon_pembeli' => '0813555666',
            'tanggal_transaksi' => '2026-12-08',
            'harga_beli' => 42000000,
            'harga_jual' => 48000000,
            'keuntungan' => 6000000,
            'metode_pembayaran' => 'Transfer Bank',
        ]);

        $this->actingAs($owner)
            ->get('/owner/laporan?tanggal_mulai=2026-12-01&tanggal_selesai=2026-12-31')
            ->assertOk()
            ->assertSee('TRX-20261208-RPT1')
            ->assertSee('6.000.000');

        $response = $this->actingAs($owner)
            ->get('/owner/laporan/export-excel?tanggal_mulai=2026-12-01&tanggal_selesai=2026-12-31');

        $response->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $response->headers->get('content-type')
        );
    }
}
