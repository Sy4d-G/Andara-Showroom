<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\SalesTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMotorApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Admin Andara',
            'username' => 'admin',
            'email' => 'admin@andaramotor.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $this->token = $this->admin->createToken('admin-token')->plainTextToken;
    }

    private function authHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ];
    }

    public function test_admin_motor_endpoints_require_authentication(): void
    {
        $this->getJson('/api/admin/motor')->assertStatus(401);
        $this->postJson('/api/admin/motor', [])->assertStatus(401);
    }

    public function test_admin_can_view_all_motors_with_financial_data(): void
    {
        Motor::create([
            'nama_motor' => 'Honda Beat Deluxe',
            'merk' => 'Honda',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 14000000,
            'harga_jual' => 16500000,
            'kondisi' => 'Mulus like new',
            'jarak_tempuh' => 8000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'garansi' => 'Garansi Mesin',
            'status' => 'tersedia',
        ]);

        $response = $this->withHeaders($this->authHeaders())
            ->getJson('/api/admin/motor');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.harga_beli', 14000000)
            ->assertJsonPath('data.0.potensi_keuntungan', 2500000);
    }

    public function test_admin_can_create_new_motor_with_photo_uploads(): void
    {
        $fileUtama = UploadedFile::fake()->image('beat.jpg');
        $fileGaleri1 = UploadedFile::fake()->image('beat-side.jpg');

        $response = $this->withHeaders($this->authHeaders())
            ->postJson('/api/admin/motor', [
                'nama_motor' => 'Yamaha Fazzio Hybrid',
                'merk' => 'Yamaha',
                'tipe_motor' => 'Matic',
                'tahun' => 2023,
                'harga_beli' => 17000000,
                'harga_jual' => 20000000,
                'kondisi' => 'Sangat istimewa, body mulus',
                'jarak_tempuh' => 6500,
                'surat_surat' => 'Lengkap BPKB + STNK + Faktur',
                'pajak' => 'Panjang sampai 2027',
                'garansi' => 'Garansi 1 Bulan',
                'status' => 'tersedia',
                'deskripsi' => 'Warna neo cyan terawat sekali',
                'foto_utama' => $fileUtama,
                'photos' => [$fileGaleri1],
            ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_motor', 'Yamaha Fazzio Hybrid')
            ->assertJsonPath('data.harga_beli', 17000000);

        $this->assertDatabaseHas('motors', [
            'nama_motor' => 'Yamaha Fazzio Hybrid',
            'harga_beli' => 17000000,
        ]);

        $motor = Motor::where('nama_motor', 'Yamaha Fazzio Hybrid')->first();
        $this->assertNotNull($motor->foto_utama);
        $this->assertStringEndsWith('.webp', $motor->foto_utama);
        Storage::disk('public')->assertExists($motor->foto_utama);
        $this->assertCount(1, $motor->photos);
        $this->assertStringEndsWith('.webp', $motor->photos->first()->foto_path);
        Storage::disk('public')->assertExists($motor->photos->first()->foto_path);
    }

    public function test_admin_can_update_motor(): void
    {
        $motor = Motor::create([
            'nama_motor' => 'Suzuki Satria F150',
            'merk' => 'Suzuki',
            'tipe_motor' => 'Bebek Sport',
            'tahun' => 2021,
            'harga_beli' => 13000000,
            'harga_jual' => 15500000,
            'kondisi' => 'Mesin jos',
            'jarak_tempuh' => 22000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
        ]);

        $response = $this->withHeaders($this->authHeaders())
            ->putJson('/api/admin/motor/'.$motor->id, [
                'nama_motor' => 'Suzuki Satria F150 Facelift',
                'harga_jual' => 16000000,
                'status' => 'booking',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.nama_motor', 'Suzuki Satria F150 Facelift')
            ->assertJsonPath('data.harga_jual', 16000000)
            ->assertJsonPath('data.status', 'booking');

        $this->assertDatabaseHas('motors', [
            'id' => $motor->id,
            'nama_motor' => 'Suzuki Satria F150 Facelift',
            'harga_jual' => 16000000,
            'status' => 'booking',
        ]);
    }

    public function test_admin_can_delete_motor(): void
    {
        $motor = Motor::create([
            'nama_motor' => 'Vespa Sprint 150 i-Get',
            'merk' => 'Vespa',
            'tipe_motor' => 'Matic',
            'tahun' => 2022,
            'harga_beli' => 42000000,
            'harga_jual' => 47000000,
            'kondisi' => 'Mulus kolektor',
            'jarak_tempuh' => 5000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
        ]);

        $response = $this->withHeaders($this->authHeaders())
            ->deleteJson('/api/admin/motor/'.$motor->id);

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertDatabaseMissing('motors', [
            'id' => $motor->id,
        ]);
    }

    public function test_deleting_sold_motor_with_transaction_returns_409_and_preserves_files(): void
    {
        $fotoUtama = UploadedFile::fake()->image('sold-motor.jpg')->store('motors', 'public');

        $motor = Motor::create([
            'nama_motor' => 'Honda CBR 150R',
            'merk' => 'Honda',
            'tipe_motor' => 'Sport',
            'tahun' => 2022,
            'harga_beli' => 25000000,
            'harga_jual' => 29000000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 7000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'terjual',
            'foto_utama' => $fotoUtama,
        ]);

        SalesTransaction::create([
            'kode_transaksi' => 'TRX-20261207-LOCK',
            'motor_id' => $motor->id,
            'nama_pembeli' => 'Budi',
            'no_telepon_pembeli' => '081200001111',
            'tanggal_transaksi' => '2026-12-07',
            'harga_beli' => 25000000,
            'harga_jual' => 29000000,
            'keuntungan' => 4000000,
            'metode_pembayaran' => 'Cash',
        ]);

        $response = $this->withHeaders($this->authHeaders())
            ->deleteJson('/api/admin/motor/'.$motor->id);

        $response->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertDatabaseHas('motors', ['id' => $motor->id]);
        Storage::disk('public')->assertExists($fotoUtama);
    }

    public function test_non_admin_role_is_forbidden_from_admin_endpoints(): void
    {
        $staff = User::create([
            'name' => 'Staff Gudang',
            'username' => 'staff',
            'email' => 'staff@andaramotor.com',
            'password' => bcrypt('Secret123'),
            'role' => 'staff',
        ]);

        $staffToken = $staff->createToken('staff-token')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$staffToken)
            ->getJson('/api/admin/motor')
            ->assertStatus(403);
    }

    public function test_uploaded_jpeg_and_png_photos_are_compressed_and_resized_to_webp(): void
    {
        $fotoUtama = UploadedFile::fake()->image('hero.jpg', 2000, 1500);
        $fotoGaleri = UploadedFile::fake()->image('detail.png', 1800, 1200);

        $response = $this->withHeaders($this->authHeaders())
            ->post('/api/admin/motor', [
                'nama_motor' => 'Honda CBR 250RR',
                'merk' => 'Honda',
                'tipe_motor' => 'Sport',
                'tahun' => 2023,
                'harga_beli' => 48000000,
                'harga_jual' => 54000000,
                'kondisi' => 'Mulus 99%',
                'jarak_tempuh' => 4500,
                'surat_surat' => 'Lengkap',
                'pajak' => 'Hidup',
                'status' => 'tersedia',
                'foto_utama' => $fotoUtama,
                'photos' => [$fotoGaleri],
            ]);

        $response->assertStatus(201);

        $motor = Motor::where('nama_motor', 'Honda CBR 250RR')->firstOrFail();
        $this->assertStringEndsWith('.webp', $motor->foto_utama);
        Storage::disk('public')->assertExists($motor->foto_utama);

        $mainInfo = getimagesizefromstring(Storage::disk('public')->get($motor->foto_utama));
        $this->assertSame(IMAGETYPE_WEBP, $mainInfo[2]);
        $this->assertSame(1600, $mainInfo[0]);
        $this->assertSame(1200, $mainInfo[1]);

        $galleryPath = $motor->photos->firstOrFail()->foto_path;
        $this->assertStringEndsWith('.webp', $galleryPath);
        Storage::disk('public')->assertExists($galleryPath);

        $galleryInfo = getimagesizefromstring(Storage::disk('public')->get($galleryPath));
        $this->assertSame(IMAGETYPE_WEBP, $galleryInfo[2]);
        $this->assertSame(1600, $galleryInfo[0]);
        $this->assertSame(1067, $galleryInfo[1]);
    }

    public function test_updating_motor_foto_utama_converts_new_photo_to_webp_and_deletes_old_file(): void
    {
        $oldPath = UploadedFile::fake()->image('old-foto.jpg', 800, 600)->store('motors', 'public');

        $motor = Motor::create([
            'nama_motor' => 'Yamaha R15 V4',
            'merk' => 'Yamaha',
            'tipe_motor' => 'Sport',
            'tahun' => 2023,
            'harga_beli' => 30000000,
            'harga_jual' => 34500000,
            'kondisi' => 'Istimewa',
            'jarak_tempuh' => 6000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
            'foto_utama' => $oldPath,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        $newPng = UploadedFile::fake()->image('new-foto.png', 1000, 800);

        $response = $this->withHeaders($this->authHeaders())
            ->post('/api/admin/motor/'.$motor->id, [
                'foto_utama' => $newPng,
            ]);

        $response->assertStatus(200);

        $motor->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        $this->assertStringEndsWith('.webp', $motor->foto_utama);
        Storage::disk('public')->assertExists($motor->foto_utama);

        $updatedInfo = getimagesizefromstring(Storage::disk('public')->get($motor->foto_utama));
        $this->assertSame(IMAGETYPE_WEBP, $updatedInfo[2]);
        $this->assertSame(1000, $updatedInfo[0]);
        $this->assertSame(800, $updatedInfo[1]);
    }
}
