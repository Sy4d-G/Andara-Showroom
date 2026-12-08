@extends('layouts.panel')

@section('title', 'Inventori Unit Motor')
@section('page_title', 'Master Inventori Unit Motor')

@section('header_actions')
    <a href="{{ route('admin.motors.create') }}" class="btn-primary text-sm">
        Tambah Unit
    </a>
@endsection

@section('content')
    <section aria-label="Filter inventori motor" class="mb-6 rounded-lg border border-line bg-white p-4">
        <search>
            <form method="GET" action="{{ route('admin.motors.index') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-12">
                <div class="xl:col-span-4">
                    <label for="admin-filter-search" class="block text-xs font-semibold text-muted">Cari Nama / Merk / Tipe</label>
                    <input
                        id="admin-filter-search"
                        name="search"
                        type="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Vario, NMAX, Kawasaki"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink"
                    >
                </div>

                <div class="xl:col-span-3">
                    <label for="admin-filter-merk" class="block text-xs font-semibold text-muted">Merk</label>
                    <select id="admin-filter-merk" name="merk" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Merk</option>
                        @foreach ($merks as $merk)
                            <option value="{{ $merk }}" @selected(($filters['merk'] ?? '') === $merk)>{{ $merk }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="xl:col-span-2">
                    <label for="admin-filter-status" class="block text-xs font-semibold text-muted">Status Stok</label>
                    <select id="admin-filter-status" name="status" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected(($filters['status'] ?? '') === 'tersedia')>Tersedia</option>
                        <option value="booking" @selected(($filters['status'] ?? '') === 'booking')>Booking (DP)</option>
                        <option value="terjual" @selected(($filters['status'] ?? '') === 'terjual')>Terjual</option>
                    </select>
                </div>

                <div class="flex min-w-0 flex-wrap items-end gap-2 sm:col-span-2 xl:col-span-3">
                    <button type="submit" class="btn-dark flex-1 text-sm">Terapkan</button>
                    <a href="{{ route('admin.motors.index') }}" class="btn-secondary flex-1 sm:flex-initial text-sm">Reset</a>
                </div>
            </form>
        </search>
    </section>

    <section aria-labelledby="admin-motors-heading" class="rounded-lg border border-line bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
            <div>
                <h2 id="admin-motors-heading" class="text-base font-bold text-ink">Daftar Unit Motor</h2>
                <p class="text-xs text-muted">Data master unit motor dikelola Administrator melalui Laravel Blade.</p>
            </div>
            <span class="text-xs font-semibold text-muted tabular-nums">{{ $motors->total() }} unit</span>
        </div>

        @if ($motors->isEmpty())
            <div class="px-6 py-12 text-center">
                <p class="text-base font-bold text-ink">Tidak ada unit motor ditemukan</p>
                <p class="mt-1 text-sm text-muted">Tambahkan unit baru atau reset filter pencarian Anda.</p>
                <div class="mt-5">
                    <a href="{{ route('admin.motors.create') }}" class="btn-primary text-sm">Tambah Unit Motor</a>
                </div>
            </div>
        @else
            <div tabindex="0" role="region" aria-labelledby="admin-motors-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Unit</th>
                            <th scope="col" class="px-4 py-3">Tahun / KM</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Beli</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-4 py-3 text-right">Potensi Laba</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($motors as $motor)
                            <tr class="hover:bg-surface/60">
                                <th scope="row" data-label="Unit" class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <img
                                            src="{{ $motor->photoUrl() }}"
                                            data-fallback="{{ $motor->standinPhotoUrl() }}"
                                            alt="{{ $motor->nama_motor }}"
                                            width="64"
                                            height="48"
                                            loading="lazy"
                                            class="h-12 w-16 shrink-0 rounded border border-line object-cover"
                                        >
                                        <div class="text-left">
                                            <p class="font-bold text-ink">{{ $motor->nama_motor }}</p>
                                            <p class="text-xs text-muted">{{ $motor->merk }} &middot; {{ $motor->tipe_motor }}</p>
                                        </div>
                                    </div>
                                </th>
                                <td data-label="Tahun / KM" class="px-4 py-3.5 text-muted tabular-nums">
                                    {{ $motor->tahun }} &middot; {{ number_format((int) $motor->jarak_tempuh, 0, ',', '.') }} km
                                </td>
                                <td data-label="Harga Beli" class="px-4 py-3.5 text-right text-muted tabular-nums">
                                    Rp {{ number_format((int) $motor->harga_beli, 0, ',', '.') }}
                                </td>
                                <td data-label="Harga Jual" class="px-4 py-3.5 text-right font-bold text-ink tabular-nums">
                                    Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
                                </td>
                                <td data-label="Potensi Laba" class="px-4 py-3.5 text-right font-semibold text-emerald-700 tabular-nums">
                                    Rp {{ number_format($motor->potensiKeuntungan(), 0, ',', '.') }}
                                </td>
                                <td data-label="Status" class="px-4 py-3.5">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <x-status-badge :value="$motor->status" />
                                        @if ($motor->status !== 'terjual')
                                            <form method="POST" action="{{ route('admin.motors.toggle-status', $motor) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="text-xs font-semibold text-muted underline hover:text-ink">
                                                    {{ $motor->status === 'tersedia' ? 'Tandai Booking' : 'Tandai Tersedia' }}
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Aksi" class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('catalog.show', $motor) }}" target="_blank" rel="noopener noreferrer" class="rounded border border-line bg-white px-2.5 py-1.5 text-xs font-semibold text-ink hover:bg-surface">
                                            Publik
                                        </a>
                                        <a href="{{ route('admin.motors.edit', $motor) }}" class="rounded border border-line bg-white px-2.5 py-1.5 text-xs font-semibold text-ink hover:bg-surface">
                                            Edit
                                        </a>
                                        @if ($motor->status !== 'terjual')
                                            <form method="POST" action="{{ route('admin.motors.destroy', $motor) }}" data-confirm="Hapus unit {{ $motor->nama_motor }} secara permanen?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded border border-red-200 bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-800 hover:bg-red-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <x-pagination :paginator="$motors" label="unit motor" />
        @endif
    </section>
@endsection
