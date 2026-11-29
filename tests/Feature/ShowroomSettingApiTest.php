<?php

namespace Tests\Feature;

use App\Models\ShowroomSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowroomSettingApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Andara',
            'username' => 'admin',
            'email' => 'admin@andaramotor.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);

        $this->token = $this->admin->createToken('admin-token')->plainTextToken;

        ShowroomSetting::create([
            'nama_showroom' => 'Andara Motor',
            'no_whatsapp' => '6281234567890',
            'alamat' => 'Jl. Andara Raya No. 88, Jakarta Selatan',
            'jam_operasional' => '08:00 - 17:00 WIB',
        ]);
    }

    private function authHeaders(): array
    {
        return [
            'Authorization' => 'Bearer '.$this->token,
            'Accept' => 'application/json',
        ];
    }

    public function test_admin_can_update_showroom_settings(): void
    {
        $response = $this->withHeaders($this->authHeaders())
            ->putJson('/api/admin/pengaturan', [
                'nama_showroom' => 'Andara Motor Showroom',
                'tagline' => 'Motor Bekas Terpercaya Karawang',
                'no_whatsapp' => '6289998887776',
                'alamat' => 'Jl. Baru No. 1, Karawang',
                'jam_operasional' => 'Setiap Hari 09:00 - 20:00 WIB',
                'maps_embed_url' => 'https://www.google.com/maps/embed?pb=example',
                'instagram_url' => 'https://instagram.com/andaramotor',
                'facebook_url' => 'https://facebook.com/andaramotor',
                'tiktok_url' => 'https://tiktok.com/@andaramotor',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.nama_showroom', 'Andara Motor Showroom')
            ->assertJsonPath('data.no_whatsapp', '6289998887776')
            ->assertJsonPath('data.instagram_url', 'https://instagram.com/andaramotor');

        $this->assertDatabaseHas('showroom_settings', [
            'nama_showroom' => 'Andara Motor Showroom',
            'no_whatsapp' => '6289998887776',
            'instagram_url' => 'https://instagram.com/andaramotor',
        ]);

        $this->getJson('/api/kontak')
            ->assertOk()
            ->assertJsonPath('data.tagline', 'Motor Bekas Terpercaya Karawang')
            ->assertJsonPath('data.instagram_url', 'https://instagram.com/andaramotor');
    }

    public function test_settings_profile_about_and_contact_pages_render(): void
    {
        $this->get('/tentang')->assertOk();
        $this->get('/kontak')->assertOk();
        $this->get('/admin/pengaturan')->assertOk();
        $this->get('/admin/profil')->assertOk();
    }
}
