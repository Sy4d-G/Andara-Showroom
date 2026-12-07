<?php

namespace Tests\Feature;

use App\Models\Motor;
use App\Models\MotorPhoto;
use App\Models\ShowroomSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicMotorApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        ShowroomSetting::create([
            'nama_showroom' => 'Andara Motor',
            'no_whatsapp' => '6281234567890',
            'alamat' => 'Jl. Andara Raya No. 88, Jakarta Selatan',
            'jam_operasional' => 'Senin - Sabtu 08:00 - 17:00 WIB',
            'template_pesan_wa' => 'Halo Andara Motor, saya tertarik dengan motor :nama (:tahun) dengan harga :harga. Apakah unit masih tersedia?',
        ]);

        $motor1 = Motor::create([
            'nama_motor' => 'Honda Vario 160 CBS',
            'merk' => 'Honda',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 18000000,
            'harga_jual' => 21500000,
            'kondisi' => 'Mulus 99%',
            'jarak_tempuh' => 12000,
            'surat_surat' => 'Lengkap (BPKB, STNK)',
            'pajak' => 'Hidup',
            'garansi' => 'Garansi 1 Bulan',
            'status' => 'tersedia',
            'foto_utama' => 'vario.jpg',
        ]);

        MotorPhoto::create([
            'motor_id' => $motor1->id,
            'foto_path' => 'vario-front.jpg',
            'caption' => 'Tampak Depan',
        ]);

        Motor::create([
            'nama_motor' => 'Yamaha Aerox 155 Connected',
            'merk' => 'Yamaha',
            'tipe_motor' => 'Matic',
            'tahun' => 2022,
            'harga_beli' => 21000000,
            'harga_jual' => 24500000,
            'kondisi' => 'Mesin halus',
            'jarak_tempuh' => 18000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'garansi' => 'Garansi 1 Bulan',
            'status' => 'tersedia',
            'foto_utama' => 'aerox.jpg',
        ]);

        Motor::create([
            'nama_motor' => 'Kawasaki KLX 150 BF',
            'merk' => 'Kawasaki',
            'tipe_motor' => 'Trail',
            'tahun' => 2020,
            'harga_beli' => 24000000,
            'harga_jual' => 28000000,
            'kondisi' => 'Siap trabas',
            'jarak_tempuh' => 25000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Mati 1 tahun',
            'garansi' => 'Garansi Showroom',
            'status' => 'terjual',
            'foto_utama' => 'klx.jpg',
        ]);
    }

    public function test_get_catalog_returns_only_available_motors_by_default_without_harga_beli(): void
    {
        $response = $this->getJson('/api/motor');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(2, 'data'); // 2 available, 1 sold

        $data = $response->json('data');
        foreach ($data as $item) {
            $this->assertArrayNotHasKey('harga_beli', $item, 'Financial data harga_beli must never leak to public!');
            $this->assertArrayHasKey('harga_jual', $item);
            $this->assertArrayHasKey('nama_motor', $item);
        }
    }

    public function test_filter_catalog_by_search_keyword(): void
    {
        $response = $this->getJson('/api/motor?search=Aerox');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_motor', 'Yamaha Aerox 155 Connected');
    }

    public function test_filter_catalog_by_merk_and_price_range(): void
    {
        $response = $this->getJson('/api/motor?merk=Honda&harga_max=22000000');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_motor', 'Honda Vario 160 CBS');
    }

    public function test_get_motor_detail_returns_complete_info_and_whatsapp_link_without_harga_beli(): void
    {
        $motor = Motor::where('nama_motor', 'Honda Vario 160 CBS')->firstOrFail();

        $response = $this->getJson('/api/motor/'.$motor->id);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.id', $motor->id)
            ->assertJsonPath('data.nama_motor', 'Honda Vario 160 CBS')
            ->assertJsonCount(1, 'data.photos');

        $detail = $response->json('data');
        $this->assertArrayNotHasKey('harga_beli', $detail, 'harga_beli must never appear in public detail');
        $this->assertArrayHasKey('whatsapp_url', $detail);
        $this->assertStringContainsString('wa.me/6281234567890', $detail['whatsapp_url']);
        $this->assertStringContainsString(urlencode('Honda Vario 160 CBS'), $detail['whatsapp_url']);
    }

    public function test_get_filter_metadata(): void
    {
        $response = $this->getJson('/api/motor/meta/filters');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    'merks',
                    'tipe_motors',
                    'tahun_min',
                    'tahun_max',
                    'harga_min',
                    'harga_max',
                ],
            ]);
    }

    public function test_get_showroom_contact_info(): void
    {
        $response = $this->getJson('/api/kontak');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_showroom', 'Andara Motor')
            ->assertJsonPath('data.no_whatsapp', '6281234567890');
    }

    public function test_sport_filter_merges_bebek_sport_and_excludes_matic(): void
    {
        Motor::create([
            'nama_motor' => 'Yamaha Aerox Sporty Matic',
            'merk' => 'Yamaha',
            'tipe_motor' => 'Matic',
            'tahun' => 2023,
            'harga_beli' => 21000000,
            'harga_jual' => 24900000,
            'kondisi' => 'Sporty abis seperti baru',
            'jarak_tempuh' => 5000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
        ]);

        Motor::create([
            'nama_motor' => 'Kawasaki Ninja 250 FI',
            'merk' => 'Kawasaki',
            'tipe_motor' => 'Sport',
            'tahun' => 2022,
            'harga_beli' => 42000000,
            'harga_jual' => 48000000,
            'kondisi' => 'Mulus',
            'jarak_tempuh' => 9000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
        ]);

        Motor::create([
            'nama_motor' => 'Suzuki Satria F150 Fi',
            'merk' => 'Suzuki',
            'tipe_motor' => 'Bebek Sport',
            'tahun' => 2021,
            'harga_beli' => 13000000,
            'harga_jual' => 16000000,
            'kondisi' => 'Kencang standar',
            'jarak_tempuh' => 15000,
            'surat_surat' => 'Lengkap',
            'pajak' => 'Hidup',
            'status' => 'tersedia',
        ]);

        $response = $this->getJson('/api/motor?tipe_motor=Sport');

        $response->assertStatus(200)
            ->assertJsonCount(2, 'data');

        $names = collect($response->json('data'))->pluck('nama_motor')->all();
        $this->assertContains('Kawasaki Ninja 250 FI', $names);
        $this->assertContains('Suzuki Satria F150 Fi', $names);
        $this->assertNotContains('Yamaha Aerox Sporty Matic', $names);

        $searchRes = $this->getJson('/api/motor?search=sporty');
        $searchRes->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.nama_motor', 'Yamaha Aerox Sporty Matic');
    }

    public function test_invalid_query_parameters_return_422_instead_of_500(): void
    {
        $this->getJson('/api/motor?per_page=-100')->assertStatus(422);
        $this->getJson('/api/motor?search[]=a')->assertStatus(422);
        $this->getJson('/api/motor?sort_order[]=asc')->assertStatus(422);
    }
}
