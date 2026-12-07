<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Andara Motor',
            'username' => 'admin',
            'email' => 'admin@andaramotor.com',
            'password' => bcrypt('admin123'),
            'role' => 'admin',
        ]);
    }

    public function test_admin_can_login_with_email(): void
    {
        $response = $this->postJson('/api/login', [
            'login' => 'admin@andaramotor.com',
            'password' => 'admin123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'token',
                    'user' => ['id', 'name', 'username', 'email', 'role'],
                ],
            ]);
    }

    public function test_admin_can_login_with_username(): void
    {
        $response = $this->postJson('/api/login', [
            'login' => 'admin',
            'password' => 'admin123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.user.username', 'admin');
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $response = $this->postJson('/api/login', [
            'login' => 'admin',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
            ]);
    }

    public function test_authenticated_user_can_get_profile(): void
    {
        $token = $this->admin->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJsonPath('data.email', 'admin@andaramotor.com');
    }

    public function test_unauthenticated_user_cannot_access_profile(): void
    {
        $response = $this->getJson('/api/me');
        $response->assertStatus(401);
    }

    public function test_admin_can_logout(): void
    {
        $token = $this->admin->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJsonPath('success', true);

        $this->assertCount(0, $this->admin->fresh()->tokens);
    }

    public function test_owner_can_update_profile(): void
    {
        $token = $this->admin->createToken('auth-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/me', [
                'name' => 'Pemilik Andara Motor',
                'username' => 'owner_andara',
                'email' => 'owner@andaramotor.com',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.name', 'Pemilik Andara Motor')
            ->assertJsonPath('data.username', 'owner_andara');

        $this->assertDatabaseHas('users', [
            'id' => $this->admin->id,
            'email' => 'owner@andaramotor.com',
        ]);
    }

    public function test_owner_can_update_password_with_valid_current_password(): void
    {
        $token = $this->admin->createToken('auth-token')->plainTextToken;

        $failResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/me/password', [
                'current_password' => 'salah123',
                'password' => 'rahasiaBaru123',
                'password_confirmation' => 'rahasiaBaru123',
            ]);

        $failResponse->assertStatus(422)
            ->assertJsonValidationErrors(['current_password']);

        $okResponse = $this->withHeader('Authorization', 'Bearer '.$token)
            ->putJson('/api/me/password', [
                'current_password' => 'admin123',
                'password' => 'rahasiaBaru123',
                'password_confirmation' => 'rahasiaBaru123',
            ]);

        $okResponse->assertStatus(200)
            ->assertJsonPath('success', true);
    }

    public function test_login_endpoint_is_rate_limited_and_register_route_is_disabled(): void
    {
        $this->get('/register')->assertNotFound();

        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', [
                'login' => 'admin',
                'password' => 'wrongpassword',
            ])->assertStatus(401);
        }

        $this->postJson('/api/login', [
            'login' => 'admin',
            'password' => 'wrongpassword',
        ])->assertStatus(429);
    }

    public function test_updating_password_revokes_other_active_tokens(): void
    {
        $otherToken = $this->admin->createToken('stolen-session')->plainTextToken;
        $currentToken = $this->admin->createToken('active-session')->plainTextToken;

        $this->withHeader('Authorization', 'Bearer '.$currentToken)
            ->putJson('/api/me/password', [
                'current_password' => 'admin123',
                'password' => 'RahasiaBaru123',
                'password_confirmation' => 'RahasiaBaru123',
            ])
            ->assertStatus(200);

        $remainingTokens = $this->admin->fresh()->tokens;
        $this->assertCount(1, $remainingTokens);
        $this->assertSame('active-session', $remainingTokens->first()->name);
        $this->assertNotSame(explode('|', $otherToken)[0], (string) $remainingTokens->first()->id);
    }
}
