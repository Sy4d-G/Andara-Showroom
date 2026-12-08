<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_redirect_to_their_role_dashboard_after_login_using_email_or_username(): void
    {
        User::factory()->admin()->create([
            'username' => 'admin_test',
            'email' => 'admin_test@andaramotor.com',
            'password' => Hash::make('secret123'),
        ]);
        User::factory()->kasir()->create([
            'username' => 'kasir_test',
            'email' => 'kasir_test@andaramotor.com',
            'password' => Hash::make('secret123'),
        ]);
        User::factory()->owner()->create([
            'username' => 'owner_test',
            'email' => 'owner_test@andaramotor.com',
            'password' => Hash::make('secret123'),
        ]);

        $this->post('/login', ['login' => 'admin_test', 'password' => 'secret123'])
            ->assertRedirect('/admin/dashboard');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['login' => 'kasir_test@andaramotor.com', 'password' => 'secret123'])
            ->assertRedirect('/kasir/dashboard');
        $this->post('/logout')->assertRedirect('/login');

        $this->post('/login', ['login' => 'owner_test', 'password' => 'secret123'])
            ->assertRedirect('/owner/dashboard');
    }

    public function test_inactive_user_cannot_login(): void
    {
        User::factory()->kasir()->inactive()->create([
            'username' => 'kasir_off',
            'password' => Hash::make('secret123'),
        ]);

        $this->post('/login', ['login' => 'kasir_off', 'password' => 'secret123'])
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        User::factory()->kasir()->create([
            'username' => 'kasir_rate',
            'password' => Hash::make('secret123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['login' => 'kasir_rate', 'password' => 'wrong-pass'])
                ->assertSessionHasErrors('login');
        }

        $this->post('/login', ['login' => 'kasir_rate', 'password' => 'wrong-pass'])
            ->assertStatus(429);
    }

    public function test_authenticated_user_can_update_profile_and_password(): void
    {
        $kasir = User::factory()->kasir()->create([
            'password' => Hash::make('OldPass123'),
        ]);

        $this->actingAs($kasir)
            ->put('/profil', [
                'name' => 'Kasir Baru',
                'username' => 'kasir_baru',
                'email' => 'kasir.baru@andaramotor.com',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $kasir->id,
            'name' => 'Kasir Baru',
            'username' => 'kasir_baru',
        ]);

        $this->actingAs($kasir)
            ->put('/profil/password', [
                'current_password' => 'OldPass123',
                'password' => 'NewPass1234',
                'password_confirmation' => 'NewPass1234',
            ])
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('NewPass1234', $kasir->fresh()->password));
    }
}
