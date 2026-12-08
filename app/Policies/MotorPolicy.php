<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Motor;
use App\Models\User;

class MotorPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Kasir, UserRole::Owner);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Motor $motor): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Motor $motor): bool
    {
        return $user->isAdmin();
    }

    public function updateBookingStatus(User $user, Motor $motor): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Kasir) && $motor->status !== 'terjual';
    }
}
