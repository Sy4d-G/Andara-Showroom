@extends('layouts.public')

@section('title', 'Katalog Motor Bekas | '.($showroom->nama_showroom ?? 'Andara Motor'))
@section('meta_description', 'Cari dan filter motor bekas tersedia di Andara Motor berdasarkan merk, tipe motor, harga, dan tahun.')

@section('content')
    @php
        $hasActiveFilters = collect($filters)->filter(fn ($v) => $v !== null && $v !== '')->isNotEmpty();
    @endphp

    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">
                Katalog Motor Bekas {{ $showroom->nama_showroom ?? 'Andara Motor' }}
            </h1>
            <p class="mt-1.5 text-sm text-muted">
                Menampilkan stok real-time showroom. Total
                <span class="font-bold text-ink tabular-nums">{{ $motors->total() }} unit</span> ditemukan.
            </p>

            <search class="mt-6 block">
                <form method="GET" action="{{ route('catalog.index') }}" class="rounded-lg border border-line bg-white p-4">
                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                        <div class="lg:col-span-2">
                            <label for="filter-search" class="block text-xs font-semibold text-muted">Kata Kunci</label>
                            <input
                                id="filter-search"
                                name="search"
                                type="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Nama motor, merk, atau tipe"
                                class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink"
                            >
                        </div>

                        <div>
                            <label for="filter-merk" class="block text-xs font-semibold text-muted">Merk</label>
                            <select id="filter-merk" name="merk" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                                <option value="">Semua Merk</option>
                                @foreach ($merks as $merk)
                                    <option value="{{ $merk }}" @selected(($filters['merk'] ?? '') === $merk)>{{ $merk }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter-tipe" class="block text-xs font-semibold text-muted">Tipe Motor</label>
                            <select id="filter-tipe" name="tipe_motor" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                                <option value="">Semua Tipe</option>
                                @foreach ($tipeMotors as $tipe)
                                    <option value="{{ $tipe }}" @selected(($filters['tipe_motor'] ?? '') === $tipe)>{{ $tipe }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="filter-status" class="block text-xs font-semibold text-muted">Status</label>
                            <select id="filter-status" name="status" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                                <option value="tersedia" @selected(($filters['status'] ?? 'tersedia') === 'tersedia')>Tersedia</option>
                                <option value="booking" @selected(($filters['status'] ?? '') === 'booking')>Booking (DP)</option>
                                <option value="all" @selected(($filters['status'] ?? '') === 'all')>Semua Status</option>
                            </select>
                        </div>

                        <div>
                            <label for="filter-sort" class="block text-xs font-semibold text-muted">Urutkan</label>
                            <select id="filter-sort" name="sort" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                                <option value="created_at:desc" @selected(($filters['sort'] ?? 'created_at:desc') === 'created_at:desc')>Terbaru</option>
                                <option value="harga_jual:asc" @selected(($filters['sort'] ?? '') === 'harga_jual:asc')>Harga Termurah</option>
                                <option value="harga_jual:desc" @selected(($filters['sort'] ?? '') === 'harga_jual:desc')>Harga Termahal</option>
                                <option value="tahun:desc" @selected(($filters['sort'] ?? '') === 'tahun:desc')>Tahun Terbaru</option>
                                <option value="jarak_tempuh:asc" @selected(($filters['sort'] ?? '') === 'jarak_tempuh:asc')>Kilometer Terendah</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3 grid gap-3 border-t border-line pt-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6">
                        <div>
                            <label for="filter-harga-min" class="block text-xs font-semibold text-muted">Harga Min (Rp)</label>
                            <input id="filter-harga-min" name="harga_min" type="number" inputmode="numeric" min="0" step="500000" value="{{ $filters['harga_min'] ?? '' }}" placeholder="10000000" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
                        </div>

                        <div>
                            <label for="filter-harga-max" class="block text-xs font-semibold text-muted">Harga Maks (Rp)</label>
                            <input id="filter-harga-max" name="harga_max" type="number" inputmode="numeric" min="0" step="500000" value="{{ $filters['harga_max'] ?? '' }}" placeholder="50000000" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
                        </div>

                        <div>
                            <label for="filter-tahun-min" class="block text-xs font-semibold text-muted">Tahun Min</label>
                            <input id="filter-tahun-min" name="tahun_min" type="number" inputmode="numeric" min="1990" max="{{ date('Y') + 1 }}" value="{{ $filters['tahun_min'] ?? '' }}" placeholder="2018" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
                        </div>

                        <div>
                            <label for="filter-tahun-max" class="block text-xs font-semibold text-muted">Tahun Maks</label>
                            <input id="filter-tahun-max" name="tahun_max" type="number" inputmode="numeric" min="1990" max="{{ date('Y') + 1 }}" value="{{ $filters['tahun_max'] ?? '' }}" placeholder="{{ date('Y') }}" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink tabular-nums">
                        </div>

                        <div class="flex min-w-0 flex-wrap items-end gap-2 sm:col-span-2 lg:col-span-4 xl:col-span-2">
                            <button type="submit" class="btn-primary flex-1 text-sm">Terapkan Filter</button>
                            @if ($hasActiveFilters)
                                <a href="{{ route('catalog.index') }}" class="btn-secondary flex-1 sm:flex-initial text-sm">Reset Filter</a>
                            @endif
                        </div>
                    </div>
                </form>
            </search>
        </div>
    </section>

    <section aria-label="Daftar Unit Katalog" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($motors as $motor)
                <x-motor-card :motor="$motor" :showroom="$showroom" />
            @empty
                <div class="col-span-full rounded-xl border border-line bg-surface px-6 py-16 text-center">
                    <p class="text-lg font-bold text-ink">Unit tidak ditemukan</p>
                    <p class="mt-1.5 text-sm text-muted">Tidak ada motor yang cocok dengan filter Anda. Ubah kriteria atau reset semua filter.</p>
                    <div class="mt-6">
                        <a href="{{ route('catalog.index') }}" class="btn-primary">Reset Semua Filter</a>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($motors->total() > 0)
            <div class="mt-10 rounded-lg border border-line bg-white">
                <x-pagination :paginator="$motors" label="unit motor" />
            </div>
        @endif
    </section>
@endsection
