@extends('layouts.panel')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')

@section('header_actions')
    <a href="{{ route('admin.users.create') }}" class="btn-secondary text-sm">Tambah Pengguna</a>
    <a href="{{ route('admin.motors.create') }}" class="btn-primary text-sm">Tambah Unit</a>
@endsection

@section('content')
    <section aria-labelledby="admin-kpi-heading">
        <h2 id="admin-kpi-heading" class="text-base font-bold text-ink">Ringkasan Akun &amp; Inventori</h2>
        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card
                label="Total Pengguna Sistem"
                :value="$totalUsers"
                :hint="$activeUsers.' Aktif • '.$inactiveUsers.' Nonaktif'"
            />
            <x-stat-card
                label="Sebaran Peran"
                :value="$roleCounts['admin'].' / '.$roleCounts['kasir'].' / '.$roleCounts['owner']"
                hint="Admin / Kasir / Owner"
                tone="amber"
            />
            <x-stat-card
                label="Unit Tersedia"
                :value="$unitSummary['tersedia']"
                :hint="$unitSummary['booking'].' unit sedang booking (DP)'"
                tone="emerald"
            />
            <x-stat-card
                label="Total Master Motor"
                :value="$unitSummary['total']"
                :hint="$unitSummary['terjual'].' unit sudah terjual'"
            />
        </div>
    </section>

    <div class="mt-8 grid gap-8 lg:grid-cols-2">
        <section aria-labelledby="admin-recent-users-heading" class="rounded-lg border border-line bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 id="admin-recent-users-heading" class="text-base font-bold text-ink">Akun Pengguna Terbaru</h2>
                    <p class="text-xs text-muted">Manajemen akun Admin, Kasir, dan Owner (W3).</p>
                </div>
                <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-brand hover:underline">Kelola semua</a>
            </div>

            <div tabindex="0" role="region" aria-labelledby="admin-recent-users-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Pengguna</th>
                            <th scope="col" class="px-4 py-3">Peran</th>
                            <th scope="col" class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentUsers as $item)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Pengguna" class="px-5 py-3">
                                    <p class="font-semibold text-ink">{{ $item->name }}</p>
                                    <p class="text-xs text-muted">{{ $item->username }} &middot; {{ $item->email }}</p>
                                </th>
                                <td data-label="Peran" class="px-4 py-3">
                                    <x-status-badge type="role" :value="$item->roleValue()" />
                                </td>
                                <td data-label="Status" class="px-5 py-3 text-right">
                                    <x-status-badge type="active" :value="$item->is_active ? 'aktif' : 'nonaktif'" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-sm text-muted">Belum ada akun pengguna.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="admin-recent-motors-heading" class="rounded-lg border border-line bg-white">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <div>
                    <h2 id="admin-recent-motors-heading" class="text-base font-bold text-ink">Inventori Motor Terbaru</h2>
                    <p class="text-xs text-muted">Pantauan unit masuk dan harga modal/jual.</p>
                </div>
                <a href="{{ route('admin.motors.index') }}" class="text-xs font-semibold text-brand hover:underline">Kelola unit</a>
            </div>

            <div tabindex="0" role="region" aria-labelledby="admin-recent-motors-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Unit Motor</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-5 py-3 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($recentMotors as $motor)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Unit Motor" class="px-5 py-3">
                                    <p class="font-semibold text-ink">{{ $motor->nama_motor }}</p>
                                    <p class="text-xs text-muted">{{ $motor->merk }} &middot; {{ $motor->tahun }}</p>
                                </th>
                                <td data-label="Harga Jual" class="px-4 py-3 text-right font-semibold text-ink tabular-nums">
                                    Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
                                </td>
                                <td data-label="Status" class="px-5 py-3 text-right">
                                    <x-status-badge :value="$motor->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-sm text-muted">Belum ada data unit motor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
