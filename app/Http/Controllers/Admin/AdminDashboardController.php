<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Motor;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()->count();
        $activeUsers = User::query()->where('is_active', true)->count();
        $inactiveUsers = $totalUsers - $activeUsers;

        $roleCounts = [
            'admin' => User::query()->where('role', UserRole::Admin->value)->count(),
            'kasir' => User::query()->where('role', UserRole::Kasir->value)->count(),
            'owner' => User::query()->where('role', UserRole::Owner->value)->count(),
        ];

        $unitSummary = [
            'total' => Motor::query()->count(),
            'tersedia' => Motor::query()->where('status', 'tersedia')->count(),
            'booking' => Motor::query()->where('status', 'booking')->count(),
            'terjual' => Motor::query()->where('status', 'terjual')->count(),
        ];

        $recentUsers = User::query()->latest('id')->limit(5)->get();
        $recentMotors = Motor::query()->latest('id')->limit(5)->get();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'activeUsers' => $activeUsers,
            'inactiveUsers' => $inactiveUsers,
            'roleCounts' => $roleCounts,
            'unitSummary' => $unitSummary,
            'recentUsers' => $recentUsers,
            'recentMotors' => $recentMotors,
        ]);
    }
}
