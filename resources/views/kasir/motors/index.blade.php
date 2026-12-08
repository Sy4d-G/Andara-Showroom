@extends('layouts.panel')

@section('title', 'Stok Unit Showroom')
@section('page_title', 'Stok Unit Showroom (Kasir)')

@section('header_actions')
    <a href="{{ route('kasir.transactions.create') }}" class="btn-primary text-sm">
        Catat Transaksi
    </a>
@endsection

@section('content')
    <section aria-label="Filter stok unit" class="mb-6 rounded-lg border border-line bg-white p-4">
        <search>
            <form method="GET" action="{{ route('kasir.motors.index') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-12">
                <div class="xl:col-span-4">
                    <label for="kasir-filter-search" class="block text-xs font-semibold text-muted">Cari Nama / Merk / Tipe</label>
                    <input
                        id="kasir-filter-search"
                        name="search"
                        type="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Vario, NMAX, Kawasaki"
                        class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink"
                    >
                </div>

                <div class="xl:col-span-3">
                    <label for="kasir-filter-merk" class="block text-xs font-semibold text-muted">Merk</label>
                    <select id="kasir-filter-merk" name="merk" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Merk</option>
                        @foreach ($merks as $merk)
                            <option value="{{ $merk }}" @selected(($filters['merk'] ?? '') === $merk)>{{ $merk }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="xl:col-span-2">
                    <label for="kasir-filter-status" class="block text-xs font-semibold text-muted">Status Stok</label>
                    <select id="kasir-filter-status" name="status" class="mt-1 w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-ink">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected(($filters['status'] ?? '') === 'tersedia')>Tersedia</option>
                        <option value="booking" @selected(($filters['status'] ?? '') === 'booking')>Booking (DP)</option>
                        <option value="terjual" @selected(($filters['status'] ?? '') === 'terjual')>Terjual</option>
                    </select>
                </div>

                <div class="flex min-w-0 flex-wrap items-end gap-2 sm:col-span-2 xl:col-span-3">
                    <button type="submit" class="btn-dark flex-1 text-sm">Terapkan</button>
                    <a href="{{ route('kasir.motors.index') }}" class="btn-secondary flex-1 sm:flex-initial text-sm">Reset</a>
                </div>
            </form>
        </search>
    </section>

    <section aria-labelledby="kasir-motors-heading" class="rounded-lg border border-line bg-white">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
            <div>
                <h2 id="kasir-motors-heading" class="text-base font-bold text-ink">Daftar Stok Unit</h2>
                <p class="text-xs text-muted">Kasir dapat memperbarui status booking (DP) dan langsung memproses unit menjadi penjualan.</p>
            </div>
            <span class="text-xs font-semibold text-muted tabular-nums">{{ $motors->total() }} unit</span>
        </div>

        @if ($motors->isEmpty())
            <div class="px-6 py-12 text-center text-sm text-muted">Tidak ada unit sesuai filter.</div>
        @else
            <div tabindex="0" role="region" aria-labelledby="kasir-motors-heading" class="table-wrapper">
                <table class="data-table data-table--stack text-left text-sm">
                    <thead>
                        <tr class="border-b border-line text-xs font-semibold text-muted">
                            <th scope="col" class="px-5 py-3">Unit</th>
                            <th scope="col" class="px-4 py-3">Tahun / KM</th>
                            <th scope="col" class="px-4 py-3 text-right">Harga Jual</th>
                            <th scope="col" class="px-4 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Aksi Operasional</th>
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
                                        <div>
                                            <p class="font-bold text-ink">{{ $motor->nama_motor }}</p>
                                            <p class="text-xs text-muted">{{ $motor->merk }} &middot; {{ $motor->tipe_motor }}</p>
                                        </div>
                                    </div>
                                </th>
                                <td data-label="Tahun / KM" class="px-4 py-3.5 text-muted tabular-nums">
                                    {{ $motor->tahun }} &middot; {{ number_format((int) $motor->jarak_tempuh, 0, ',', '.') }} km
                                </td>
                                <td data-label="Harga Jual" class="px-4 py-3.5 text-right font-bold text-ink tabular-nums">
                                    Rp {{ number_format((int) $motor->harga_jual, 0, ',', '.') }}
                                </td>
                                <td data-label="Status" class="px-4 py-3.5">
                                    <x-status-badge :value="$motor->status" />
                                </td>
                                <td data-label="Aksi Operasional" class="px-5 py-3.5 text-right">
                                    @if ($motor->status !== 'terjual')
                                        <div class="inline-flex flex-wrap items-center justify-end gap-2">
                                            <form method="POST" action="{{ route('kasir.motors.toggle-status', $motor) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded border border-line bg-white px-2.5 py-1.5 text-xs font-semibold text-ink hover:bg-surface">
                                                    {{ $motor->status === 'tersedia' ? 'Tandai Booking' : 'Tandai Tersedia' }}
                                                </button>
                                            </form>
                                            <a href="{{ route('kasir.transactions.create', ['motor_id' => $motor->id]) }}" class="rounded border border-brand bg-brand px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-hover">
                                                Proses Terjual
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs font-medium text-muted">Sudah terjual</span>
                                    @endif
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
