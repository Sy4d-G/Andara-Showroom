<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OwnerMotorController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Motor::class);

        $filters = $request->validate([
            'status' => ['nullable', 'string', 'in:tersedia,booking,terjual,all'],
            'search' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
        ]);

        $motors = Motor::query()
            ->filter($filters)
            ->paginate(10)
            ->withQueryString();

        $merks = Motor::query()->distinct()->pluck('merk')->filter()->sort()->values();

        return view('owner.motors.index', [
            'motors' => $motors,
            'merks' => $merks,
            'filters' => $filters,
        ]);
    }
}
