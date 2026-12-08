<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_edit_change_role_and_toggle_user_status(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/pengguna', [
                'name' => 'Siti Kasir',
                'username' => 'siti_kasir',
                'email' => 'siti@andaramotor.com',
                'role' => UserRole::Kasir->value,
                'password' => 'KasirPass123',
                'password_confirmation' => 'KasirPass123',
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/pengguna');

        $managed = User::query()->where('username', 'siti_kasir')->firstOrFail();
        $this->assertTrue($managed->isKasir());
        $this->assertTrue($managed->is_active);
        $this->assertTrue(Hash::check('KasirPass123', $managed->password));

        $this->actingAs($admin)
            ->put('/admin/pengguna/'.$managed->id, [
                'name' => 'Siti Owner',
                'username' => 'siti_owner',
                'email' => 'siti@andaramotor.com',
                'role' => UserRole::Owner->value,
                'is_active' => '1',
            ])
            ->assertRedirect('/admin/pengguna');

        $managed->refresh();
        $this->assertTrue($managed->isOwner());
        $this->assertSame('Siti Owner', $managed->name);

        $this->actingAs($admin)
            ->patch('/admin/pengguna/'.$managed->id.'/toggle-active')
            ->assertRedirect();

        $this->assertFalse($managed->fresh()->is_active);
    }

    public function test_admin_cannot_deactivate_or_demote_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->patch('/admin/pengguna/'.$admin->id.'/toggle-active')
            ->assertSessionHas('error');

        $this->assertTrue($admin->fresh()->is_active);

        $this->actingAs($admin)
            ->put('/admin/pengguna/'.$admin->id, [
                'name' => $admin->name,
                'username' => $admin->username,
                'email' => $admin->email,
                'role' => UserRole::Kasir->value,
                'is_active' => '0',
            ])
            ->assertSessionHas('error');

        $fresh = $admin->fresh();
        $this->assertTrue($fresh->isAdmin());
        $this->assertTrue($fresh->is_active);
    }

    public function test_kasir_and_owner_are_blocked_from_user_management(): void
    {
        $kasir = User::factory()->kasir()->create();
        $owner = User::factory()->owner()->create();
        $target = User::factory()->kasir()->create();

        $this->actingAs($kasir)->post('/admin/pengguna', [])->assertForbidden();
        $this->actingAs($owner)->patch('/admin/pengguna/'.$target->id.'/toggle-active')->assertForbidden();
    }
}
