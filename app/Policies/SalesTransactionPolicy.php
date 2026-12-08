<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\SalesTransaction;
use App\Models\User;

class SalesTransactionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Kasir, UserRole::Owner);
    }

    public function view(User $user, SalesTransaction $transaction): bool
    {
        return $user->hasRole(UserRole::Kasir, UserRole::Owner);
    }

    public function create(User $user): bool
    {
        return $user->isKasir();
    }

    public function viewReport(User $user): bool
    {
        return $user->isOwner();
    }

    public function exportReport(User $user): bool
    {
        return $user->isOwner();
    }
}
