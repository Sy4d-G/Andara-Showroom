<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicCatalogController extends Controller
{
    public function home(): View
    {
        $motors = Motor::query()
            ->where('status', 'tersedia')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        return view('public.home', [
            'motors' => $motors,
        ]);
    }

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'string', 'in:tersedia,booking,all'],
            'search' => ['nullable', 'string', 'max:100'],
            'merk' => ['nullable', 'string', 'max:100'],
            'tipe_motor' => ['nullable', 'string', 'max:100'],
            'tahun_min' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'tahun_max' => ['nullable', 'integer', 'min:1900', 'max:2100'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0'],
            'sort' => ['nullable', 'string', 'in:created_at:desc,harga_jual:asc,harga_jual:desc,tahun:desc,jarak_tempuh:asc'],
        ]);

        $motors = Motor::query()
            ->filter($filters, defaultStatus: 'tersedia')
            ->paginate(9)
            ->withQueryString();

        $merks = Motor::query()->distinct()->pluck('merk')->filter()->sort()->values();
        $tipeMotors = Motor::query()->distinct()->pluck('tipe_motor')
            ->filter()
            ->map(static fn (string $t): string => strcasecmp($t, 'Bebek Sport') === 0 ? 'Sport' : $t)
            ->unique()
            ->sort()
            ->values();

        return view('public.catalog', [
            'motors' => $motors,
            'merks' => $merks,
            'tipeMotors' => $tipeMotors,
            'filters' => $filters,
        ]);
    }

    public function show(Motor $motor): View
    {
        $motor->load('photos');

        $relatedMotors = Motor::query()
            ->where('status', 'tersedia')
            ->where('merk', $motor->merk)
            ->where('id', '!=', $motor->id)
            ->orderByDesc('created_at')
            ->limit(4)
            ->get();

        return view('public.detail', [
            'motor' => $motor,
            'relatedMotors' => $relatedMotors,
        ]);
    }

    public function about(): View
    {
        $availableCount = Motor::query()->where('status', 'tersedia')->count();

        return view('public.about', [
            'availableCount' => $availableCount,
        ]);
    }

    public function contact(): View
    {
        return view('public.contact');
    }
}
