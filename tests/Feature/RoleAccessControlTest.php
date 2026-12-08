<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_all_protected_role_routes(): void
    {
        foreach ([
            '/admin/dashboard',
            '/admin/pengguna',
            '/admin/motor',
            '/admin/pengaturan',
            '/kasir/dashboard',
            '/kasir/transaksi',
            '/kasir/motor',
            '/owner/dashboard',
            '/owner/laporan',
            '/owner/transaksi',
            '/owner/motor',
            '/profil',
        ] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_three_roles_cannot_open_other_role_routes_by_typing_url_directly(): void
    {
        $admin = User::factory()->admin()->create();
        $kasir = User::factory()->kasir()->create();
        $owner = User::factory()->owner()->create();

        $motor = Motor::create([
            'nama_motor' => 'Honda Beat',
            'merk' => 'Honda',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 13000000,
            'harga_jual' => 16000000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 5000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'terjual',
        ]);

        $tx = SalesTransaction::create([
            'kode_transaksi' => 'TRX-20261208-ABC123',
            'motor_id' => $motor->id,
            'recorded_by' => $kasir->id,
            'nama_pembeli' => 'Adi',
            'no_telepon_pembeli' => '08123',
            'tanggal_transaksi' => '2026-12-08',
            'harga_beli' => 13000000,
            'harga_jual' => 16000000,
            'keuntungan' => 3000000,
            'metode_pembayaran' => 'Cash',
        ]);

        // Admin owns /admin/* but receives 403 on /kasir/* and /owner/*
        $this->actingAs($admin)->get('/admin/dashboard')->assertOk();
        $this->actingAs($admin)->get('/admin/pengguna')->assertOk();
        $this->actingAs($admin)->get('/kasir/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/kasir/transaksi')->assertForbidden();
        $this->actingAs($admin)->get('/owner/dashboard')->assertForbidden();
        $this->actingAs($admin)->get('/owner/laporan')->assertForbidden();

        // Kasir owns /kasir/* but receives 403 on /admin/* and /owner/*
        $this->actingAs($kasir)->get('/kasir/dashboard')->assertOk();
        $this->actingAs($kasir)->get('/kasir/transaksi')->assertOk();
        $this->actingAs($kasir)->get('/kasir/transaksi/'.$tx->id)->assertOk();
        $this->actingAs($kasir)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($kasir)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($kasir)->get('/admin/pengaturan')->assertForbidden();
        $this->actingAs($kasir)->get('/owner/dashboard')->assertForbidden();
        $this->actingAs($kasir)->get('/owner/laporan')->assertForbidden();

        // Owner owns /owner/* but receives 403 on /admin/* and /kasir/*
        $this->actingAs($owner)->get('/owner/dashboard')->assertOk();
        $this->actingAs($owner)->get('/owner/laporan')->assertOk();
        $this->actingAs($owner)->get('/owner/transaksi/'.$tx->id)->assertOk();
        $this->actingAs($owner)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($owner)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($owner)->get('/kasir/dashboard')->assertForbidden();
        $this->actingAs($owner)->get('/kasir/transaksi/create')->assertForbidden();
    }

    public function test_user_deactivated_mid_session_is_logged_out_on_next_request(): void
    {
        $kasir = User::factory()->kasir()->create(['is_active' => true]);

        $this->actingAs($kasir)->get('/kasir/dashboard')->assertOk();

        $kasir->update(['is_active' => false]);

        $this->actingAs($kasir)->get('/kasir/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }
}
