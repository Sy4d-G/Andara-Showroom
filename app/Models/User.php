<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Support\SqlLike;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get recorded sales transactions created by this user.
     */
    public function salesTransactions(): HasMany
    {
        return $this->hasMany(SalesTransaction::class, 'recorded_by');
    }

    /**
     * Resolve the user's role enum instance.
     */
    public function roleEnum(): UserRole
    {
        if ($this->role instanceof UserRole) {
            return $this->role;
        }

        return UserRole::tryFrom((string) $this->role) ?? UserRole::Kasir;
    }

    /**
     * Get the string value of the user's role.
     */
    public function roleValue(): string
    {
        return $this->roleEnum()->value;
    }

    /**
     * Determine whether the user holds at least one of the given roles.
     */
    public function hasRole(UserRole|string ...$roles): bool
    {
        $current = $this->roleValue();

        foreach ($roles as $role) {
            $target = $role instanceof UserRole ? $role->value : strtolower(trim($role));
            if ($current === $target) {
                return true;
            }
        }

        return false;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole(UserRole::Admin);
    }

    public function isKasir(): bool
    {
        return $this->hasRole(UserRole::Kasir);
    }

    public function isOwner(): bool
    {
        return $this->hasRole(UserRole::Owner);
    }

    /**
     * Get the dashboard URL path for the user's role.
     */
    public function dashboardRoute(): string
    {
        return route($this->roleEnum()->dashboardRouteName());
    }

    /**
     * Filter users by search keyword, role, and activation status.
     *
     * @param  array<string, mixed>  $filters
     */
    public function scopeFilter(Builder $query, array $filters): Builder
    {
        $search = trim((string) ($filters['search'] ?? ''));
        if ($search !== '') {
            $query->where(function (Builder $sub) use ($search): void {
                SqlLike::applyContains($sub, 'name', $search);
                SqlLike::applyContains($sub, 'username', $search, 'or');
                SqlLike::applyContains($sub, 'email', $search, 'or');
            });
        }

        $role = trim((string) ($filters['role'] ?? ''));
        if ($role !== '' && in_array($role, UserRole::values(), true)) {
            $query->where('role', $role);
        }

        $status = trim((string) ($filters['status'] ?? ''));
        if ($status === 'aktif') {
            $query->where('is_active', true);
        } elseif ($status === 'nonaktif') {
            $query->where('is_active', false);
        }

        return $query;
    }
}
