<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Kasir = 'kasir';
    case Owner = 'owner';

    /**
     * Get the human-readable Indonesian label for the role.
     */
    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Administrator',
            self::Kasir => 'Kasir Penjualan',
            self::Owner => 'Owner Showroom',
        };
    }

    /**
     * Get the named dashboard route for the role.
     */
    public function dashboardRouteName(): string
    {
        return match ($this) {
            self::Admin => 'admin.dashboard',
            self::Kasir => 'kasir.dashboard',
            self::Owner => 'owner.dashboard',
        };
    }

    /**
     * Get the Tailwind CSS classes for the role badge.
     */
    public function badgeClasses(): string
    {
        return match ($this) {
            self::Admin => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            self::Kasir => 'bg-amber-50 text-amber-900 border-amber-200',
            self::Owner => 'bg-emerald-50 text-emerald-800 border-emerald-200',
        };
    }

    /**
     * Get all valid role string values.
     *
     * @return list<string>
     */
    public static function values(): array
    {
        return array_map(static fn (self $role): string => $role->value, self::cases());
    }
}
