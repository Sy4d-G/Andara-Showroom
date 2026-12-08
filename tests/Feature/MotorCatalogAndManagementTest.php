<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MotorCatalogAndManagementTest extends TestCase
{
    use RefreshDatabase;

    private function makeMotor(array $overrides = []): Motor
    {
        return Motor::create(array_merge([
            'nama_motor' => 'Honda Vario 160 ABS',
            'merk' => 'Honda',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 19000000,
            'harga_jual' => 23500000,
            'kondisi' => 'Mulus 98%',
            'jarak_tempuh' => 8500,
            'surat_surat' => 'Lengkap (BPKB, STNK)',
            'pajak' => 'Hidup',
            'garansi' => '1 Bulan',
            'status' => 'tersedia',
            'deskripsi' => 'Unit siap pakai.',
        ], $overrides));
    }

    public function test_public_catalog_and_detail_never_expose_harga_beli(): void
    {
        $motor = $this->makeMotor(['harga_beli' => 17654321, 'harga_jual' => 22000000]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Honda Vario 160 ABS')
            ->assertDontSee('17.654.321')
            ->assertDontSee('17654321');

        $this->get('/motor')
            ->assertOk()
            ->assertSee('Honda Vario 160 ABS')
            ->assertDontSee('17.654.321');

        $this->get('/motor/'.$motor->id)
            ->assertOk()
            ->assertSee('Honda Vario 160 ABS')
            ->assertSee('22.000.000')
            ->assertDontSee('17.654.321');
    }

    public function test_admin_can_create_motor_with_webp_upload_and_toggle_booking(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $image = UploadedFile::fake()->image('vario.png', 1000, 750);

        $this->actingAs($admin)
            ->post('/admin/motor', [
                'nama_motor' => 'Yamaha Aerox 155 Cyber',
                'merk' => 'Yamaha',
                'tipe_motor' => 'Matic',
                'tahun' => 2023,
                'harga_beli' => 21000000,
                'harga_jual' => 25500000,
                'kondisi' => 'Sangat mulus',
                'jarak_tempuh' => 5000,
                'surat_surat' => 'Lengkap',
                'pajak' => 'Hidup',
                'status' => 'tersedia',
                'foto_utama' => $image,
            ])
            ->assertRedirect('/admin/motor');

        $motor = Motor::query()->where('nama_motor', 'Yamaha Aerox 155 Cyber')->firstOrFail();
        $this->assertNotNull($motor->foto_utama);
        $this->assertStringEndsWith('.webp', (string) $motor->foto_utama);
        Storage::disk('public')->assertExists($motor->foto_utama);

        $this->actingAs($admin)
            ->patch('/admin/motor/'.$motor->id.'/status')
            ->assertRedirect();

        $this->assertSame('booking', $motor->fresh()->status);
    }

    public function test_kasir_can_toggle_booking_without_seeing_harga_beli_while_owner_sees_valuation(): void
    {
        $kasir = User::factory()->kasir()->create();
        $owner = User::factory()->owner()->create();
        $motor = $this->makeMotor(['harga_beli' => 17654321, 'harga_jual' => 23500000]);

        $this->actingAs($kasir)
            ->get('/kasir/motor')
            ->assertOk()
            ->assertSee('Honda Vario 160 ABS')
            ->assertDontSee('17.654.321')
            ->assertDontSee('17654321');

        $this->actingAs($kasir)
            ->patch('/kasir/motor/'.$motor->id.'/status')
            ->assertRedirect();

        $this->assertSame('booking', $motor->fresh()->status);

        $this->actingAs($owner)
            ->get('/owner/motor')
            ->assertOk()
            ->assertSee('17.654.321')
            ->assertSee('23.500.000');
    }
}
