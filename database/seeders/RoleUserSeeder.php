<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RoleUserSeeder extends Seeder
{
    /**
     * Seed the three showroom role accounts without overwriting existing custom data.
     */
    public function run(): void
    {
        $accounts = [
            [
                'email' => 'admin@andaramotor.com',
                'username' => 'admin',
                'name' => 'Mohamed Ali Irsyad Ginting',
                'role' => UserRole::Admin->value,
                'env_key' => 'ADMIN_INITIAL_PASSWORD',
                'default_password' => 'admin123',
            ],
            [
                'email' => 'kasir@andaramotor.com',
                'username' => 'kasir',
                'name' => 'Kasir Andara Motor',
                'role' => UserRole::Kasir->value,
                'env_key' => 'KASIR_INITIAL_PASSWORD',
                'default_password' => 'kasir123',
            ],
            [
                'email' => 'owner@andaramotor.com',
                'username' => 'owner',
                'name' => 'Owner Andara Motor',
                'role' => UserRole::Owner->value,
                'env_key' => 'OWNER_INITIAL_PASSWORD',
                'default_password' => 'owner123',
            ],
        ];

        foreach ($accounts as $account) {
            $existing = User::query()
                ->where('email', $account['email'])
                ->orWhere('username', $account['username'])
                ->first();

            if ($existing instanceof User) {
                $existing->forceFill([
                    'role' => $account['role'],
                    'is_active' => true,
                ])->save();

                continue;
            }

            $envPassword = env($account['env_key']);
            $plainPassword = is_string($envPassword) && $envPassword !== ''
                ? $envPassword
                : (app()->isProduction() ? Str::password(16) : $account['default_password']);

            User::create([
                'name' => $account['name'],
                'username' => $account['username'],
                'email' => $account['email'],
                'password' => Hash::make($plainPassword),
                'role' => $account['role'],
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }
    }
}
